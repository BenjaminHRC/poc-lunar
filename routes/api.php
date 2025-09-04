<?php

use App\Rest\Controllers\BrandsController;
use Lomkit\Rest\Facades\Rest;

Rest::resource('brands', BrandsController::class);
