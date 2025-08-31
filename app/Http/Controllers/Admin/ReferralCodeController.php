<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Referrals;
use App\Models\UserReferral;
use App\Models\ReferralCommissionTransfer;
use Exception;
use Illuminate\Support\Facades\DB;

class ReferralCodeController extends Controller
{

    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        $referral = Referrals::first();

        return view('admin.referral.index', compact('referral'));
    }

    /**
     * create
     *
     * @return void
     */
    public function create()
    {
        return view('admin.referral.create');
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
    {
        $data = $request->except('_token');

        if (!isset($data['status'])) {
            $data['status'] = '0';
        }

        Referrals::create($data);

        return redirect()->route("admin.referral.code.view");
    }

    /**
     * create
     *
     * @return void
     */
    public function edit($id = "")
    {
        $referral = Referrals::find($id);
        return view('admin.referral.edit', compact('referral'));
    }
    public function update(Request $request)
    {
        try {
            $request->validate([
                'referral_code_prefix' => 'required',
                'commission_rate' => 'required|integer',
                'commission_type' => 'nullable|in:flat,percentage',
                'commission_value' => 'nullable|numeric',
            ]);
            $data = $request->only('referral_code_prefix', 'commission_rate', 'commission_type', 'commission_value');
            $referral = Referrals::first();
            if ($referral) {
                $referral->update($data);
            } else {
                Referrals::create($data);
            }
            return redirect()->back()->with('success', 'Referrals Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function referralCheckout()
    {
        $referralTransfers = ReferralCommissionTransfer::get();
        return view('admin.referral.checkout', compact('referralTransfers'));
    }

    /**
     * updateReferralTransfer
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateReferralTransfer(Request $request)
    {
        try {
            // $request->validate([
            // 'id' => 'required|exists:referral_commission_transfers,id',
            // 'transfer_status' => 'required',
            // ]);

            $transfer = ReferralCommissionTransfer::findOrFail($request->id);
            $transfer->update($request->only('transfer_status', /* Add other fields here */));

            return redirect()->back()->with('success', 'Referral Transfer updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * delete
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        try {
            $transfer = ReferralCommissionTransfer::findOrFail($id);
            $transfer->delete();

            return redirect()->back()->with('success', 'Referral Transfer deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}