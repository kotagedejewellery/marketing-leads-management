<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseTimezoneTest extends TestCase
{
    /**
     * Laravel binds timestamps as wall-clock text without an offset. A Postgres session in any
     * other zone stores history times shifted (UTC sessions put WIB activity 7 hours late).
     */
    public function test_postgres_session_uses_the_application_timezone(): void
    {
        $this->assertSame(config('app.timezone'), config('database.connections.pgsql.timezone'));
    }
}
