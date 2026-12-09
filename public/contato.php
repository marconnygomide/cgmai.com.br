<?php

declare(strict_types=1);

use CgmAi\Config;
use CgmAi\ContactForm;
use CgmAi\Csrf;
use CgmAi\I18n;
use CgmAi\Mailer;
use CgmAi\RateLimiter;

require dirname(__DIR__) . '/bootstrap.php';

I18n::use(is_string($_POST['lang'] ?? null) ? $_POST['lang'] : 'pt');
$home = I18n::get('home');

$querJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

/**
 * Responde em JSON (envio por JS) ou redireciona de volta à página (envio sem JS).
 *
 * @param array<string, string> $errors
 * @param array<string, string> $data
 */
$responder = static function (bool $ok, string $mensagem, array $errors = [], array $data = [], int $status = 200) use ($querJson, $home): never {
    if ($querJson) {
        http_response_code($ok ? 200 : $status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $mensagem, 'errors' => (object) $errors], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($ok) {
        header('Location: ' . $home . '?enviado=1#contato', true, 303);
        exit;
    }
    $_SESSION['form'] = ['message' => $mensagem, 'errors' => $errors, 'data' => $data];
    header('Location: ' . $home . '#contato', true, 303);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

$post = $_POST;
if (!Csrf::validate(is_string($post['csrf'] ?? null) ? $post['csrf'] : null)) {
    // Devolve o que foi digitado para a pessoa não perder a mensagem.
    $responder(false, I18n::get('form.sessao'), [], ContactForm::validate($post)['data'], 419);
}

$resultado = ContactForm::validate($post);
if (isset($resultado['errors']['spam'])) {
    // Robôs recebem "sucesso" e nada é enviado.
    $responder(true, I18n::get('form.sucesso'));
}
if ($resultado['errors'] !== []) {
    $responder(false, I18n::get('form.confira'), $resultado['errors'], $resultado['data'], 422);
}

// Só envios válidos contam para o limite (quem corrige erros não é bloqueado).
$base = dirname(__DIR__);
$limiter = new RateLimiter(
    $base . '/storage/ratelimit',
    (int) Config::get('RATE_LIMIT_MAX', '5'),
    (int) Config::get('RATE_LIMIT_WINDOW', '3600'),
);
if (!$limiter->allow((string) ($_SERVER['REMOTE_ADDR'] ?? 'desconhecido'))) {
    $responder(false, I18n::get('form.limite'), [], [], 429);
}

$mailer = new Mailer($base . '/storage/logs/mail.log');
if (!$mailer->send($resultado['data'])) {
    $responder(false, I18n::get('form.falha'), [], $resultado['data'], 502);
}

$responder(true, I18n::get('form.sucesso'));
