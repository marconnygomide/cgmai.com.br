<?php

declare(strict_types=1);

use CgmAi\RateLimiter;
use PHPUnit\Framework\TestCase;

final class RateLimiterTest extends TestCase
{
    private string $dir;
    private int $agora = 1_000_000;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/rl_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->dir . '/*') ?: []);
        rmdir($this->dir);
    }

    private function limiter(): RateLimiter
    {
        return new RateLimiter($this->dir, 5, 3600, fn (): int => $this->agora);
    }

    public function testPermiteCincoEBloqueiaSexto(): void
    {
        $rl = $this->limiter();
        for ($i = 0; $i < 5; $i++) {
            self::assertTrue($rl->allow('10.0.0.1'));
        }
        self::assertFalse($rl->allow('10.0.0.1'));
    }

    public function testLiberaAposJanela(): void
    {
        $rl = $this->limiter();
        for ($i = 0; $i < 6; $i++) {
            $rl->allow('10.0.0.1');
        }
        $this->agora += 3601;
        self::assertTrue($rl->allow('10.0.0.1'));
    }

    public function testIpsDiferentesSaoIndependentes(): void
    {
        $rl = $this->limiter();
        for ($i = 0; $i < 6; $i++) {
            $rl->allow('10.0.0.1');
        }
        self::assertTrue($rl->allow('10.0.0.2'));
    }
}
