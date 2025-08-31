<?php

use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\DeliveryChargesController;
use App\Http\Controllers\Admin\GiftCardController;
use App\Http\Controllers\Admin\PromotionsController;
use App\Http\Controllers\Admin\ReferralCodeController;
use App\Http\Controllers\Admin\RestaurantReviewsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\riders\RiderCommissionControllerApi;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SellerForgotPasswordController;
use App\Http\Controllers\AutoAddressController;
use App\Http\Controllers\Backend\AdminProfileController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CityPostController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\DeliveryPostcodeController;
use App\Http\Controllers\Backend\FoodCategoryController;
use App\Http\Controllers\Backend\FormController;
use App\Http\Controllers\Backend\OpeningshourController;
use App\Http\Controllers\Backend\OtherdetailsController;
use App\Http\Controllers\Backend\PayoutRequestController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\RestaurantController;
use App\Http\Controllers\Backend\RiderCommissionController;
use App\Http\Controllers\Backend\RiderController;
use App\Http\Controllers\Backend\RidersWalletController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\RolePermissionController;
use App\Http\Controllers\Backend\SellerRegisterController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\WebContactController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerAddressController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CodController;
use App\Http\Controllers\Frontend\FooterDetailsController;
use App\Http\Controllers\Frontend\GuestUserController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\LanguageController;
use App\Http\Controllers\Frontend\PurchaseGiftCardController;
use App\Http\Controllers\Frontend\UserReferralController;
use App\Http\Controllers\GcOrderController;
use App\Http\Controllers\GcPrinterController;
use App\Http\Controllers\geoController;
use App\Http\Controllers\MollieController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\RestaurantRepresentativesController;
use App\Http\Controllers\Seller\SellerBankController;
use App\Http\Controllers\Seller\SellerOrdersController;
use App\Http\Controllers\Seller\SellerWalletController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerMollieController;
use App\Http\Controllers\User\CartPageController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\WishlistController;
use App\Http\Controllers\{NewMollieController, StripePaymentController};
use App\Http\Controllers\Admin\AdminRestaurantRepresentativesController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;




// Laravel Locallization Begins ///
Route::group(['prefix' => LaravelLocalization::setLocale()], function () {


    /* ----------- Admin Auth Routes ----------- */

    Route::group(['prefix' => 'admin'], function () {
        Route::get('/login', [AdminController::class, 'Index'])->name('login_form');
        Route::post('/login/owner', [AdminController::class, 'Login'])->name('admin.login');
        Route::get('/register', [AdminController::class, 'AdminRegister'])->name('admin.register');
        Route::post('/register/create', [AdminController::class, 'AdminRegisterCreate'])->name('admin.register.create');
    });

    /* -------------- Admin Dashboard Routes -------------- */

    Route::group(['prefix' => 'admin', 'middleware' => ['admin', 'role']], function () {
        Route::get('/dashboard', [AdminController::class, 'Dashboard'])->name('admin.dashboard');
        Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
        Route::get('/profile', [AdminProfileController::class, 'AdminProfile'])->name('admin.profile');
        Route::get('/edit', [AdminProfileController::class, 'AdminProfileEdit'])->name('adminprofile.edit');
        Route::post('/store', [AdminProfileController::class, 'AdminProfileStore'])->name('adminprofile.store');
        Route::get('/changepassword', [AdminProfileController::class, 'AdminChangePassword'])->name('adminpassword.change');
        Route::post('/updatepassword', [AdminProfileController::class, 'AdminUpdatePassword'])->name('update.password');
        Route::get('/manage-orders', [AdminOrderController::class, 'index'])->name('admin.manage.orders');
        Route::post('manage-orders', [AdminOrderController::class, 'indexDatatable'])->name('admin.manage.orders.datatable');
        Route::post('get-comission', [AdminOrderController::class, 'getComissionByFilters'])->name('admin.orders.getcomission');
        Route::post('new-orders-stream', [AdminOrderController::class, 'newOrdersStream'])->name('admin.realtime.orders.stream');
        Route::post('change-order-notification', [AdminOrderController::class, 'adminChangeOrderNotification'])->name('admin.order.notification.change');
        Route::get('mark-read-notifications', [AdminOrderController::class, 'adminMarkReadNotifications'])->name('admin.mark.read.notifications.alert');
        Route::get('manage-order/{order}', [AdminOrderController::class, 'manageOrder'])->name('admin.manage.order');
        Route::post('orders/{order}/send-food-preparation-time-notification', [AdminOrderController::class, 'sendFoodPreparationTimeNotification'])->name('admin.send.food.preparation.time.notification');



        Route::get('/manage-showorders-fordelete', [AdminOrderController::class, 'showOrderforDelete'])->name('admin.showorder.fordelete');
        Route::get('/order-full-details/{order}', [AdminOrderController::class, 'getOrderFullDetails'])->name('admin.order.full.details');
        Route::get('/delete-order/{id}', [AdminOrderController::class, 'manageDeleteOrder'])->name('admin.delete.orders');



        Route::post('update-order-status/{order}', [AdminOrderController::class, 'updateOrder'])->name('admin.manage.order.update');
        Route::get('printer/manage', [GcPrinterController::class, 'index'])->name('admin.manage.printer');
        Route::post('printer/manage', [GcPrinterController::class, 'update'])->name('gcprinter.store');
        Route::get('/configurations', [ConfigurationController::class, 'index'])->name('admin.configurations');
        Route::post('/configurations', [ConfigurationController::class, 'update'])->name('admin.configurations.update');
        Route::get('/promotions', [PromotionsController::class, 'index'])->name('admin.promotions');
        Route::post('/add-coupon', [PromotionsController::class, 'addCoupon'])->name('admin.coupon.add');
        Route::get('/edit-coupon/{coupon}', [PromotionsController::class, 'edit'])->name('admin.coupon.edit');
        Route::post('/update-coupon/{coupon}', [PromotionsController::class, 'update'])->name('admin.coupon.update');
        Route::post('/delete-coupon/{coupon}', [PromotionsController::class, 'destroy'])->name('admin.coupon.delete');
        Route::get('manage-restaurant-reviews', [RestaurantReviewsController::class, 'manageReviews'])->name('admin.manage.restaurant.reviews');
        Route::post('update-restaurant-review-status', [RestaurantReviewsController::class, 'setReviewStatus'])->name('admin.manage.restaurant.reviews.setstatus');

        Route::post('/generate-receipt', [ConfigurationController::class, 'generateReceipt'])->name('admin.generate-receipt');
        Route::post('/configure-receipt-pinter', [ConfigurationController::class, 'setConfigReceipt'])->name('admin.configure.receipt.pinter');

        Route::get('/riders', [RiderController::class, 'index'])->name('admin.riders');
        Route::get('/view-rider/{riderId}', [RiderController::class, 'viewRider'])->name('view.rider');
        Route::put('/rider/update/{id}', [RiderController::class, 'update'])->name('rider.update');

        Route::get('/approve-rider/{riderId}', [RiderController::class, 'approveRider'])->name('approve.rider');
        Route::get('/reject-rider/{riderId}', [RiderController::class, 'rejectRider'])->name('reject.rider');
        Route::get('/riders/wallet', [RidersWalletController::class, 'index'])->name('admin.riders.wallet');
        Route::get('/rider/wallet/{rider}', [RidersWalletController::class, 'show'])->name('admin.rider.wallet');
        Route::get('/rider/wallet/transactions/{rider}', [RidersWalletController::class, 'getTransactions'])->name('admin.rider.wallet.transactions');
        Route::get('/rider/wallet/transactions/status/change/{id}/{status}', [RidersWalletController::class, 'changeTransactionStatus'])->name('admin.rider.wallet.transaction.status.change');
        Route::get('/manage-mollie', [MollieController::class, 'manageMollie'])->name('admin.manage.mollie');
        Route::get('/manage-stripe', [StripePaymentController::class, 'manageStripe'])->name('admin.manage.stripe');

        Route::get('/payouts', [PayoutRequestController::class, 'index'])->name('admin.payouts');
        Route::get('/payout-request-change-status/{payout}/{status}', [PayoutRequestController::class, 'changeStatus'])->name('admin.payouts.status.change');
    });

    Route::group(['prefix' => 'admin/rider', 'middleware' => ['admin', 'role']], function () {
        Route::get('/commission', [RiderCommissionController::class, 'commission'])->name('admin.riders.commission');
        Route::post('/commission/store', [RiderCommissionController::class, 'store'])->name('admin.riders.commission.store');
        Route::get('/commission/edit/{id}', [RiderCommissionController::class, 'edit'])->name('admin.riders.commission.edit');
        Route::post('/commission/update', [RiderCommissionController::class, 'update'])->name('admin.riders.commission.update');
        Route::get('/commission/destroy/{id}', [RiderCommissionController::class, 'destroy'])->name('admin.riders.commission.destroy');

        Route::get('/commission/histories', [RiderCommissionController::class, 'getRiderCommissionHistories'])->name('admin.riders.commission.histories');
        Route::get('/commission/histories/edit/{id}', [RiderCommissionController::class, 'editRiderCommissionHistories'])->name('admin.riders.commission.histories.edit');
        Route::post('/commission/histories/update', [RiderCommissionController::class, 'updateRiderCommissionHistories'])->name('admin.riders.commission.histories.update');
    });

    Route::group(['prefix' => 'admin/delivery-charges', 'middleware' => ['admin', 'role']], function () {
        Route::get('/', [DeliveryChargesController::class, 'index'])->name('admin.delivery.charges');
        Route::post('/store', [DeliveryChargesController::class, 'store'])->name('admin.delivery.charges.store');
        Route::delete('/delete/{id}', [DeliveryChargesController::class, 'destroy'])->name('admin.delivery.charges.destroy');
        Route::get('/view/{id}', [DeliveryChargesController::class, 'view'])->name('admin.delivery.charges.view');
        Route::post('/store-distance', [DeliveryChargesController::class, 'storeDistance'])->name('admin.delivery.store.distance');
        Route::post('/delete-distance', [DeliveryChargesController::class, 'destroyDistance'])->name('admin.delivery.delete.distance');
    });



    /* ------------------- Seller Auth Routes ------------------ */

    Route::group(['prefix' => 'seller'], function () {
        Route::get('/login', [SellerController::class, 'SellerIndex'])->name('seller_login_from');
        Route::post('/login/owner', [SellerController::class, 'SellerLogin'])->name('seller.login');
        Route::get('/register', [SellerController::class, 'SellerRegister'])->name('seller.register');
        Route::post('/register/create', [SellerController::class, 'SellerRegisterCreate'])->name('seller.register.create');
        Route::get('/sellerlistview', [SellerController::class, 'SellerView'])->name('sellerlist')->middleware('role');
        Route::get('/delete/{id}', [SellerController::class, 'SellerDelete'])->name('seller.delete')->middleware('role');
        Route::get('/seller-edit/{seller}', [SellerController::class, 'edit'])->name('seller.edit')->middleware('role');
        Route::post('/seller-update/{seller}', [SellerController::class, 'update'])->name('seller.update')->middleware('role');
        Route::get('/inactive/{id}', [SellerController::class, 'SellerInActive'])->name('seller.inactive')->middleware('role');
        Route::get('/active/{id}', [SellerController::class, 'SellerActive'])->name('seller.active')->middleware('role');
        Route::get('connect-mollie-account', [SellerMollieController::class, 'index'])->name('seller.mollie.index');
        Route::get('/mollie-connect', [MollieController::class, 'index'])->name('mollie-connect-redirect');
        Route::get('/mollie-revoke-account', [MollieController::class, 'revokeMollieAccount'])->name('mollie-revoke-account');
        Route::get('/get-mollie-token', [MollieController::class, 'saveToken'])->name('mollie-save-token');
        Route::get('forget-password', [SellerForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
        Route::post('forget-password', [SellerForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
        Route::get('reset-password/{token}/{email}', [SellerForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
        Route::post('reset-password', [SellerForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');
        Route::get('profile', [SellerController::class, 'profileIndex'])->name('seller.profile');
        Route::post('profile', [SellerController::class, 'profileUpdate'])->name('seller.update.profile');
        Route::get('wallet', [SellerWalletController::class, 'index'])->name('seller.wallet');
        Route::get('wallet/transactions/{sellerWallet}', [SellerWalletController::class, 'getTransactions'])->name('seller.wallet.transactions');
        Route::get('wallet/payout-request', [SellerWalletController::class, 'requestPayout'])->name('seller.pay.out.request');
        Route::get('wallet/payouts', [SellerWalletController::class, 'payouts'])->name('seller.payouts');
        Route::get('bank', [SellerBankController::class, 'index'])->name('seller.bank');
        Route::post('bank', [SellerBankController::class, 'storeOrUpdate'])->name('seller.bank.create.update');


// SELLER IMPORT EXPORT ROUTES

Route::get('/import-seller', [SellerController::class, 'importSeller'])->name('importseller');
Route::post('/importseller', [SellerController::class, 'ImportSellerList'])->name('seller.import');

Route::get('/exportseller-excel', [SellerController::class, 'exportSellerIntoExcel'])->name('exportSellers.excel');
Route::get('/exportsellerIntoCSV', [SellerController::class, 'exportSellerIntoCSV'])->name('exportSellers.csv');





    });

    /* ------------------- Seller Request Routes ------------------ */


    /* ------------------- Restaurant Representatives Routes ------------------ */
    Route::group(['prefix' => 'restaurant-representatives'], function () {
        Route::get('register', [RestaurantRepresentativesController::class, 'showRegisterForm'])->name('restaurant-representatives.register');
        Route::post('register', [RestaurantRepresentativesController::class, 'register'])->name('restaurant-representatives.register.post.register');
        Route::get('login', [RestaurantRepresentativesController::class, 'showLoginForm'])->name('restaurant-representatives.login');
        Route::post('login', [RestaurantRepresentativesController::class, 'login'])->name('restaurant-representatives.post.login');
    });

    Route::group(['prefix' => 'restaurant-representatives', 'middleware' => 'auth.restaurant-representatives'], function () {
        Route::get('dashboard', [RestaurantRepresentativesController::class, 'dashboard'])->name('restaurant-representatives.dashboard');
        Route::get('fetch-payout', [RestaurantRepresentativesController::class, 'fetchPayout'])->name('restaurant-representatives.fetchPayout');
        Route::post('store-payout', [RestaurantRepresentativesController::class, 'storePayout'])->name('restaurant-representatives.storePayout');

        Route::get('logout', [RestaurantRepresentativesController::class, 'logout'])->name('restaurant-representatives.logout');
    });
    /* ------------------- Restaurant Representatives Request Routes ------------------ */

    Route::group(['prefix' => 'admin/restaurant-representatives', 'middleware' => ['admin', 'role']], function () {
        Route::get('', [AdminRestaurantRepresentativesController::class, 'index'])->name('admin.restaurant.representative');
        Route::get('fetch-restaurant-representatives', [AdminRestaurantRepresentativesController::class, 'fetchRestaurantRepresentatives'])->name('admin.fetch.restaurant.representative');

        Route::get('details/{id}', [AdminRestaurantRepresentativesController::class, 'view'])->name('admin.restaurant.representative.view');
       
        Route::post('restaurant-representatives-update-payout', [AdminRestaurantRepresentativesController::class, 'updatePayout'])->name('admin.restaurant.representative.update.payout');

        Route::get('setting', [AdminRestaurantRepresentativesController::class, 'setting'])->name('admin.restaurant.representative.setting');
        Route::post('setting-save', [AdminRestaurantRepresentativesController::class, 'settingSave'])->name('admin.restaurant.representative.setting.save');
    });


    Route::get('/newsellerlistview', [SellerRegisterController::class, 'newRequestsellerView'])->name('newrequest.sellerlist')->middleware('role');



    /* ------------------- Seller owner category Routes ------------------ */

    Route::group(['prefix' => 'seller/category'], function () {

        Route::post('/store', [SellerController::class, 'CategoryStore'])->name('owner.category.store');
        Route::get('/edit', [SellerController::class, 'CategoryEdit'])->name('owner.category.edit');
        Route::get('/delete/{id}', [SellerController::class, 'deleteCategory'])->name('owner.category.delete');
    });


    /* ----------- Request to submit a Restaurant ----------- */

    Route::get('/submit-seller', [SellerRegisterController::class, 'submitSeller'])->name('submit.seller');
    Route::post('/become-seller', [SellerRegisterController::class, 'becomeSellerStore'])->name('become.seller.register');

    /* ------------------- Customer (User) Adress Routes ------------------------- */
    Route::group(['prefix' => 'customer', 'middleware' => ['admin', 'role']], function () {
        Route::get('/customerlistview', [CustomerAddressController::class, 'customerView'])->name('customerlist');
        Route::get('/inactive/{id}', [CustomerAddressController::class, 'customerInActive'])->name('customer.inactive');
        Route::get('/active/{id}', [CustomerAddressController::class, 'customerActive'])->name('customer.active');
        Route::post('/profile-update', [CustomerAddressController::class, 'profileUpdate'])->name('customer.profile.update');
    });



    /* ------------------- Seller Dashboard Routes -------------------- */

    Route::group(['prefix' => 'seller', 'middleware' => 'seller'], function () {
        Route::get('/dashboard', [SellerController::class, 'SellerDashboard'])->name('seller.dashboard');
        Route::get('manage-orders', [SellerOrdersController::class, 'index'])->name('seller.manage.orders');
        Route::post('manage-orders', [SellerOrdersController::class, 'indexDatatable'])->name('seller.manage.orders.datatable');

        Route::get('/manage-show-orders-fordelete', [SellerOrdersController::class, 'showOrderforDelete'])->name('seller.showorder.fordelete');
        Route::get('/delete-order/{id}', [SellerOrdersController::class, 'deleteOrder'])->name('seller.delete.orders');
        Route::get('/order-full-details/{order}', [SellerOrdersController::class, 'getOrderFullDetails'])->name('seller.order.full.details');

        Route::post('new-orders-stream', [SellerOrdersController::class, 'newOrdersStream'])->name('seller.realtime.orders.stream');
        Route::post('change-order-notification', [SellerOrdersController::class, 'sellerChangeOrderNotification'])->name('seller.order.notification.change');
        Route::get('mark-read-notifications', [SellerOrdersController::class, 'sellerMarkReadNotifications'])->name('seller.mark.read.notifications.alert');
        Route::get('manage-order/{order}', [SellerOrdersController::class, 'manageOrder'])->name('seller.manage.order');

        Route::post('orders/{order}/send-food-preparation-time-notification', [SellerOrdersController::class, 'sendFoodPreparationTimeNotification'])->name('seller.send.food.preparation.time.notification');

        Route::post('update-order-status/{order}', [SellerOrdersController::class, 'updateOrder'])->name('seller.manage.order.update');
        Route::get('/logout', [SellerController::class, 'SellerLogout'])->name('seller.logout');
        Route::get('sellerdashboard/restaurant', [SellerController::class, 'SellerDashboardRestaurantView'])->name('seller.dashboard.restaurant');
        Route::get('sellerdashboard/restaurant-edit', [SellerController::class, 'SellerDashboardRestaurantEdit'])->name('seller.dashboard.restaurant_edit');
        Route::get('sellerdashboard/configuration', [SellerController::class, 'configuration'])->name('seller.dashboard.configuration');
        Route::post('sellerdashboard/configure-receipt-pinter', [SellerController::class, 'setSellerConfigReceipt'])->name('seller.configure.receipt.pinter');
        Route::get('sellerdashboard/category', [SellerController::class, 'SellerDashboardCategoryView'])->name('seller.dashboard.category');
        Route::get('/manage-mollie', [MollieController::class, 'SellerManageMollie'])->name('seller.manage.mollie');
    });

    /*------------- seller owner route for products  -------------- */
    Route::group(['prefix' => 'seller', 'middleware' => 'seller'], function () {
        Route::get('sellerdashboard/product', [SellerController::class, 'SellerDashboardProductView'])->name('seller.dashboard.product');
        Route::get('sellerdashboard/product/create', [SellerController::class, 'SellerDashboardProductCreate'])->name('seller.dashboard.product.create');
        Route::post('sellerdashboard/product/store', [SellerController::class, 'SellerDashboardProductStore'])->name('seller.dashboard.product.store');

        Route::get('sellerdashboard/product/edit/{id}', [SellerController::class, 'SellerDashboardProductEdit'])->name('seller.dashboard.product.edit');
        Route::post('sellerdashboard/product/update', [SellerController::class, 'SellerDashboardProductUpdate'])->name('seller.dashboard.product.update');
        Route::get('sellerdashboard/product/delete/{id}', [SellerController::class, 'SellerDashboardProductDelete'])->name('seller.dashboard.product.delete');
        Route::get('sellerdashboard/product/inactive/{id}', [SellerController::class, 'SellerDashboardProductInactive'])->name('seller.dashboard.product.inactive');
        Route::get('sellerdashboard/product/active/{id}', [SellerController::class, 'SellerDashboardProductActive'])->name('seller.dashboard.product.active');

        Route::post('sellerdashboard/product/image/update', [SellerController::class, 'SellerDashboardMultiImageUpdate'])->name('seller.update-product-image');
    });




    /*------------- Dashboard Route -------------- */

    Route::group(['prefix' => 'dashboard', 'middleware' => 'auth'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });


    /* ----------- Public Routes ----------- */
    Route::get('/contact', [ContactController::class, 'index']);
    Route::post('/post', [ContactController::class, 'ContactStore'])->name('post');
    Route::get('/', [IndexController::class, 'index'])->name('homepage');
    Route::get('/user/logout', [IndexController::class, 'UserLogout'])->name('user.logout');
    Route::get('/user/profileupdate', [IndexController::class, 'viewProfile'])->name('userprofile.update');
    Route::post('/user/profileupdate', [IndexController::class, 'updateProfile'])->name('user.profile.update.store');
    Route::get('/user/useraccountdelete', [IndexController::class, 'deleteUseraccount'])->name('useraccount.delete');

    Route::get('/user/requestdeleteuserview', [IndexController::class, 'viewRequestdeleteuser'])->name('request.account.delete');
    Route::post('/user/request_useraccountdelete', [IndexController::class, 'deleteUseraccountStore'])->name('request.useraccount.delete');


    Route::get('/user/orders', [IndexController::class, 'showUserOrders'])->name('user.orders.show');
    Route::get('/user/order/gift/card', [IndexController::class, 'userGiftCard'])->name('user.orders.gift.card');


    Route::post('/user/check-email-exist', [IndexController::class, 'checkEmailExist'])->name('user.check.email.exist');
    Route::get('/user/manage-addresses', [IndexController::class, 'manageUserAddresses'])->name('user.addresses.manage');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/become-rider', [IndexController::class, 'becomeRider'])->name('become.rider');
    Route::post('/become-rider', [IndexController::class, 'becomeRiderStore'])->name('become.rider.register');

    Route::get('/contact-details', [ContactController::class, 'contactDetails'])->name('contacts.details');


    Auth::routes();

    /* -------------- Restaurant Routes -------------- */

    Route::group(['prefix' => 'restaurant', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [RestaurantController::class, 'RestaurantView'])->name('all.restaurant');
        Route::get('/add', [RestaurantController::class, 'RestaurantAdd'])->name('add.restaurant');
        Route::post('/store', [RestaurantController::class, 'RestaurantStore'])->name('restaurant.store');
        Route::get('/edit/{id}', [RestaurantController::class, 'RestaurantEdit'])->name('restaurant.edit');
        Route::post('/update/{id}', [RestaurantController::class, 'RestaurantUpdate'])->name('restaurant.update');
        Route::post('/seller/update/{id}', [RestaurantController::class, 'restaurantUpdateSellerOwn'])->name('seller.restaurant.update');
        Route::get('/delete/{id}', [RestaurantController::class, 'RestaurantDelete'])->name('restaurant.delete');
        Route::get('/restaurantviewdetails/{id}', [RestaurantController::class, 'RestaurantViewDetails'])->name('restaurant.viewdetails');
        Route::get('/inactive/{id}', [RestaurantController::class, 'RestaurantInactive'])->name('restaurant.inactive');
        Route::get('/active/{id}', [RestaurantController::class, 'RestaurantActive'])->name('restaurant.active');

        Route::get('/update-all-lat-long', [RestaurantController::class, 'updateAllLatitudeLongitude']);



// RESTAURANT IMPORT EXPORT ROUTES

        Route::get('/import-restaurant', [RestaurantController::class, 'importRestaurant'])->name('importrestaurant');
        Route::post('/importrestaurants', [RestaurantController::class, 'ImportRestaurantList'])->name('restaurant.import');

        Route::get('/exportrestaurant-excel', [RestaurantController::class, 'exportRestaurantIntoExcel'])->name('exportRestaurants.excel');
        Route::get('/exportrestaurantIntoCSV', [RestaurantController::class, 'exportRestaurantIntoCSV'])->name('exportRestaurants.csv');

    });

    /* -------------- Users Routes -------------- */

    Route::group(['prefix' => 'users', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [RoleController::class, 'index'])->name('all.roles.view');
        Route::get('/fetch-roles', [RoleController::class, 'fetchRoles'])->name('roles.fetch.all');
        Route::get('/edit-role/{id}', [RoleController::class, 'edit'])->name('roles.edit');
        Route::post('/update-role/{id}', [RoleController::class, 'updateRole'])->name('roles.update');
        Route::get('/delete-role/{id}', [RoleController::class, 'delete'])->name('roles.delete');
    });

    /* -------------- Role Permission Routes -------------- */

    Route::group(['prefix' => 'role-permission', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [RolePermissionController::class, 'view'])->name('role.permission.view');
        Route::get('/fetch-data', [RolePermissionController::class, 'fetchData'])->name('role.permission.fetch.data');
        Route::get('/create', [RolePermissionController::class, 'create'])->name('role.permission.create');
        Route::post('/create', [RolePermissionController::class, 'store'])->name('role.permission.store');
        Route::get('/edit/{id}', [RolePermissionController::class, 'edit'])->name('role.permission.edit');
        Route::post('/update', [RolePermissionController::class, 'update'])->name('role.permission.update');
        Route::get('/delete/{id}', [RolePermissionController::class, 'destroy'])->name('role.permission.delete');
    });

    /* -------------- Admin Opening Hours Routes -------------- */

    Route::group(['prefix' => 'open', 'middleware' => ['admin', 'role']], function () {
        Route::get('/viewopeningshour', [OpeningshourController::class, 'OpenView'])->name('view.openinghours');
        Route::get('/view', [OpeningshourController::class, 'OpenView'])->name('all.open');
        Route::get('/add', [OpeningshourController::class, 'OpenAdd'])->name('add.open');
        Route::post('/store', [OpeningshourController::class, 'OpenStore'])->name('open.store');
        Route::get('/edit/{id}', [OpeningshourController::class, 'OpenEdit'])->name('open.edit');
        Route::post('/update', [OpeningshourController::class, 'OpenUpdate'])->name('open.update');
        Route::get('/delete/{id}', [OpeningshourController::class, 'OpenDelete'])->name('open.delete');


// OPENINGHOURS IMPORT EXPORT ROUTES

    Route::get('/import-openinghours', [OpeningshourController::class, 'importOpeninghours'])->name('importopeninghours');
    Route::post('/importopeninghours', [OpeningshourController::class, 'ImportOpeninghourslist'])->name('openinghours.import');

    Route::get('/exportopeninghours-excel', [OpeningshourController::class, 'exportOpeninghoursIntoExcel'])->name('exportOpeninghours.excel');
    Route::get('/exportopeninghoursIntoCSV', [OpeningshourController::class, 'exportOpeninghoursIntoCSV'])->name('exportOpeninghours.csv');




    });

    /* -------------- Other Details Routes -------------- */

    Route::group(['prefix' => 'other', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [OtherdetailsController::class, 'OtherView'])->name('all.otherview');
        Route::get('/add', [OtherdetailsController::class, 'OtherAdd'])->name('add.otherdetails');
        Route::post('/store', [OtherdetailsController::class, 'OtherStore'])->name('otherdetails.store');
    });


    /* -------------- Form Routes -------------- */

    Route::group(['prefix' => 'form'], function () {
        Route::get('new', [FormController::class, 'index'])->name('form.new');
        Route::post('save', [FormController::class, 'saveRecord'])->name('form.save');
    });


    /* -------------- Admin All Categories Route -------------- */

    Route::group(['prefix' => 'category', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [CategoryController::class, 'CategoryView'])->name('view.category');
        Route::post('/store', [CategoryController::class, 'CategoryStore'])->name('category.store');
        Route::get('/store-session-message', function () {
            return redirect()->route('view.category')->with('success', 'Category Added Successfully.');
        })->name('set.category.store.session.message');
        Route::get('/edit/{id}', [CategoryController::class, 'CategoryEdit'])->name('category.edit');
        Route::post('/update', [CategoryController::class, 'CategoryUpdate'])->name('category.update');
        Route::get('/update-session-message', function () {
            return redirect()->route('view.category')->with('success', 'Category is updated.');
        })->name('set.category.update.session.message');
        Route::get('/delete/{id}', [CategoryController::class, 'CategoryDelete'])->name('category.delete');
    });

    /* -------------- Admin Sub Categories Route -------------- */

    Route::group(['prefix' => 'subcategory', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [SubCategoryController::class, 'SubCategoryView'])->name('view.subcategory');
        Route::post('/store', [SubCategoryController::class, 'SubCategoryStore'])->name('subcategory.store');
        Route::get('/edit/{id}', [SubCategoryController::class, 'SubCategoryEdit'])->name('subcategory.edit');
        Route::post('/update', [SubCategoryController::class, 'SubCategoryUpdate'])->name('subcategory.update');
        Route::get('/delete/{id}', [SubCategoryController::class, 'SubCategoryDelete'])->name('subcategory.delete');
        Route::get('/subcategory/ajax/{category_id}', [SubCategoryController::class, 'GetSubCategory']);
    });


    /* -------------- Admin Sub-Sub Categories Route -------------- */

    Route::group(['prefix' => 'subsubcategory', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [SubCategoryController::class, 'SubSubCategoryView'])->name('all.subsubcategory');
        Route::get('/subcategory/ajax/{category_id}', [SubCategoryController::class, 'GetSubCategory']);
        Route::post('/store', [SubCategoryController::class, 'SubSubCategoryStore'])->name('subsubcategory.store');
        Route::get('/edit/{id}', [SubCategoryController::class, 'SubSubCategoryEdit'])->name('subsubcategory.edit');
        Route::post('/update', [SubCategoryController::class, 'SubsubCategoryUpdate'])->name('subsubcategory.update');
        Route::get('/delete/{id}', [SubCategoryController::class, 'SubSubCategoryDelete'])->name('subsubcategory.delete');



        Route::get('/subsubcategory/subcategory-seller/ajax/{categoryId}', [SubCategoryController::class, 'SubSubCategoryAjax'])->name('subcategory-seller.ajax');
    });



    /* -------------- Admin Products All Route -------------- */

    Route::group(['prefix' => 'product', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [ProductController::class, 'ProductView'])->name('viewproducts');
        Route::get('/add', [ProductController::class, 'ProductAdd'])->name('addproduct');
        Route::post('/store', [ProductController::class, 'ProductStore'])->name('product.store');
        Route::get('/edit/{id}', [ProductController::class, 'ProductEdit'])->name('product.edit');
        Route::post('/update', [ProductController::class, 'ProductUpdate'])->name('product.update');
        Route::get('/delete/{id}', [ProductController::class, 'ProductDelete'])->name('product.delete');
        Route::post('/image/update', [ProductController::class, 'MultiImageUpdate'])->name('update-product-image');
        Route::get('/inactive/{id}', [ProductController::class, 'ProductInactive'])->name('product.inactive');
        Route::get('/active/{id}', [ProductController::class, 'ProductActive'])->name('product.active');
    });


    /* -------------- Admin Main Slider Route -------------- */

    Route::group(['prefix' => 'slider', 'middleware' => ['admin', 'role']], function () {
        Route::get('/view', [SliderController::class, 'MainSliderView'])->name('view-mainslider');
        Route::post('/store', [SliderController::class, 'MainSliderStore'])->name('slider.store');
        Route::get('/edit/{id}', [SliderController::class, 'MainSlideEdit'])->name('slider.edit');
        Route::post('/update', [SliderController::class, 'MainSlideUpdate'])->name('slider.update');
        Route::get('/delete/{id}', [SliderController::class, 'MainSlideDelete'])->name('slider.delete');
        Route::get('/inactive/{id}', [SliderController::class, 'SliderInActive'])->name('slider.inactive');
        Route::get('/active/{id}', [SliderController::class, 'SliderActive'])->name('slider.active');
        Route::get('/viewdetails', [SliderController::class, 'ViewSliderDetails'])->name('viewsliderdetails');
    });

    /* -------------- Admin Terms Route -------------- */





    /* -------------- Country / City / Post Code Route -------------- */

    Route::group(['prefix' => 'restaurant', 'middleware' => ['admin', 'role']], function () {
        Route::get('/viewcitycode', [CityPostController::class, 'CityPostcodeView'])->name('view-citypostcode');
        Route::post('/storecity', [CityPostController::class, 'CityPostcodeStore'])->name('citypostcode.store');
        Route::get('/editcity/{id}', [CityPostController::class, 'CityPostcodeEdit'])->name('citypostcode.edit');
        Route::post('/updatecity', [CityPostController::class, 'CityPostcodeUpdate'])->name('citypost.update');
        Route::get('/deletecity/{id}', [CityPostController::class, 'CityPostcodeDelete'])->name('citypostcode.delete');
        Route::get('/inactive/{id}', [CityPostController::class, 'CityPostcodeInActive'])->name('citypostcode.inactive');
        Route::get('/active/{id}', [CityPostController::class, 'CityPostcodeActive'])->name('citypostcode.active');
    });


    /* -------------- Food (Dishes) Category Route -------------- */

    Route::group(['prefix' => 'foodcategory', 'middleware' => ['admin', 'role']], function () {
        Route::get('/viewfoodcategory', [FoodCategoryController::class, 'FoodCategoryView'])->name('view-foodcategory');
        Route::post('/storefoodcategory', [FoodCategoryController::class, 'FoodCategoryStore'])->name('foodcategory.store');
        Route::get('/food-category-store-session-message', function () {
            return redirect()->route('view-foodcategory')->with('success', 'Food Category Added Successfully.');
        })->name('set.food.category.store.session.message');
        Route::get('/editfoodcategory/{id}', [FoodCategoryController::class, 'FoodCategoryEdit'])->name('foodcategory.edit');
        Route::post('/updatefoodcategory', [FoodCategoryController::class, 'FoodCategoryUpdate'])->name('foodcategory.update');

        Route::get('/food-category-update-session-message', function () {
            return redirect()->route('view-foodcategory')->with('success', 'Food Category is updated.');
        })->name('set.food.category.update.session.message');

        Route::get('/deletefoodcategory/{id}', [FoodCategoryController::class, 'FoodCategoryDelete'])->name('foodcategory.delete');
        Route::get('/inactive/{id}', [FoodCategoryController::class, 'FoodCategoryInActive'])->name('foodcategory.inactive');
        Route::get('/active/{id}', [FoodCategoryController::class, 'FoodCategoryActive'])->name('foodcategory.active');
    });

    /* -------------- Admin Coupon Manage Route -------------- */

    Route::group(['prefix' => 'coupons', 'middleware' => ['admin', 'role']], function () {
        Route::get('/viewcoupon', [CouponController::class, 'CouponView'])->name('manage-coupon');
        Route::post('/couponstore', [CouponController::class, 'CouponStore'])->name('coupon.store');
        Route::get('/couponedit/{id}', [CouponController::class, 'CouponEdit'])->name('coupon.edit');
        Route::post('/couponupdate/{id}', [CouponController::class, 'CouponUpdate'])->name('coupon.update');
        Route::get('/coupondelete/{id}', [CouponController::class, 'CouponDelete'])->name('coupon.delete');
        Route::get('/inactive/{id}', [CouponController::class, 'CouponInActive'])->name('coupon.inactive');
        Route::get('/active/{id}', [CouponController::class, 'CouponActive'])->name('coupon.active');
    });

    /* -------------- Admin Gift Card Manage Route -------------- */

    Route::group(['prefix' => 'gift-card', 'middleware' => ['admin', 'role']], function () {
        Route::post('/store', [GiftCardController::class, 'giftCardStore'])->name('admin.gift.card.store');
        Route::get('/edit/{id}', [GiftCardController::class, 'giftCardEdit'])->name('admin.gift.card.edit');
        Route::post('/update/{id}', [GiftCardController::class, 'giftCardUpdate'])->name('admin.gift.card.update');
        Route::get('/delete/{id}', [GiftCardController::class, 'giftCardDelete'])->name('admin.gift.card.delete');
        Route::get('view', [GiftCardController::class, 'giftCardView'])->name('admin.gift.card.view');
    });

    /* -------------- Admin Referral code Manage Route -------------- */

    Route::group(['prefix' => 'referral-code', 'middleware' => ['admin', 'role']], function () {
        Route::get('view', [ReferralCodeController::class, 'index'])->name('admin.referral.code.view');
        Route::get('create', [ReferralCodeController::class, 'create'])->name('admin.referral.code.create');
        Route::post('store', [ReferralCodeController::class, 'store'])->name('admin.referral.code.store');
        Route::get('edit/{id}', [ReferralCodeController::class, 'edit'])->name('admin.referral.code.edit');
        Route::post('update', [ReferralCodeController::class, 'update'])->name('admin.referral.code.update');
        Route::get('/referral-checkout', [ReferralCodeController::class, 'referralCheckout'])->name('referral.checkout');
        Route::put('referral/update', [ReferralCodeController::class, 'updateReferralTransfer'])->name('admin.referral.update');
        Route::get('/referral/delete/{id}', [ReferralCodeController::class, 'delete'])->name('admin.referral.delete');
    });

    /* ---------------------  Checkout Routes ------------------- */


    Route::get('/checkout', [CartController::class, 'CheckoutCreate'])->name('checkout');
    Route::post('/apply-cart-coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
    Route::post('/apply-gift-card', [CartController::class, 'applyGiftCard'])->name('gift.card.apply');
    Route::post('/checkout/store', [CheckoutController::class, 'CheckoutStore'])->name('checkout.store');
    Route::post('/change-order-type', [CartController::class, 'minimumValueRequirement'])->name('cart.min.val.req');
    Route::post('/cart-change-customer-address', [CartController::class, 'cartChangeCustomerAddress'])->name('cart.change.customer.address');
    Route::post('/order-type-delivery-select', [CartController::class, 'orderTypeDeliverySelect'])->name('order.type.delivery.select');



    /* ---------------------  Page Controller Routes ------------------- */


    Route::get('/page', [PageController::class, 'PageIndex'])->name('pageview');
    Route::post('/uploadFile', [PageController::class, 'uploadFile'])->name('uploadFile');
    Route::get('category-subcategory', [ProductController::class, 'getCategory']);
    Route::post('get-subcategory', [ProductController::class, 'getSubCategory']);


    /* ---------------------  Language Routes ------------------- */


    Route::get('/language/dutch', [LanguageController::class, 'Dutch'])->name('dutch.language');
    Route::get('/language/english', [LanguageController::class, 'English'])->name('english.language');
    Route::get('/popular/restaurants/{id}', [IndexController::class, 'PopularRestaurant']);
    Route::get('/popular/restaurants/{id}', [IndexController::class, 'PopularRestaurant']);


    /* ----------------- Google API Routes ---------------- */


    Route::get('auto-complete-address', [AutoAddressController::class, 'googleAutoAddress']);
    Route::get('/geo', [geoController::class, 'geoLocation']);

    Route::get('display-user', [geoController::class, 'GeoLocation']);

    /* ----------------- Index Controller Routes ---------------- */

    Route::get('/restaurantpage', [IndexController::class, 'RestaurantIndex'])->name('restaurant.page');
    Route::get('/all-restaurants', [IndexController::class, 'GridRestaurantPage'])->name('grid.restaurant.page');
    Route::get('/product/restaurantpage/{restaurant_id}', [IndexController::class, 'ResPageDetails'])->name('restaurant.details');


    /* ----------------- Delivery Postcodes Routes ---------------- */


    Route::group(['prefix' => 'deliverypostcode', 'middleware' => ['admin', 'role']], function () {
        Route::get('view', [DeliveryPostcodeController::class, 'DeliveryPostcode'])->name('view.deliverypostcode');
        Route::post('store-deliverypostcode', [DeliveryPostcodeController::class, 'StorePostcode'])->name('store.deliverypostcode');
        Route::get('edit-deliverypostcode/{id}', [DeliveryPostcodeController::class, 'EditDeliveryPostcode'])->name('edit.deliverypostcode');
        Route::post('update-deliverypostcode', [DeliveryPostcodeController::class, 'UpdateDeliveryPostcode'])->name('update.deliverypostcode');
        Route::get('delete-deliverypostcode/{id}', [DeliveryPostcodeController::class, 'DeleteDeliveryPostcode'])->name('delete.deliverypostcode');

        Route::get('/import-deliverypostcode', [DeliveryPostcodeController::class, 'importDeliveryPostcode'])->name('importdeliverypostcode');
        Route::post('/importdeliverypostcode', [DeliveryPostcodeController::class, 'Import'])->name('deliverypostcode.import');

        Route::get('/exportcategory-excel', [DeliveryPostcodeController::class, 'exportDeliveryPostcodeIntoExcel'])->name('exportdeliverypostcode.excel');
        Route::get('/exportIntoCSV', [DeliveryPostcodeController::class, 'exportIntoCSV'])->name('exportdeliverypostcode.csv');
    });

    /* ----------------- Product Import/Export Routes ---------------- */

    Route::get('/import-form', [ProductController::class, 'ImportForm'])->name('importproduct')->middleware('role');


    Route::post('/import-product', [ProductController::class, 'ImportProduct'])->name('product.import')->middleware('role');


    Route::get('/export-excel', [ProductController::class, 'exportProductIntoExcel'])->name('exportproducts.excel')->middleware('role');

    Route::get('/exporProducttIntoCSV', [ProductController::class, 'exportProductIntoCSV'])->name('exportproducts.csv')->middleware('role');




    /* ----------------- Category Import/Export Routes ---------------- */

    Route::get('/import-category', [CategoryController::class, 'importCategory'])->name('importcategory');
    Route::post('/importcategory', [CategoryController::class, 'Import'])->name('category.import');

    Route::get('/exportcategory-excel', [CategoryController::class, 'exportCatIntoExcel'])->name('exportcategories.excel');
    Route::get('/exportIntoCSV', [CategoryController::class, 'exportIntoCSV'])->name('exportcategories.csv');



    /* ----------------- MultiImages Import/Export Routes ---------------- */

    Route::post('/import-multiimg', [ProductController::class, 'MultiImgImport'])->name('multiimg.import');
    // Route::post('/importcategory', [CategoryController::class, 'Import'])->name('category.import');

    Route::get('/exportmultiimg-excel', [ProductController::class, 'exportMultiImg'])->name('exportmultiimg.excel');
    // Route::get('/exportIntoCSV', [CategoryController::class, 'exportIntoCSV']);










    /* ----------------- Product View Modal With AJAX Routes ---------------- */

    Route::get('/product/view/modal/{id}', [IndexController::class, 'ProductViewAjax']);


    /* ----------------- Add To Cart With AJAX Routes ---------------- */

    Route::post('/cart/data/store/{id}', [CartController::class, 'addToCart']);


    /* ----------------- Get Data From Mini Cart Routes ---------------- */

    Route::get('/product/mini/cart', [CartController::class, 'AddMiniCart']);


    /* ----------------- Remove From Mini Cart Routes ---------------- */

    Route::get('/minicart/product-remove/{productId}', [CartController::class, 'RemoveMiniCart']);


    /* ----------------- Add To Wishlist Routes ---------------- */


    Route::post('/add-to-wishlist/{product_id}', [CartController::class, 'addToWishList']);


    /* ----------------- Protected with Wishlist by Authentication ---------------- */


    Route::group(['prefix' => 'user', 'middleware' => ['user', 'auth'], 'namespace' => 'User'], function () {
        Route::get('/wishlist', [WishlistController::class, 'ViewWishList'])->name('wishlist');
        Route::get('/get-wishlist-product', [WishlistController::class, 'GetWishListProduct']);
        Route::get('/wishlist-remove/{id}', [WishlistController::class, 'RemoveWishListProduct']);
        Route::get('/referral-manager', [UserReferralController::class, 'index'])->name('referral.manager');
        Route::get('/referral-manager-history', [UserReferralController::class, 'history'])->name('referral.manager.history');
        Route::post('/save-transfer', [UserReferralController::class, 'store'])->name('save.transfer');
    });


    /* ----------------- purchase gift card ---------------- */


    Route::controller(PurchaseGiftCardController::class)->group(function () {
        Route::get('/purchase-gift', 'preparePayment')->name('purchase.gift');
        Route::get('/gift-card-purchase-confirmation/{id}', 'giftCardPurchaseConfirmation')->name('giftcard.purchase.confirmation');


        Route::get('/view-gift', 'viewGift')->name('view.giftcard');
    });


    /* --------------- My Cart Page - All Routes as Guest ---------------- */


    Route::get('/mycart', [CartPageController::class, 'MyCart'])->name('mycart');
    Route::get('/user/get-cart-product', [CartPageController::class, 'getCartProduct']);
    Route::get('/user/cart-remove/{id}', [CartPageController::class, 'removeCartProduct']);

    Route::get('/cart-increment/{productId}', [CartPageController::class, 'cartIncrement']);
    Route::get('/cart-decrement/{productId}', [CartPageController::class, 'cartDecrement']);
    Route::post('/cart/get-delivery-timings', [CartController::class, 'getOrderTimings'])->name('cart.get.timings');

    /* --------------- Mollie Routes ---------------- */


    Route::post('mollie-payment', [NewMollieController::class, 'preparePayment'])->name('mollie.payment');
    Route::post('mollie-webhook', [NewMollieController::class, 'mollieWebhook'])->name('mollie.webhook');
    Route::get('payment-success', [NewMollieController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('mobile-payment-success', [NewMollieController::class, 'mobilePaymentSuccess'])->name('mobile.payment.success');



    // Stripe payment

    Route::post('stripe-payment-intent', [StripePaymentController::class, 'getPaymentIntent'])->name('stripe.payment.intent');
    Route::post('stripe-payment', [StripePaymentController::class, 'checkout'])->name('stripe.payment');
    Route::post('stripe-success', [StripePaymentController::class, 'afterpayment'])->name('stripe.checkout.credit-card');

    /* ------------------------- COD Routes ------------------- */

    Route::post('cod-payment', [CodController::class, 'prepareCodOrder'])->name('cod.payment.process');

    /* ------------------------- COD Routes ------------------- */

    Route::post('takeaway-order', [CartController::class, 'processTakeAwayOrder'])->name('takeaway.order.process');

    /* --------------- Routes To Add Customer Address ---------------- */

    Route::group(['prefix' => 'customer', 'middleware' => 'auth'], function () {
        Route::post('add-new-address', [CustomerAddressController::class, 'addCustomerAddress'])->name('customer.address.add');
        Route::post('change-delivery-address', [CustomerAddressController::class, 'changeDeliveryAddress'])->name('customer.delivery.address.change');
    });




    Route::get('send-mail', function () {
        $details = [
            'title' => 'Mail from Restaurant Hub',
            'body' => 'This is for test email using smtp'
        ];

        Mail::to('tnepali@yahoo.com')->send(new \App\Mail\MyTestMail($details));
        dd("Email is Sent.");
    });


    // Route::get('auth/google',[GoogleSocialiteController::class,'redirectToGoogle']);
    // Route::get('callback/google',[GoogleSocialiteController::class,'handleCallback']);



    /* -------------- Form Routes -------------- */

    /* --------------------  Header and Footer Change ------------------ */
    // Route::group(['prefix' => 'headerfooterchange', 'middleware' => ['admin', 'role']], function () {

    Route::group(['prefix' => 'headerfooterchange'], function () {
        Route::get('/companydetailspage', [FooterDetailsController::class, 'CompanyDetails'])->name('companydetails.page');
        Route::get('/termsandconditions', [FooterDetailsController::class, 'TermsConditions'])->name('termsconditions.page');
        Route::get('/addheaderfooter', [FooterDetailsController::class, 'AddHeaderFooter'])->name('addheaderfooter.page');
        Route::post('/addheaderfooter', [FooterDetailsController::class, 'AddHeaderFooterStore'])->name('headerfooter.store');
        Route::get('/viewheaderfooter', [FooterDetailsController::class, 'ViewHeaderFooter'])->name('headerfooter.view');
        Route::get('/edit-headerfooter/{id}', [FooterDetailsController::class, 'HeaderfooterEdit'])->name('headerfooter.edit');
        Route::post('/update-headerfooter', [FooterDetailsController::class, 'headerFooterUpdate'])->name('headerfooter.update');
        Route::get('/privacypolicy', [FooterDetailsController::class, 'PrivacyPolicy'])->name('privacypolicy.page');
        Route::get('/takeawaydeliveryinfo', [FooterDetailsController::class, 'TakeAwayDeliveryInfo'])->name('takeawaydeliveryinfo.page');
    });

    Route::get('print-order', [GcOrderController::class, 'getOrder'])->name('pos.print.order');
    Route::get('pos-callback', [GcOrderController::class, 'callback']);

    /* --------------- Routes for Guest User -------------- */
    Route::group(['prefix' => 'guest'], function () {
        Route::post('create-guest-account', [GuestUserController::class, 'createAccount'])->name('guest.create.account');
    });

    /* -------------- Route Grou For Social Login ------------ */

    Route::get('google-login', [LoginController::class, 'googleLogin'])->name('login.google');
    Route::get('google-login-callback', [LoginController::class, 'googleCallback'])->name('login.google.callback');
    Route::get('facebook-login', [LoginController::class, 'facebookLogin'])->name('login.facebook');
    Route::get('facebook-login-callback', [LoginController::class, 'facebookCallback'])->name('login.facebook.callback');


    Route::post('save-location-pincode', [IndexController::class, 'saveLocationPincode'])->name('save.location.pincode');
    Route::post('leave-review', [ReviewController::class, 'submitReview'])->name('leave.restaurant.review');
    Route::post('leave-review-reply', [ReviewController::class, 'submitReviewReply'])->name('leave.restaurant.review.reply');
    Route::post('review-reaction', [ReviewController::class, 'reviewReaction'])->name('restaurant.review.reaction');



    Route::post('update-mollie-connection', [MollieController::class, 'updateMollieConnection'])->name('updat.mollie.connection')->middleware('role');;
    Route::post('update-stripe-connection', [StripePaymentController::class, 'updateStripeConnection'])->name('update.stripe.connection');


    /* -------------- Webcontact Route -------------- */

    Route::group(['prefix' => 'webcontact'], function () {
        Route::get('/viewwebcontact', [WebContactController::class, 'viewWebContact'])->name('view.webcontactmessage');
        Route::post('/storwebcontact', [WebContactController::class, 'webContactStore'])->name('webcontact.details');
    });

    /* -------------- qrcode generator -------------- */
    Route::get('/qrcode', [QrCodeController::class, 'indexQR']);



    Route::get('/products/image-export', [ProductController::class, 'exportImageProducts'])->name('products.imageexport');
    Route::post('/products/image-import', [ProductController::class, 'importImageProducts'])->name('products.imageimport');


    Route::get('/category/image-export', [CategoryController::class, 'exportEditImageCategory'])->name('category.imageexport');
    Route::post('/category/image-import', [CategoryController::class, 'importEditImageCategory'])->name('category.imageimport');


}); // Laravel Localization ends //