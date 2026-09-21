<?php

namespace App\Services\Recommendations;

use App\Enums\OrderStatusEnum;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserAcquiredProductIds implements AcquiredProductIdsInterface
{
    /**
     * Products in the user's library are the authoritative acquisition
     * record. Completed order baskets are included as a fallback for orders
     * whose library activation has not completed yet.
     *
     * @param User $user
     * @return array<int, int>
     */
    public function for(User $user): array
    {
        $ids = $user->userHasProducts()->pluck('products.id')->all();

        $directOrderProductIds = DB::table('orders')
            ->join('order_has_baskets', 'orders.id', '=', 'order_has_baskets.order_id')
            ->join('baskets', 'baskets.id', '=', 'order_has_baskets.basket_id')
            ->where('orders.user_id', $user->getKey())
            ->where('orders.status', OrderStatusEnum::COMPLETED()->value)
            ->whereNull('orders.deleted_at')
            ->whereNull('order_has_baskets.deleted_at')
            ->whereNull('baskets.deleted_at')
            ->whereNotNull('baskets.product_id')
            ->pluck('baskets.product_id')
            ->all();

        $packageProductIds = DB::table('orders')
            ->join('order_has_baskets', 'orders.id', '=', 'order_has_baskets.order_id')
            ->join('baskets', 'baskets.id', '=', 'order_has_baskets.basket_id')
            ->join('package_has_products', 'package_has_products.package_id', '=', 'baskets.package_id')
            ->where('orders.user_id', $user->getKey())
            ->where('orders.status', OrderStatusEnum::COMPLETED()->value)
            ->whereNull('orders.deleted_at')
            ->whereNull('order_has_baskets.deleted_at')
            ->whereNull('baskets.deleted_at')
            ->whereNotNull('baskets.package_id')
            ->pluck('package_has_products.product_id')
            ->all();

        return array_values(array_unique(array_map('intval', array_merge(
            $ids,
            $directOrderProductIds,
            $packageProductIds
        ))));
    }
}