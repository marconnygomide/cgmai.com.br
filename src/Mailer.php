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

            $mail->Subject = 'Contato pelo site — ' . self::rotulo(ContactForm::SERVICOS, $data['servico']);
            $mail->isHTML(false);
            $mail->Body = self::corpo($data);

            return $mail->send();
        } catch (\Throwable $e) {
            // Qualquer falha vira log; o visitante só vê a mensagem amigável.
            $this->log($e->getMessage() . ' | ' . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Texto do e-mail interno (sempre em português, com o idioma em que o visitante escreveu).
     *
     * @param array<string, string> $data
     */
    public static function corpo(array $data): string
    {
        return implode("\n", [
            'Nome: ' . $data['nome'],
            'Empresa: ' . ($data['empresa'] ?: '-'),
            'E-mail: ' . $data['email'],
            'Telefone: ' . ($data['telefone'] ?: '-'),
            'Interesse: ' . self::rotulo(ContactForm::SERVICOS, $data['servico']),
            'Ramo: ' . (($data['ramo'] ?? '') === '' ? '-' : self::rotulo(ContactForm::RAMOS, $data['ramo'])),
            'Idioma do site: ' . strtoupper(I18n::lang()),
            '',
            'Mensagem:',
            $data['mensagem'],
        ]);
    }

    /** @param array<string, string> $lista */
    private static function rotulo(array $lista, string $chave): string
    {
        return $lista[$chave] ?? $chave;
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
