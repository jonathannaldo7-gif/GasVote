<?php

namespace App\Providers;

use App\Database\Turso\TursoPdo;
use Illuminate\Database\Connection;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Connection::resolverFor('turso', function ($connection, string $database, string $prefix, array $config): SQLiteConnection {
            $url = (string) ($config['endpoint'] ?? '');
            $token = (string) ($config['token'] ?? '');

            return new SQLiteConnection(
                new TursoPdo($url, $token),
                $database !== '' ? $database : 'turso',
                $prefix,
                $config,
            );
        });

        if (! $this->app->environment('production')) {
            return;
        }

        $tursoUrl = (string) config('database.connections.turso.endpoint');
        $tursoToken = (string) config('database.connections.turso.token');

        if ($tursoUrl !== '' && $tursoToken !== '') {
            config([
                'database.default' => 'turso',
                'session.driver' => 'cookie',
                'cache.default' => 'array',
                'queue.default' => 'sync',
            ]);

            return;
        }

        $defaultConnection = (string) config('database.default');
        $mysqlHost = (string) config('database.connections.mysql.host');
        $mysqlUrl = config('database.connections.mysql.url');

        if (
            $defaultConnection === 'mysql'
            && empty($mysqlUrl)
            && in_array($mysqlHost, ['127.0.0.1', 'localhost', ''], true)
        ) {
            $runtimeSqlite = '/tmp/gasvote.sqlite';
            $seedSqlite = storage_path('database.sqlite');

            if (! file_exists($runtimeSqlite) && file_exists($seedSqlite)) {
                @copy($seedSqlite, $runtimeSqlite);
            }

            $sqlitePath = file_exists($runtimeSqlite) ? $runtimeSqlite : $seedSqlite;

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $sqlitePath,
                'session.driver' => 'cookie',
                'cache.default' => 'array',
                'queue.default' => 'sync',
            ]);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
