<?php

declare(strict_types=1);

use CgmAi\Mailer;
use PHPUnit\Framework\TestCase;

final class MailerTest extends TestCase
{
    public function testListaDeCopiasIgnoraVaziosEInvalidos(): void
    {
        self::assertSame(
            ['a@b.com', 'c@d.org'],
            Mailer::listaDeEmails(' a@b.com, ,invalido, c@d.org '),
        );
        self::assertSame([], Mailer::listaDeEmails(null));
    }
}
