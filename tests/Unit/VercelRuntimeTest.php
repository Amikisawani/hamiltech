<?php

namespace Tests\Unit;

use App\Support\VercelRuntime;
use Tests\TestCase;

class VercelRuntimeTest extends TestCase
{
    public function test_it_is_inactive_outside_vercel(): void
    {
        $this->assertFalse(VercelRuntime::isVercel());

        $original = storage_path();
        VercelRuntime::configure($this->app);
        VercelRuntime::ensureDatabase();

        $this->assertSame($original, storage_path());
    }
}
