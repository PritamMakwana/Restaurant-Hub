<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CodApiController;
use App\Http\Controllers\Api\CustomerAddressApiController;
use App\Http\Controllers\Api\FooterDetailsApiController;

use App\Http\Controllers\Api\FrontApiController;
use App\Http\Controllers\Api\GiftCardController;

use App\Http\Controllers\Api\IndexApiController;
use App\Http\Controllers\Api\NewMollieControllerApi;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\riders\RiderAuthController;
use App\Http\Controllers\Api\riders\{RiderOrderApiController, RiderCommissionControllerApi, RiderWalletApiController};
use App\Http\Controllers\Api\UserReferralApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\Frontend\IPAddressDetailsController;
use App\Http\Controllers\PopularItemsRestaurantController;
use App\Http\Controllers\User\UserProfileController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CityPostApiController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/


/* ----- API For Restaurant ----- */


/* --------------- Route Group For API --------------- */

Route::post('/login', [LoginController::class, 'apiLogin']);
Route::post('/register', [RegisterController::class, 'apiRegister']);

Route::apiResource('footerdetails', FooterDetailsApiController::class);

Route::group(['prefix' => 'user', 'middleware' => 'auth:api'], function () {
    Route::get('/profile', [UserProfileController::class, 'viewProfile']);
    Route::post('update-profile', [UserProfileController::class, 'updateProfile']);
    Route::get('/orders', [IndexApiController::class, 'showUserOrders']);
});

Route::group(['prefix' => 'details'], function () {

    Route::post('get-homepage-details', [FrontApiController::class, 'homepageDetails']);
    Route::get('restaurant/get-time-slot/{restaurantId}', [FrontApiController::class, 'getTimeSlot']);
    Route::post('change-order-type', [FrontApiController::class, 'changeOrderType']);
    Route::post('get-delivery-timings', [FrontApiController::class, 'getdeliveryTimings']);
});

Route::group(['prefix' => 'restaurant', 'middleware' => ['auth:api']], function () {
    Route::post('/add-to-cart/{productid}', [OrderApiController::class, 'addProductToCart']);
    Route::get('/get-cart-details', [OrderApiController::class, 'getCartDetails']);
    Route::get('/customer-addresses', [OrderApiController::class, 'getCustomerAddresses']);
    Route::post('/place-cod-order', [OrderApiController::class, 'placeCodOrder']);
});

Route::group(['prefix' => 'restaurant'], function () {
    Route::get('/get-products/{restaurant}', [OrderApiController::class, 'getRestaurantProducts']);
    Route::get('/get-product-details/{product}', [OrderApiController::class, 'getProductDetails']);
});

Route::prefix('product')->group(function () {

    Route::get('/restaurantpage/{restaurant_id}', [IndexApiController::class, 'resPageDetails']);

    Route::get('/view/modal/{id}', [IndexApiController::class, 'productViewAjax']);
});

Route::get('/get-restaurant-by-dishes-id/{id}', [IndexApiController::class, 'gridRestaurantPage']);
Route::get('/get-restaurants-by-food-category/{category}', [IndexApiController::class, 'getRequestFilteredCategory']);
Route::get('/get-food-category', [IndexApiController::class, 'getFoodCategory']);

Route::group(['prefix' => 'restaurant/cart'], function () {

    Route::post('/add-to-cart', [CartApiController::class, 'addToCart']);
    Route::get('/get-cart', [CartApiController::class, 'getCartProduct']);
    Route::post('/update-cart/{rowid}', [CartApiController::class, 'updateToCart']);
    Route::post('/remove-cart', [CartApiController::class, 'removeCartProduct']);

    Route::post('/cart-increment', [CartApiController::class, 'cartIncrement']);
    Route::post('/cart-decrement', [CartApiController::class, 'cartDecrement']);
});

/* --------------- Route Group For Checkout API --------------- */
Route::group(['prefix' => 'checkout', 'middleware' => ['auth:api']], function () {
    Route::get('/get-address-details', [CartApiController::class, 'getAddressDetails']);
    Route::post('/add-new-address', [CustomerAddressController::class, 'addCustomerAddress']);
    Route::post('/change-delivery-address', [CustomerAddressApiController::class, 'changeDeliveryAddress']);

    /* --------------- Mollie Routes ---------------- */
    Route::post('order/mollie-payment', [NewMollieControllerApi::class, 'preparePayment']);

    /* ------------------------- COD Routes ------------------- */
    Route::post('order/cod-payment', [CodApiController::class, 'prepareCodOrder']);
});


/* -------------------------  restaurant timing details ------------------- */
Route::group(['prefix' => 'checkout'], function () {

    Route::post('/apply-cart-coupon', [CartApiController::class, 'applyCoupon']);
});


/* --------------- Route For Gift Card API --------------- */
// Route::group(['prefix' => 'gift-card', 'middleware' => ['auth:api']], function () {
Route::get('/resturant-gift-card/get/{id}', [GiftCardController::class, 'resturantGiftCard']);
Route::get('/user-gift-card/get', [GiftCardController::class, 'userGiftCard'])->middleware('auth:api');
Route::post('/user-transfer-gift-card', [GiftCardController::class, 'transferGiftCard'])->middleware('auth:api');
Route::post('/purchase-gift-card', [GiftCardController::class, 'purchaseGiftCard'])->middleware('auth:api');
Route::post('/checkout/apply-gift-card', [CartApiController::class, 'applyGiftCard'])->middleware('auth:api');


// }); 

Route::post('/restaurant/calculate-discount', [CartApiController::class, 'calculateDiscount'])->middleware('auth:api');


/* ------------------------ Router for rider ---------------------------*/
Route::group(['prefix' => 'rider'], function () {
    Route::controller(RiderAuthController::class)->group(function () {
        Route::post('/login', 'login');
        Route::post('/logout', 'logout')->middleware('auth:rider-api');
    });

    Route::controller(RiderOrderApiController::class)->group(function () {
        Route::group(['middleware' => 'auth:rider-api'], function () {
            Route::get('/orders', 'getOrders');
            Route::get('/total-earning', 'totalEarning');
            Route::post('/change-order-status', 'ChangeOrderStatus');
        });
    });

    Route::controller(RiderCommissionControllerApi::class)->group(function () {
        Route::group(['middleware' => 'auth:rider-api'], function () {
            Route::post('/calculate-commission', 'calculateCommission');
        });
    });

    Route::group(['middleware' => 'auth:rider-api'], function () {
        Route::get('/commission-histories', [RiderCommissionControllerApi::class, 'getRiderCommissionHistories']);
        Route::post('/payout', [RiderCommissionControllerApi::class, 'getRiderPayout']);
    });


    Route::controller(RiderWalletApiController::class)->group(function () {
        Route::group(['middleware' => 'auth:rider-api'], function () {
            Route::get('/wallet', 'getWalletAmount');
            Route::post('/wallet/add-amount-online', 'storeWalletAmountOnline');
            Route::post('/wallet/add-amount-offline', 'storeWalletAmountOffline');
            Route::post('/wallet/confirm-rider-payment/{transactionId}', 'confirmRiderPayment')->name('confirm.rider.payment');
        });
    });
});

Route::group(['prefix' => 'referral','middleware' => 'auth:api'], function () {
    Route::post('/payout/request', [UserReferralApiController::class, 'payoutRequest']);
    Route::post('/payout/history', [UserReferralApiController::class, 'payoutHistory']);
});

// CityPostcode Api Routes

Route::get('/city-postcodes', [CityPostApiController::class, 'indexcitypostcode']);
Route::get('/city-postcodes/{id}', [CityPostApiController::class, 'show']);
Route::post('/city-postcodes', [CityPostApiController::class, 'store']);
Route::put('/city-postcodes/{id}', [CityPostApiController::class, 'update']);
Route::delete('/city-postcodes/{id}', [CityPostApiController::class, 'destroy']);