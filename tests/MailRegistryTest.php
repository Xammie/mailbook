<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests;

use Xammie\Mailbook\Exceptions\MailbookException;
use Xammie\Mailbook\LocaleState;
use Xammie\Mailbook\MailbookConfig;
use Xammie\Mailbook\MailRegistrar;
use Xammie\Mailbook\MailRegistry;
use Xammie\Mailbook\RegistrarContext;
use Xammie\Mailbook\Tests\Fixtures\Mails\OtherMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TestMail;

class MailRegistryTest extends TestCase
{
    public function test_holds_and_returns_registered_mailables(): void
    {
        $registry = $this->makeRegistry();

        $this->makeRegistrar($registry)->add(TestMail::class);
        $this->makeRegistrar($registry)->add(OtherMail::class);

        $mailables = $registry->mailables();

        self::assertCount(2, $mailables);
        self::assertSame('Test Mail', $mailables->get(0)?->getLabel());
        self::assertSame('Other Mail', $mailables->get(1)?->getLabel());
    }

    public function test_retrieve_throws_when_registry_is_empty(): void
    {
        $registry = $this->makeRegistry();

        $this->expectException(MailbookException::class);

        $registry->retrieve(null, null, null);
    }

    public function test_retrieve_matches_class_case_insensitive(): void
    {
        $registry = $this->makeRegistry();

        $this->makeRegistrar($registry)->add(TestMail::class);

        $item = $registry->retrieve(mb_strtolower(TestMail::class), null, 'en');

        self::assertSame(TestMail::class, $item?->class());
        self::assertNull($registry->retrieve('Nope', null, null));
    }

    private function makeRegistry(): MailRegistry
    {
        return new MailRegistry(new LocaleState(new MailbookConfig));
    }

    private function makeRegistrar(MailRegistry $registry): MailRegistrar
    {
        return MailRegistrar::make($registry->collection(), new RegistrarContext);
    }
}
