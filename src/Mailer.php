<?php

declare(strict_types=1);

namespace CgmAi;

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Envio do contato por SMTP autenticado (dados no .env).
 */
final class Mailer
{
    public function __construct(private readonly string $logFile)
    {
    }

    /**
     * @param array<string, string> $data dados já validados por ContactForm
     */
    public function send(array $data): bool
    {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = (string) Config::get('SMTP_HOST', '');
            $mail->Port = (int) Config::get('SMTP_PORT', '587');
            $mail->SMTPAuth = true;
            $mail->Username = (string) Config::get('SMTP_USER', '');
            $mail->Password = (string) Config::get('SMTP_PASS', '');
            $mail->SMTPSecure = Config::get('SMTP_SECURE', 'tls') === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->Timeout = 15;

            $mail->setFrom(
                (string) Config::get('MAIL_FROM', 'contato@cgmai.com.br'),
                (string) Config::get('MAIL_FROM_NAME', 'Site CGM AI'),
            );
            $mail->addAddress((string) Config::get('MAIL_TO', 'contato@cgmai.com.br'));
            foreach (self::listaDeEmails(Config::get('MAIL_CC')) as $copia) {
                $mail->addCC($copia);
            }
            $mail->addReplyTo($data['email'], $data['nome']);

            $servico = ContactForm::SERVICOS[$data['servico']] ?? $data['servico'];
            $mail->Subject = 'Contato pelo site — ' . $servico;
            $mail->isHTML(false);
            $mail->Body = implode("\n", [
                'Nome: ' . $data['nome'],
                'Empresa: ' . ($data['empresa'] ?: '-'),
                'E-mail: ' . $data['email'],
                'Telefone: ' . ($data['telefone'] ?: '-'),
                'Serviço: ' . $servico,
                'Idioma do site: ' . strtoupper(I18n::lang()),
                '',
                'Mensagem:',
                $data['mensagem'],
            ]);

            return $mail->send();
        } catch (\Throwable $e) {
            // Qualquer falha vira log; o visitante só vê a mensagem amigável.
            $this->log($e->getMessage() . ' | ' . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Converte "a@b.com, c@d.org" em lista, descartando vazios e endereços inválidos.
     *
     * @return list<string>
     */
    public static function listaDeEmails(?string $lista): array
    {
        $emails = array_map('trim', explode(',', $lista ?? ''));
        return array_values(array_filter(
            $emails,
            static fn (string $e): bool => filter_var($e, FILTER_VALIDATE_EMAIL) !== false,
        ));
    }

    private function log(string $mensagem): void
    {
        $dir = dirname($this->logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0770, true);
        }
        @file_put_contents(
            $this->logFile,
            '[' . date('c') . '] ' . $mensagem . PHP_EOL,
            FILE_APPEND | LOCK_EX,
        );
    }
}
