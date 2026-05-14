<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MatchFixture;
use Carbon\Carbon;

class UpdateLiveMatches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-live-matches';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $now = Carbon::now();

        MatchFixture::where('status', 'upcoming')
            ->where('match_date', '<=', $now)
            ->update([
                'status' => 'live'
            ]);

        $this->info('Live matches updated successfully');
    }
}
