<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Lunar\Models\Address;
use Lunar\Models\Brand;
use Lunar\Models\Cart;
use Lunar\Models\CartLine;
use Lunar\Models\Channel;
use Lunar\Models\Collection;
use Lunar\Models\CollectionGroup;
use Lunar\Models\Country;
use Lunar\Models\Currency;
use Lunar\Models\Customer;
use Lunar\Models\CustomerGroup;
use Lunar\Models\Discount;
use Lunar\Models\Language;
use Lunar\Models\Order;
use Lunar\Models\OrderAddress;
use Lunar\Models\OrderLine;
use Lunar\Models\Price;
use Lunar\Models\Product;
use Lunar\Models\ProductType;
use Lunar\Models\ProductVariant;
use Lunar\Models\State;
use Lunar\Models\Tag;
use Lunar\Models\TaxClass;
use Lunar\Models\Transaction;

class LunarFakeDataSeeder extends Seeder
{
    public function run(): void
    {
        $currencies = collect();
        Currency::factory()->count(3)->make()->each(function (Currency $c) use (&$currencies) {
            $model = Currency::firstOrCreate(['code' => $c->code], $c->getAttributes());
            $currencies->push($model);
        });
        if ($currencies->isNotEmpty()) {
            $currencies->first()->update(['default' => true, 'enabled' => true]);
        }

        $languages = collect();
        Language::factory()->count(2)->make()->each(function (Language $l) use (&$languages) {
            $model = Language::firstOrCreate(['code' => $l->code], $l->getAttributes());
            $languages->push($model);
        });

        $countries = collect();
        Country::factory()->count(8)->make()->each(function (Country $c) use (&$countries) {
            $model = Country::firstOrCreate(['iso2' => $c->iso2], $c->getAttributes());
            $countries->push($model);
        });
        $countries->each(function (Country $country) {
            State::factory()->count(random_int(2, 5))->create([
                'country_id' => $country->id,
            ]);
        });

        $customerGroups = CustomerGroup::factory()->count(3)->create();
        if ($customerGroups->isNotEmpty()) {
            $customerGroups->first()->update(['default' => true]);
        }

        $customers = Customer::factory()->count(25)->create();
        $customers->each(function (Customer $customer) use ($countries, $customerGroups) {
           
            $customer->customerGroups()->sync(
                $customerGroups->random(random_int(1, min(2, $customerGroups->count())))->pluck('id')
            , false);

            $addresses = Address::factory()->count(random_int(1, 3))->create([
                'customer_id' => $customer->id,
                'country_id' => $countries->random()->id,
            ]);

            if ($addresses->isNotEmpty()) {
                $addresses->first()->update(['shipping_default' => true]);
                $addresses->last()->update(['billing_default' => true]);
            }
        });

        
        $channels = Channel::factory()->count(2)->create();

        
        $brands = Brand::factory()->count(6)->create();
        $productTypes = ProductType::factory()->count(3)->create();

        $taxClasses = TaxClass::factory()->count(2)->create();
        if ($taxClasses->isNotEmpty()) {
            $taxClasses->first()->update(['default' => true]);
        }

        $products = Product::factory()
            ->count(30)
            ->make()
            ->each(function (Product $product) use ($brands, $productTypes) {
                $product->brand()->associate($brands->random());
                $product->productType()->associate($productTypes->random());
                $product->save();
            });

        
        $variants = collect();
        foreach ($products as $product) {
            $count = random_int(1, 3);
            $variants = $variants->merge(
                ProductVariant::factory()->count($count)->create([
                    'product_id' => $product->id,
                    'tax_class_id' => $taxClasses->random()->id,
                ])
            );
        }

        
        foreach ($variants as $variant) {
            foreach ($currencies as $currency) {
                Price::factory()->create([
                    'currency_id' => $currency->id,
                    'priceable_type' => ProductVariant::class,
                    'priceable_id' => $variant->id,
                ]);
            }
        }

        
        $collectionGroups = CollectionGroup::factory()->count(2)->create();
        $collections = collect();
        foreach ($collectionGroups as $group) {
            $collections = $collections->merge(
                Collection::factory()->count(5)->create([
                    'collection_group_id' => $group->id,
                ])
            );
        }
        $collections->each(function (Collection $collection) use ($products) {
            $collection->products()->sync(
                $products->random(random_int(5, 12))->pluck('id')
            , false);
        });

        
        foreach ($channels as $channel) {
            $channel->products()->sync($products->random(Arr::random([10, 15, 20]))->pluck('id'), false);
            $channel->collections()->sync($collections->random(Arr::random([3, 4, 5]))->pluck('id'), false);
        }

        
        $discounts = Discount::factory()->count(4)->create();
        foreach ($discounts as $discount) {
            $discount->customerGroups()->sync($customerGroups->random(random_int(1, min(2, $customerGroups->count())))->pluck('id'), false);
            $discount->collections()->sync($collections->random(Arr::random([2, 3]))->pluck('id'), false);
            if (method_exists($discount, 'channels')) {
                $discount->channels()->sync($channels->pluck('id'), false);
            }
        }

        
        Tag::factory()->count(12)->create();

        
        $carts = Cart::factory()->count(15)->create([
            'currency_id' => $currencies->random()->id,
            'channel_id' => $channels->random()->id,
            'customer_id' => $customers->random()->id,
        ]);
        foreach ($carts as $cart) {
            $linesCount = random_int(1, 4);
            for ($i = 0; $i < $linesCount; $i++) {
                $variant = $variants->random();
                CartLine::factory()->create([
                    'cart_id' => $cart->id,
                    'purchasable_type' => ProductVariant::class,
                    'purchasable_id' => $variant->id,
                ]);
            }
        }

        
        $orders = Order::factory()->count(12)->create([
            'channel_id' => $channels->random()->id,
            'customer_id' => $customers->random()->id,
            'currency_code' => $currencies->random()->code,
        ]);
        foreach ($orders as $order) {
            
            OrderAddress::factory()->create([
                'order_id' => $order->id,
                'type' => 'shipping',
            ]);
            OrderAddress::factory()->create([
                'order_id' => $order->id,
                'type' => 'billing',
            ]);

            
            $linesCount = random_int(1, 5);
            for ($i = 0; $i < $linesCount; $i++) {
                $variant = $variants->random();
                OrderLine::factory()->create([
                    'order_id' => $order->id,
                    'purchasable_type' => ProductVariant::class,
                    'purchasable_id' => $variant->id,
                ]);
            }

        
            Transaction::factory()->count(random_int(1, 3))->create([
                'order_id' => $order->id,
            ]);
        }
    }
}
