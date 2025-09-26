<?php

namespace App\Rest\Resources;

use App\Rest\Resources\Resource;
use Lomkit\Rest\Relations\BelongsTo;
use Lomkit\Rest\Relations\HasMany;
use Lomkit\Rest\Relations\HasOne;
use Lunar\Models\Order;

class OrderResource extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    public static $model = Order::class;

    /**
     * The exposed fields that could be provided
     * @param RestRequest $request
     * @return array
     */
    public function fields(\Lomkit\Rest\Http\Requests\RestRequest $request): array
    {
        return [
            'id',
            'customer_id',
            'user_id',
            'channel_id',
            'new_customer',
            'status',
            'reference',
            'customer_reference',
            'sub_total',
            'discount_total',
            'discount_breakdown',
            'shipping_breakdown',
            'tax_breakdown',
            'tax_total',
            'total',
            'notes',
            'currency_code',
            'compare_currency_code',
            'exchange_rate',
            'placed_at',
            'meta',
            'created_at',
            'updated_at'
        ];
    }

    /**
     * The exposed relations that could be provided
     * @param RestRequest $request
     * @return array
     */
    public function relations(\Lomkit\Rest\Http\Requests\RestRequest $request): array
    {
        return [
            BelongsTo::make('channel'),
            BelongsTo::make('cart'),
            HasMany::make('lines'),
            BelongsTo::make('currency'),
            HasMany::make('addresses'),
            HasOne::make('shippingAddress'),
            HasOne::make('billingAddress'),
            HasMany::make('transactions'),
            BelongsTo::make('customer'),
            BelongsTo::make('user')
        ];
    }

    /**
     * The exposed scopes that could be provided
     * @param RestRequest $request
     * @return array
     */
    public function scopes(\Lomkit\Rest\Http\Requests\RestRequest $request): array
    {
        return [];
    }

    /**
     * The exposed limits that could be provided
     * @param RestRequest $request
     * @return array
     */
    public function limits(\Lomkit\Rest\Http\Requests\RestRequest $request): array
    {
        return [
            10,
            25,
            50
        ];
    }

    /**
     * The actions that should be linked
     * @param RestRequest $request
     * @return array
     */
    public function actions(\Lomkit\Rest\Http\Requests\RestRequest $request): array {
        return [];
    }

    /**
     * The instructions that should be linked
     * @param RestRequest $request
     * @return array
     */
    public function instructions(\Lomkit\Rest\Http\Requests\RestRequest $request): array {
        return [];
    }
}
