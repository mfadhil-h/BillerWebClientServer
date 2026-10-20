<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector as BasePostgresConnector;

/**
 * Applies 'statement_timeout' (milliseconds) from the pgsql connection config on every
 * web connection, so a query left behind by a timed-out HTTP request does not keep
 * running on the database for hours. Laravel 8 ignores this config key by itself.
 *
 * The database user is shared with the switching services, so the timeout must be set
 * per connection here instead of with ALTER ROLE.
 */
class PostgresConnector extends BasePostgresConnector
{
    public function connect(array $config)
    {
        $connection = parent::connect($config);

        $timeout = (int)($config['statement_timeout'] ?? 0);
        if ($timeout > 0 && !app()->runningInConsole()) {
            $connection->exec('SET statement_timeout = ' . $timeout);
        }

        return $connection;
    }
}
