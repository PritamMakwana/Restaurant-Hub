<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\RolePermission;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        //super admin all access
        $roleId = Auth::guard('admin')->user()->role_id;
        $userSlug = Role::whereIn('slug', ['super-admin', 'superadmin'])->first();

        if ($userSlug->id == $roleId) {
            return $next($request);
        }

        $roles = RolePermission::where('role_id', Auth::guard('admin')->user()->role_id)->get();
        $permissions = [];
        foreach ($roles as $items) {
            $permissions[] = $items['route_name'];
        }
        //check if role have permission to that specific route
        $deleteAdmitCardRoutes = ['roles.delete', 'role.permission.delete'];

        if (in_array($request->route()->getName(), $deleteAdmitCardRoutes)) {
            return $next($request);
        }
        if (!in_array($request->route()->getName(), $permissions)) {
            // abort(404);
            return response()->view('backend.errors-mess.permission_denied', [], 403);
        }

        return $next($request);
    }
}
