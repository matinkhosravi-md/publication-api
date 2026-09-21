<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

/** Read-only projections of existing checkout records; only seen_at can be written. */
class AdminOrderService
{
    private function query()
    {
        return Order::query()->select(['id', 'user_id', 'full_price', 'status', 'created_at', 'seen_at', 'tax_id'])
            ->with([
                'user' => fn ($q) => $q->withTrashed()->select('id', 'name', 'last_name', 'phone', 'email'),
                'payment:id,order_id,status,driver,transactionId,referenceId',
            ])
            ->withSum(['baskets' => fn ($q) => $q->withTrashed()], 'quantity')
            ->withCount('subscriptions');
    }

    public function index(array $filters)
    {
        $query = $this->query();
        if (isset($filters['seen'])) {
            $filters['seen'] === 'true' ? $query->whereNotNull('seen_at') : $query->whereNull('seen_at');
        }
        if (!empty($filters['order_status'])) $query->where('status', $filters['order_status']);
        if (!empty($filters['payment_status'])) {
            if ($filters['payment_status'] === 'none') $query->whereDoesntHave('payment');
            else $query->whereHas('payment', fn ($q) => $q->where('status', $filters['payment_status']));
        }
        if (!empty($filters['gateway'])) $query->whereHas('payment', fn ($q) => $q->where('driver', $filters['gateway']));
        // Date-picker sends Gregorian dates representing whole days in Tehran.
        if (!empty($filters['date_from'])) $query->where('created_at', '>=', Carbon::parse($filters['date_from'], 'Asia/Tehran')->startOfDay()->utc());
        if (!empty($filters['date_to'])) $query->where('created_at', '<', Carbon::parse($filters['date_to'], 'Asia/Tehran')->addDay()->startOfDay()->utc());
        $search = trim($filters['search'] ?? '');
        if ($search !== '') {
            $search = strtr($search, array_combine(preg_split('//u', '۰۱۲۳۴۵۶۷۸۹٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY), str_split('01234567890123456789')));
            // Bound parameters throughout; escape wildcard characters for a literal search.
            $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
            $query->where(function ($q) use ($search, $like) {
                $q->where('orders.id', ctype_digit($search) ? $search : -1)
                    ->orWhereHas('user', function ($u) use ($like) {
                        $u->withTrashed()->where(function ($u) use ($like) {
                            foreach (['name', 'last_name', 'phone', 'email'] as $field) $u->orWhereRaw("$field LIKE ? ESCAPE '!'", [$like]);
                        });
                    })
                    ->orWhereHas('payment', function ($p) use ($like) {
                        $p->where(function ($p) use ($like) {
                            $p->whereRaw("transactionId LIKE ? ESCAPE '!'", [$like])->orWhereRaw("referenceId LIKE ? ESCAPE '!'", [$like]);
                        });
                    })
                    ->orWhereHas('baskets', function ($b) use ($like) {
                        $b->withTrashed()->where(function ($b) use ($like) {
                            $b->whereHas('product', fn ($p) => $p->withTrashed()->whereRaw("title LIKE ? ESCAPE '!'", [$like]))
                                ->orWhereHas('package', fn ($p) => $p->withTrashed()->whereRaw("title LIKE ? ESCAPE '!'", [$like]));
                        });
                    })
                    ->orWhereHas('subscriptions', fn ($s) => $s->whereRaw("name LIKE ? ESCAPE '!'", [$like]));
            });
        }
        $page = $query->orderByDesc('id')->paginate($filters['perPage'] ?? 15)->withQueryString();
        $page->setCollection($page->getCollection()->map(fn ($order) => $this->summary($order)));
        return $page;
    }

    public function unseenCount(): int
    {
        return Order::whereNull('seen_at')->count();
    }

    public function gateways(): array
    {
        return Payment::whereHas('order')->whereNotNull('driver')->distinct()->orderBy('driver')->pluck('driver')->all();
    }

    private function date($value): ?string
    {
        return $value ? Jalalian::fromCarbon(Carbon::parse($value)->timezone('Asia/Tehran'))->format('Y/m/d H:i') : null;
    }

    private function summary(Order $order): array
    {
        $user = $order->user;
        $payment = $order->payment;
        return [
            'id' => $order->id,
            'customer' => $user ? ['id' => $user->id, 'name' => trim($user->name.' '.$user->last_name), 'phone' => $user->phone, 'email' => $user->email] : null,
            'items_count' => (int) $order->baskets_sum_quantity + (int) $order->subscriptions_count,
            'total' => $order->full_price,
            'status' => $order->status,
            'created_at' => $this->date($order->getRawOriginal('created_at')),
            'seen_at' => $this->date($order->seen_at),
            'payment' => $payment ? ['status' => $payment->status, 'gateway' => $payment->driver,
                'transaction_reference' => $payment->transactionId, 'reference' => $payment->referenceId] : null,
        ];
    }

    public function show(int $id): array
    {
        $order = $this->query()->findOrFail($id);
        $order->load([
            'baskets' => fn ($q) => $q->withTrashed()->select('baskets.id', 'product_id', 'package_id', 'type', 'quantity', 'price'),
            'baskets.product' => fn ($q) => $q->withTrashed()->select('id', 'title', 'type', 'parent_id', 'book_format'),
            'baskets.package' => fn ($q) => $q->withTrashed()->select('id', 'title'),
            'subscriptions:id,name', 'taxes:id,title,price',
        ]);
        $result = $this->summary($order);
        // Use the existing checkout accessor for one detail, not for every list row.
        $result['final_amount'] = $order->full_price_after_discount;
        $result['order_discount'] = $order->full_price - $result['final_amount'];
        $result['tax'] = $order->taxes ? ['title' => $order->taxes->title, 'amount' => $order->taxes->price] : null;
        $result['items'] = $order->baskets->map(function ($basket) {
            $product = $basket->product;
            return ['id' => $basket->id, 'title' => $product ? $product->title : ($basket->package->title ?? 'قلم حذف‌شده'),
                'type' => $product ? $product->type : $basket->type,
                'format' => $product ? ($product->isPhysicalBook() ? 'physical' : 'digital') : null,
                'quantity' => $basket->quantity, 'unit_price' => $basket->price, 'line_total' => $basket->price * $basket->quantity];
        })->values()->all();
        foreach ($order->subscriptions as $subscription) {
            // Subscription pivot has no price snapshot; do not substitute today's subscription price.
            $result['items'][] = ['id' => 'subscription-'.$subscription->id, 'title' => $subscription->name,
                'type' => 'subscription', 'format' => 'digital', 'quantity' => 1, 'unit_price' => null, 'line_total' => null];
        }
        return $result;
    }

    public function markSeen(int $id, bool $seen): array
    {
        Order::findOrFail($id);
        $query = DB::table('orders')->where('id', $id)->whereNull('deleted_at');
        if ($seen) $query->whereNull('seen_at');
        // Preserve the first review time and the business updated_at timestamp.
        $query->update(['seen_at' => $seen ? now() : null]);
        return ['id' => $id, 'seen_at' => $this->date(Order::findOrFail($id)->seen_at)];
    }
}
