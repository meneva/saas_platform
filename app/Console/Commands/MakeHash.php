<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeHash extends Command
{
    protected $signature = 'make:hash {password}';
    protected $description = 'Print a bcrypt hash for a given plain password';

    public function handle(): int
    {
        $this->line(Hash::make($this->argument('password')));
        return self::SUCCESS;
    }
}
