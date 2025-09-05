<?php

use App\Rest\Controllers\AddressesController;
use App\Rest\Controllers\AttributesController;
use App\Rest\Controllers\BrandsController;
use App\Rest\Controllers\CartLinesController;
use App\Rest\Controllers\CartsController;
use App\Rest\Controllers\ChannelsController;
use App\Rest\Controllers\CollectionsController;
use App\Rest\Controllers\CountriesController;
use App\Rest\Controllers\CurrenciesController;
use App\Rest\Controllers\CustomerGroupsController;
use App\Rest\Controllers\CustomersController;
use App\Rest\Controllers\DiscountsController;
use App\Rest\Controllers\LanguagesController;
use App\Rest\Controllers\OrderLinesController;
use App\Rest\Controllers\OrdersController;
use App\Rest\Controllers\PricesController;
use App\Rest\Controllers\ProductsController;
use App\Rest\Controllers\ProductTypesController;
use App\Rest\Controllers\ProductVariantsController;
use App\Rest\Controllers\TagsController;
use App\Rest\Controllers\TaxClassesController;
use Illuminate\Support\Facades\Route;
use Lomkit\Rest\Facades\Rest;
use Lunar\FieldTypes\Text;
use Lunar\FieldTypes\TranslatedText;

// Core e-commerce resources
Rest::resource('products', ProductsController::class);
Rest::resource('productVariants', ProductVariantsController::class);
Rest::resource('productTypes', ProductTypesController::class);
Rest::resource('brands', BrandsController::class);
Rest::resource('collections', CollectionsController::class);

// Customer management
Rest::resource('customers', CustomersController::class);
Rest::resource('customerGroups', CustomerGroupsController::class);
Rest::resource('addresses', AddressesController::class);

// Order management
Rest::resource('orders', OrdersController::class);
Rest::resource('orderLines', OrderLinesController::class);

// Cart management
Rest::resource('carts', CartsController::class);
Rest::resource('cartLines', CartLinesController::class);

// Pricing and discounts
Rest::resource('prices', PricesController::class);
Rest::resource('discounts', DiscountsController::class);

// System configuration
Rest::resource('channels', ChannelsController::class);
Rest::resource('currencies', CurrenciesController::class);
Rest::resource('languages', LanguagesController::class);
Rest::resource('countries', CountriesController::class);

// Attributes and taxonomy
Rest::resource('attributes', AttributesController::class);
Rest::resource('tags', TagsController::class);
Rest::resource('taxClasses', TaxClassesController::class);

Route::get('test-route', function () {
    return [
        'name' => new TranslatedText(collect([
            'en' => new Text('1460 PATENT LEATHER BOOTS'),
        ])),
        'description' => new Text('Even more shades from our archive...'),
    ];
});
