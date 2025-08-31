<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Configuration;
use Exception;

class ConfigurationController extends Controller
{

    /**
     * This function is used to show the Configuration Settings Page
     * @method GET /admin/configurations
     * @return Renderable
     */

    public function index()
    {
        return view('admin.configurations');
    }

    /**
     * This function is used to Update the configurations in DB
     * @method POST /admin/configurations
     * @param Request
     * @return Renderable
     */

    public function update(Request $request)
    {
        try {
            $request->validate([
                'guest_checkout' => 'required|in:enable,disable',
                'operating_country' => 'required|in:BE',
                'nearby_restaurant_distance' => 'required|integer',
                'restaurant_payment' => 'required|in:single_payment,mollie_connect',
            ]);
            $data = $request->only('guest_checkout', 'operating_country', 'nearby_restaurant_distance', 'restaurant_payment');
            foreach ($data as $key => $value) {
                Configuration::updateOrCreate(['key' => $key], [
                    'key' => $key,
                    'value' => $value,
                ]);
            }
            return redirect()->back()->with('success', 'Configuration Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * This function is used to set configuration of receipt printer in DB
     * @method POST /admin/generate-receipt
     * @param Request
     * @return Renderable
     */

    public function setConfigReceipt(Request $request)
    {
        try {
            $request->validate([
                'connector_type' => 'required',
                'connector_descriptor' => 'required',
                'connector_port' => 'required',

            ]);
            $data = $request->only('connector_type', 'connector_descriptor', 'connector_port');
            $receiptPrinted = $request->has('receipt_printed') ? 'yes' : 'no';
            foreach ($data as $key => $value) {
                Configuration::updateOrCreate(['key' => $key], [
                    'key' => $key,
                    'value' => $value,
                ]);
                Configuration::updateOrCreate(['key' => 'receipt_printed'], [
                    'key' => 'receipt_printed',
                    'value' => $receiptPrinted,
                ]);
            }
            return redirect()->back()->with('success', 'Receipt Configuration Set Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
