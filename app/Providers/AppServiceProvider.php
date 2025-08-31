<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\RolePermission;
use App\Utility\CartUtility;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {   
        $this->app->bind('cartutility',function(){
            return new CartUtility();
        });

        Blade::if('haveaccess', function ($route) {
            //super admin all access
            $roleId = Auth::guard('admin')->user()->role_id;
            $userSlug = Role::whereIn('slug', ['super-admin', 'superadmin'])->first();

            if ($userSlug->id == $roleId) {
                return true;
            }
            if (is_array($route)) {
                $flag = false;
                foreach ($route as $singleRoute) {
                    $roleId = Auth::guard('admin')->user()->role_id;
                    if (
                        RolePermission::where([
                            'role_id' => $roleId,
                            'route_name' => $singleRoute,
                        ])->first()
                    ) {
                        $flag = true;
                    }
                    if ($flag) {
                        break;
                    }
                }
                return $flag;
            } else {
                $roleId = Auth::guard('admin')->user()->role_id;
                if (
                    RolePermission::where([
                        'role_id' => $roleId,
                        'route_name' => $route,
                    ])->first()
                ) {
                    return true;
                }
            }
        });
        Paginator::useBootstrap();
    }
}
