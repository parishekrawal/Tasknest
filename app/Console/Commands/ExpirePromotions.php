<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;

class ExpirePromotions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'promotions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire vendor promotions that have ended';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredCount = Vendor::whereNotNull('promotion_end')
            ->where('promotion_end', '<', now())
            ->update([
                'is_featured' => false,
                'promotion_plan' => null,
                'promotion_priority' => 0,
                'promotion_start' => null,
                'promotion_end' => null,
            ]);

        $this->info("Expired {$expiredCount} promotions.");
    }
}
