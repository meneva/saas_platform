<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\TenantLoginToken;
use Illuminate\Console\Command;

class PruneLoginTokens extends Command
{
    protected $signature = 'tenant:prune-login-tokens';

    protected $description = 'Delete expired or already-used tenant login tokens.';

    public function handle(): int
    {
        $deleted = TenantLoginToken::where('expires_at', '<', now())
            ->orWhereNotNull('used_at')
            ->delete();

        $this->info("Pruned {$deleted} login token(s).");

        return self::SUCCESS;
    }
}
