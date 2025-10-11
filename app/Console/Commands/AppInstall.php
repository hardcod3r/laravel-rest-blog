<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

final class AppInstall extends Command
{
    protected $signature = 'app:install
        {--database= : Χρήση συγκεκριμένου connection}
        {--class=DatabaseSeeder : Seeder class}
        {--force : Επιτρέπει εκτέλεση σε production}';

    protected $description = 'Fresh migrate και seed της βάσης δεδομένων.';

    public function handle(): int
    {
        $db = $this->option('database');
        $class = (string) $this->option('class');
        $force = (bool) $this->option('force');

        $this->info('1) migrate:fresh');
        $this->call('migrate:fresh', array_filter([
            '--force' => $force,
            '--database' => $db,
        ], fn ($v) => $v !== null && $v !== ''));

        $this->info('2) db:seed');
        $this->call('db:seed', array_filter([
            '--force' => $force,
            '--class' => $class,
            '--database' => $db,
        ], fn ($v) => $v !== null && $v !== ''));

        $this->info('OK');

        return self::SUCCESS;
    }
}
