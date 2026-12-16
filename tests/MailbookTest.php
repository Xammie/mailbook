<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests;

use Xammie\Mailbook\Data\MailCollection;
use Xammie\Mailbook\Facades\Mailbook;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\Internal\RegistrarContext;
use Xammie\Mailbook\Mailbook as MailbookClass;
use Xammie\Mailbook\MailRegistrar;
use Xammie\Mailbook\Tests\Fixtures\Mails\OtherMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TestMail;

final class MailbookTest extends TestCase
{
    public function test_registers_mails_in_the_registry(): void
    {
        Mailbook::add(TestMail::class);
        Mailbook::add(OtherMail::class);

        $mailables = app(MailRegistry::class)->mailables();

        self::assertCount(2, $mailables);
        self::assertSame('Test Mail', $mailables->get(0)?->getLabel());
        self::assertSame('Other Mail', $mailables->get(1)?->getLabel());
    }

    public function test_add_uses_the_active_registrar_from_the_context(): void
    {
        $collection = new MailCollection;

        $registrar = MailRegistrar::make($collection, app(RegistrarContext::class));
        $registrar->label('Custom label');

        app(RegistrarContext::class)->set($registrar);
        $item = Mailbook::add(TestMail::class);

        self::assertSame('Custom label', $item->getLabel());
        self::assertCount(1, $collection->all());
        self::assertCount(0, app(MailRegistry::class)->mailables());

        app(RegistrarContext::class)->clear();
        $other = Mailbook::add(OtherMail::class);

        self::assertSame('Other Mail', $other->getLabel());
        self::assertCount(1, $collection->all());
        self::assertCount(1, app(MailRegistry::class)->mailables());
    }

    public function test_mailbook_is_a_container_singleton(): void
    {
        // the facade must not hand out another instance than the container
        self::assertSame(app(MailbookClass::class), app(MailbookClass::class));
        self::assertInstanceOf(MailbookClass::class, Mailbook::getFacadeRoot());
    }
}
