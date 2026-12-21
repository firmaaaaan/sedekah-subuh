<?php

namespace Tests\Unit;

use App\Support\NeonPostgresConnector;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class NeonPostgresConnectorTest extends TestCase
{
    public function test_it_appends_the_endpoint_option_for_neon_pooler_hosts(): void
    {
        $dsn = $this->dsn([
            'host' => 'ep-rough-river-biqw8168-pooler.c-5.ap-southeast-1.aws.neon.tech',
        ]);

        $this->assertStringContainsString(';options=endpoint=ep-rough-river-biqw8168', $dsn);
    }

    public function test_it_appends_the_endpoint_option_for_direct_neon_hosts(): void
    {
        $dsn = $this->dsn([
            'host' => 'ep-rough-river-biqw8168.aws.neon.tech',
        ]);

        $this->assertStringContainsString(';options=endpoint=ep-rough-river-biqw8168', $dsn);
    }

    public function test_it_leaves_non_neon_hosts_untouched(): void
    {
        $dsn = $this->dsn([
            'host' => 'db.example.com',
            'sslmode' => 'prefer',
        ]);

        $this->assertStringNotContainsString('options=endpoint', $dsn);
        $this->assertStringContainsString('host=db.example.com', $dsn);
    }

    private function dsn(array $overrides): string
    {
        $config = array_merge([
            'host' => 'ep-rough-river-biqw8168-pooler.c-5.ap-southeast-1.aws.neon.tech',
            'port' => 5432,
            'database' => 'sedekah-subuh',
            'username' => 'neondb_owner',
            'password' => 'secret',
            'charset' => 'utf8',
            'sslmode' => 'require',
        ], $overrides);

        $method = new ReflectionMethod(NeonPostgresConnector::class, 'getDsn');

        return $method->invoke(new NeonPostgresConnector, $config);
    }
}
