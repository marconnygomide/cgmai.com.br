<?php

declare(strict_types=1);

namespace CgmAi;

use Closure;

/**
 * Limite de tentativas por IP numa janela deslizante, gravado em arquivo.
 */
final class RateLimiter
{
    private Closure $clock;

    public function __construct(
        private readonly string $dir,
        private readonly int $max,
        private readonly int $windowSeconds,
        ?Closure $clock = null,
    ) {
        $this->clock = $clock ?? static fn (): int => time();
    }

    /**
     * Registra a tentativa e informa se ela está dentro do limite.
     */
    public function allow(string $ip): bool
    {
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0770, true);
        }
        $arquivo = $this->dir . '/' . hash('sha256', $ip) . '.json';
        $fp = fopen($arquivo, 'c+');
        if ($fp === false) {
            // Sem armazenamento, não bloqueia o visitante.
            return true;
        }
        try {
            flock($fp, LOCK_EX);
            $agora = ($this->clock)();
            $dados = json_decode((string) stream_get_contents($fp), true);
            $tentativas = array_values(array_filter(
                is_array($dados) ? $dados : [],
                fn ($t): bool => is_int($t) && $t > $agora - $this->windowSeconds,
            ));
            $permitido = count($tentativas) < $this->max;
            $tentativas[] = $agora;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, (string) json_encode($tentativas));
            fflush($fp);
            return $permitido;
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}
