<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ChatbotReferenceResolver
{
    /**
     * Resolve resources the user owns or can otherwise access.
     *
     * IDs are always calculated from the authenticated user and are never
     * accepted from the frontend request.
     *
     * @param User $user
     * @return array
     */
    public function resolve(User $user): array
    {
        $hasActiveSubscription = DB::table('user_is_subscribed')
            ->where('user_id', $user->getKey())
            ->whereNull('deleted_at')
            ->where('expired_at', '>', Carbon::now())
            ->exists();

        $ownedIds = DB::table('user_has_products')
            ->where('user_id', $user->getKey())
            ->where(function ($query) use ($hasActiveSubscription) {
                // A null value is retained for rows created before the VIP
                // column was added and therefore represents direct access.
                $query->where('vip_customer', 0)->orWhereNull('vip_customer');
                if ($hasActiveSubscription) {
                    $query->orWhere('vip_customer', 1);
                }
            })
            ->pluck('product_id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $availableIds = DB::table('products')
            ->whereNull('deleted_at')
            ->where('status', 'enable')
            ->where(function ($query) use ($hasActiveSubscription) {
                $query->where(function ($free) {
                    $free->where('is_free', 1)->orWhere('price', 0);
                });

                if ($hasActiveSubscription) {
                    $query->orWhere('vip_product', 1);
                }
            })
            ->pluck('id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        // Purchased products remain part of the user's access scope even if
        // they are no longer published. This mirrors the library's ownership
        // pivot and avoids silently losing a purchased reference.
        $referenceIds = array_values(array_unique(array_merge($ownedIds, $availableIds)));
        sort($referenceIds, SORT_NUMERIC);

        return $referenceIds;
    }
}