<?php

namespace App\Support;

use Illuminate\Database\Connectors\PostgresConnector;

class NeonPostgresConnector extends PostgresConnector
{
    protected function getDsn(array $config)
    {
        $dsn = parent::getDsn($config);

        $host = $config['host'] ?? null;

        if (
            is_string($host)
            && str_contains($host, 'neon.tech')
            && ! str_contains($dsn, 'options=')
        ) {
            $endpointId = preg_replace('/-pooler$/', '', explode('.', $host)[0]);

            if (str_starts_with($endpointId, 'ep-')) {
                $dsn .= ';options=endpoint='.$endpointId;
            }
        }

        return $dsn;
    }
}
