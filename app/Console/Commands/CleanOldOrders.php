<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class CleanOldOrders extends Command
{
    protected $signature = 'orders:clean {--days=30}';
    protected $description = 'Eliminar pedidos antiguos';

    public function handle()
    {
        $days = $this->option('days');
        $count = Order::where('created_at', '<', now()->subDays($days))
                     ->delete();

        $this->info("Se eliminaron {$count} pedidos antiguos.");
    }
}