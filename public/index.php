<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$servicos = require dirname(__DIR__) . '/partials/dados/servicos.php';
$partials = dirname(__DIR__) . '/partials';

require $partials . '/head.php';
require $partials . '/header.php';
echo '<main>';
require $partials . '/hero.php';
foreach ($servicos as $indice => $servico) {
    require $partials . '/servico.php';
}
require $partials . '/processo.php';
require $partials . '/contato.php';
echo '</main>';
require $partials . '/footer.php';
