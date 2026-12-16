<?php

namespace PHPNomad\Di\Tests\Unit;

use PHPNomad\Di\Interfaces\CanReset;
use PHPNomad\Di\Interfaces\Resetter;
use PHPNomad\Di\Tests\TestCase;

class ResetContractsTest extends TestCase
{
    public function testCanResetIsImplementable(): void
    {
        $holder = new class implements CanReset {
            public ?string $value = 'request one';

            public function reset(): void
            {
                $this->value = null;
            }
        };

        $holder->reset();

        $this->assertNull($holder->value);
    }

    public function testResetterIsImplementable(): void
    {
        $resetter = new class implements Resetter {
            public int $calls = 0;

            public function reset(): void
            {
                $this->calls++;
            }
        };

        $resetter->reset();

        $this->assertSame(1, $resetter->calls);
    }
}
