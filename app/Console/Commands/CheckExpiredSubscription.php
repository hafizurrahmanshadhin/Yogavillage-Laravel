<?php

namespace App\Console\Commands;

use App\Models\Membership;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckExpiredSubscription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired subscriptions and update user subscription status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currentDate = Carbon::now();

        $memberships = Membership::where('status', 'open')
            ->whereDate('timeline', '<=', $currentDate) // Check if the timeline is in the past
            ->get();

        foreach ($memberships as $membership) {
            $user = User::find($membership->user_id);
            $user->is_premium = 0;
            $user->is_one_uploaded = 0;
            $user->save();

            $membership->status = 'close';
            $membership->save();
            $this->info("Membership ID {$membership->id} & User ID {$user->id} Status Updated.");
        }

        $this->info('Expired memberships have been closed.');

    }
}
