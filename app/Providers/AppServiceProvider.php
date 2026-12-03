<?php

namespace App\Providers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use PDO;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningUnitTests() && ! $this->app->runningInConsole()) {
            $this->ensureDatabaseReady();
        }
    }

    /**
     * Automatically create and migrate the MySQL database on first HTTP request
     * if it does not exist yet on the machine running the project.
     */
    protected function ensureDatabaseReady(): void
    {
        try {
            if (config('database.default') !== 'mysql') {
                return;
            }

            if (! Schema::hasTable('books')) {
                Artisan::call('migrate', ['--seed' => true, '--force' => true]);
            }
        } catch (Throwable $e) {
            try {
                $host = config('database.connections.mysql.host', '127.0.0.1');
                $port = config('database.connections.mysql.port', '3306');
                $database = config('database.connections.mysql.database', 'library_management_db');
                $username = config('database.connections.mysql.username', 'root');
                $password = config('database.connections.mysql.password', '');

                $pdo = new PDO("mysql:host={$host};port={$port}", $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

                DB::purge('mysql');
                DB::reconnect('mysql');

                if (! Schema::hasTable('books')) {
                    Artisan::call('migrate', ['--seed' => true, '--force' => true]);
                }
            } catch (Throwable) {
                // Fail silently if MySQL service itself is not running.
            }
        }
    }
}
