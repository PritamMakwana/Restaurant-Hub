<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class Cart
 *
 * This facade provides a "static" interface to the Cart utility service, 
 * allowing easy access to cart-related functionality across the application.
 *
 * @package App\Facades
 */
class Cart extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * This method defines the accessor key ('cartutility') that the 
     * Laravel service container uses to resolve the Cart service.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'cartutility';
    }
}
