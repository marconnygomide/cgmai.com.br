<?php

declare(strict_types=1);

use CgmAi\Config;
use CgmAi\ContactForm;
use CgmAi\Csrf;
use CgmAi\Mailer;
use CgmAi\RateLimiter;

require dirname(__DIR__) . '/bootstrap.php';

$querJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

/**
 * Responde em JSON (envio por JS) ou redireciona de volta à página (envio sem JS).
 *
 * @param array<string, string> $errors
 * @param array<string, string> $data
 */
$responder = static function (bool $ok, string $mensagem, array $errors = [], array $data = [], int $status = 200) use ($querJson): never {
    if ($querJson) {
        http_response_code($ok ? 200 : $status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $mensagem, 'errors' => (object) $errors], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($ok) {
        header('Location: /?enviado=1#contato', true, 303);
        exit;
    }
    $_SESSION['form'] = ['message' => $mensagem, 'errors' => $errors, 'data' => $data];
    header('Location: /#contato', true, 303);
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
    $responder(false, 'Sua sessão expirou. Confira os dados e envie novamente.', [], ContactForm::validate($post)['data'], 419);
}

$resultado = ContactForm::validate($post);
if (isset($resultado['errors']['spam'])) {
    // Robôs recebem "sucesso" e nada é enviado.
    $responder(true, 'Mensagem enviada! Retornaremos em breve.');
}
if ($resultado['errors'] !== []) {
    $responder(false, 'Confira os campos destacados.', $resultado['errors'], $resultado['data'], 422);
}

// Só envios válidos contam para o limite (quem corrige erros não é bloqueado).
$base = dirname(__DIR__);
$limiter = new RateLimiter(
    $base . '/storage/ratelimit',
    (int) Config::get('RATE_LIMIT_MAX', '5'),
    (int) Config::get('RATE_LIMIT_WINDOW', '3600'),
);
if (!$limiter->allow((string) ($_SERVER['REMOTE_ADDR'] ?? 'desconhecido'))) {
    $responder(false, 'Muitas mensagens em pouco tempo. Tente de novo mais tarde ou fale pelo WhatsApp.', [], [], 429);
}

$mailer = new Mailer($base . '/storage/logs/mail.log');
if (!$mailer->send($resultado['data'])) {
    $responder(false, 'Não conseguimos enviar agora. Tente novamente ou fale conosco pelo WhatsApp.', [], $resultado['data'], 502);
}

$responder(true, 'Mensagem enviada! Retornaremos em breve.');
