<?php
declare(strict_types=1);
// Monta a home no idioma já escolhido via CgmAi\I18n::use().
$partials = __DIR__;
require $partials . '/head.php';
require $partials . '/header.php';
echo '<main>';
require $partials . '/hero.php';
require $partials . '/areas.php';
foreach (t('servicos') as $indice => $servico) {
    require $partials . '/servico.php';
}
require $partials . '/processo.php';
require $partials . '/contato.php';
echo '</main>';
require $partials . '/footer.php';
