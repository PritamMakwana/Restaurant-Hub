<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;

class CleanOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:clean';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete orders with empty status, non-empty transaction ID, and older than five Minutes';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $fiveMinutesAgo = Carbon::now()->subMinutes(5);

        Order::where('order_status', '!=','')->where('transaction_id', '!=', '')->where('created_at', '<', $fiveMinutesAgo)->delete();

    }
}
