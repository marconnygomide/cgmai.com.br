<?php

declare(strict_types=1);

namespace CgmAi;

/**
 * Validação e limpeza dos dados do formulário de contato.
 */
final class ContactForm
{
    /** Rótulos em português, usados no e-mail interno. */
    public const SERVICOS = [
        'agents' => 'Agentes de IA',
        'mcp' => 'MCP — IA conectada aos seus sistemas',
        'rag' => 'RAG — IA com o conhecimento da empresa',
        'atendimento' => 'Atendimento automático WhatsApp/Instagram',
        'outro' => 'Outro assunto',
    ];

    /**
     * @param array<string, mixed> $post
     * @return array{data: array<string, string>, errors: array<string, string>}
     */
    public static function validate(array $post): array
    {
        $texto = static function (string $campo, bool $linhaUnica = true) use ($post): ?string {
            $valor = $post[$campo] ?? '';
            if (!is_string($valor)) {
                return null;
            }
            if ($linhaUnica) {
                $valor = str_replace(["\r", "\n", "\0"], ' ', $valor);
            } else {
                $valor = str_replace("\0", '', $valor);
            }
            return trim($valor);
        };

        $data = [
            'nome' => $texto('nome'),
            'empresa' => $texto('empresa'),
            'email' => $texto('email'),
            'telefone' => $texto('telefone'),
            'servico' => $texto('servico'),
            'mensagem' => $texto('mensagem', false),
        ];
        $errors = [];

        $nome = $data['nome'];
        if ($nome === null || mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
            $errors['nome'] = I18n::get('form.erros.nome');
        }
        if ($data['empresa'] === null || mb_strlen($data['empresa']) > 100) {
            $errors['empresa'] = I18n::get('form.erros.empresa');
        }
        // O e-mail original com quebra de linha é recusado, não apenas limpo.
        $emailBruto = $post['email'] ?? '';
        if (!is_string($emailBruto) || preg_match('/[\r\n]/', $emailBruto)
            || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = I18n::get('form.erros.email');
        }
        if ($data['telefone'] === null || mb_strlen($data['telefone']) > 30) {
            $errors['telefone'] = I18n::get('form.erros.telefone');
        }
        if (!array_key_exists((string) $data['servico'], self::SERVICOS)) {
            $errors['servico'] = I18n::get('form.erros.servico');
        }
        $msg = $data['mensagem'];
        if ($msg === null || mb_strlen($msg) < 10 || mb_strlen($msg) > 5000) {
            $errors['mensagem'] = I18n::get('form.erros.mensagem');
        }
        if (empty($post['consentimento'])) {
            $errors['consentimento'] = I18n::get('form.erros.consentimento');
        }
        if (($post['website'] ?? '') !== '') {
            $errors['spam'] = I18n::get('form.erros.spam');
        }

        return ['data' => array_map(static fn (?string $v): string => $v ?? '', $data), 'errors' => $errors];
    }
}
