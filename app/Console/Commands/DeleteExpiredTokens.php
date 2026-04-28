<?php

namespace App\Console\Commands;

use App\Models\PersonalAccessToken;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;

class DeleteExpiredTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-expired-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete expired tokens from personal_access_tokens table';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $deleteCount = PersonalAccessToken::where('refresh_expires_at', '<', Carbon::now())->delete();
        $this->info("Deleted {$deleteCount} expired tokens.");
        return Command::SUCCESS;
    }
}
