<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Rider;
use App\Models\RiderWalletTransaction;
use Carbon\Carbon;
use FFI\Exception;
use Yajra\DataTables\Facades\DataTables;

class RidersWalletController extends Controller
{


    /**
     * View all approved riders with wallet
     * @method GET admin/riders/wallet
     * @return Renderable
     */

    public function index()
    {
        try {
            $riders = Rider::with('riderWallet','riderWalletTransactions')->where('status', 'approved')->get();
            foreach ($riders as $rider) {
                $this->loadRiderWalletDetails($rider);
            }

            return view('backend.rider.wallet.riders-wallet-list', compact('riders'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * View particular wallet of a rider
     * @method GET admin/rider/wallet/{$rider}
     * @return Renderable
     */

    public function show(Rider $rider)
    {
        try {
            $rider->load('riderWalletTransactions');
            $this->loadRiderWalletDetails($rider);

            return view('backend.rider.wallet.show-rider-wallet', compact('rider'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * View particular wallet of a rider
     * @method GET admin/rider/wallet/transactions{$rider}
     * @return Renderable
     */

    public function getTransactions(Rider $rider)
    {
        try {
            $transactions = $rider->riderWalletTransactions();

            return DataTables::of($transactions)
                ->addColumn('screenshot', function ($transaction) {
                    if ($transaction->screenshot) {
                        $url = asset('/' . $transaction->screenshot);
                        return '<a href="' . $url . '" target="_blank"><img src="' . $url . '" alt="Screenshot" width="100" /></a>';
                    }
                    return '';
                })
                ->addColumn('type', function ($transaction) {
                    $type = $transaction->type === 'credit' ? 'badge-success' : 'badge-info';
                    return '<span class="badge p-1 rounded-pill text-white ' . $type . '">' . ucfirst($transaction->type) . '</span>';
                })
                ->addColumn('mode', function ($transaction) {
                    $mode = $transaction->mode === 'online' ? 'badge-success' : 'badge-info';
                    return '<span class="badge p-1 rounded-pill text-white ' . $mode . '">' . ucfirst($transaction->mode) . '</span>';
                })
                ->addColumn('status', function ($transaction) {
                    return $this->getStatusBadge($transaction->status);
                })
                ->addColumn('created_at', function ($transaction) {
                    return Carbon::parse($transaction->created_at)->format('Y-m-d h:i A');
                })
                ->addColumn('action', function ($transaction) {
                    if ($transaction->status === 'pending') {
                        $approveUrl = route('admin.rider.wallet.transaction.status.change', ['id' => $transaction->id, 'status' => 'approved']);
                        $rejectUrl = route('admin.rider.wallet.transaction.status.change', ['id' => $transaction->id, 'status' => 'rejected']);
                        return '<a href="' . $approveUrl . '" class="btn btn-sm btn-primary status-change" data-status="approved">Approve</a> &nbsp;' .
                            '<a href="' . $rejectUrl . '" class="btn btn-sm btn-danger status-change" data-status="rejected">Reject</a>';
                    }
                    return '';
                })
                ->rawColumns(['screenshot', 'type', 'mode', 'status', 'action'])
                ->make(true);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    /**
     * change transaction status wallet of a rider approved/rejected
     * @method GET admin/rider/wallet/transactions/status/change/{id}/{status}
     * @return Renderable
     */
    public function changeTransactionStatus($id, $status)
    {
        try {
            $transaction = RiderWalletTransaction::find($id);
            $transaction->status = $status;

            if ($transaction->status == 'approved') {
                $transaction->riderWallet->increment('balance', $transaction->amount);
            }

            $updatedBalance = $transaction->riderWallet->balance;
            $transaction->current_amount = $updatedBalance;
            $transaction->save();
            return redirect()->back();
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Load the balance and hasPending status for a rider
     * 
     * @param Rider $rider
     * @return void
     */
    private function loadRiderWalletDetails($rider)
    {
       
        $rider->balance = $rider->riderWallet->balance;

        $hasPending = $rider->riderWalletTransactions
            ->where('status', 'pending')
            ->isNotEmpty();
        $rider->hasPending = $hasPending;
    }


    /** Get status edited badge */
    private function getStatusBadge($status)
    {
        switch ($status) {
            case 'pending':
            case 'processing':
                $badgeClass = 'badge-warning';
                break;
            case 'rejected':
                $badgeClass = 'badge-danger';
                break;
            case 'received':
            case 'approved':
                $badgeClass = 'badge-success';
                break;
            default:
                $badgeClass = 'badge-secondary';
        }
        return "<span class='badge $badgeClass p-1'>" . ucfirst($status) . "</span>";
    }
}
