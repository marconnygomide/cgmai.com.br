<?php

declare(strict_types=1);

namespace CgmAi;

/**
 * Validação e limpeza dos dados do formulário de contato.
 */
final class ContactForm
{
    /** Ofertas do campo "O que você procura" (POST `servico`); rótulos em pt para o e-mail interno. */
    public const SERVICOS = [
        'start' => 'CGM Start',
        'piloto' => 'CGM Piloto',
        'assistida' => 'CGM Implantação Assistida',
        'platform' => 'CGM AI Platform',
        'site' => 'Site para a empresa',
        'outro' => 'Outro assunto',
    ];

    /** Ramos da empresa (campo opcional); rótulos em pt para o e-mail interno. */
    public const RAMOS = [
        'restaurantes' => 'Restaurantes',
        'clinicas' => 'Clínicas',
        'agencias' => 'Agências de marketing',
        'corretores' => 'Corretores de imóveis',
        'outro' => 'Outro ramo',
    ];

    /**
     * Pré-seleção vinda dos links do site (?interesse=…&ramo=…); só aceita chaves conhecidas.
     *
     * @param array<string, mixed> $query
     * @return array{servico: string, ramo: string}
     */
    public static function preselecao(array $query): array
    {
        $chave = static function (string $campo, array $lista) use ($query): string {
            $valor = $query[$campo] ?? '';
            return is_string($valor) && array_key_exists($valor, $lista) ? $valor : '';
        };

        return ['servico' => $chave('interesse', self::SERVICOS), 'ramo' => $chave('ramo', self::RAMOS)];
    }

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
            'ramo' => $texto('ramo'),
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
        if ($data['ramo'] === null || ($data['ramo'] !== '' && !array_key_exists($data['ramo'], self::RAMOS))) {
            $errors['ramo'] = I18n::get('form.erros.ramo');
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
