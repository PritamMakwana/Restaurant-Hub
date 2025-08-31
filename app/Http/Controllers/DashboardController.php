<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;

class DashboardController extends Controller
{

    /**
     * This function is used to display the Dashboard for simple auth
     * @method GET /dashboard/
     * @return Renderable
     */

    public function index()
    {
        return view('dashboard');
    }

    /**
     * This function is used to display the Dashboard
     * @method GET /dashboard/
     * @return Renderable
     */
    public function dashboardIndex()
    {
        $id = Auth::user()->id;
        $users = User::find($id);
        return view('dashboard', compact('users'));
    }
}
