<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests;

use Symfony\Component\Mime\Email;
use Xammie\Mailbook\Data\MailableGroup;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Data\MailCollection;
use Xammie\Mailbook\Exceptions\MailbookException;
use Xammie\Mailbook\Facades\Mailbook;
use Xammie\Mailbook\Mailbook as MailbookClass;
use Xammie\Mailbook\MailRegistrar;
use Xammie\Mailbook\RegistrarContext;
use Xammie\Mailbook\Tests\Fixtures\Mails\OtherMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TestMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TranslatedMail;

final class MailbookTest extends TestCase
{
    public function test_can_get_mailables(): void
    {
        Mailbook::add(TestMail::class);
        Mailbook::add(OtherMail::class);
        $mailables = Mailbook::mailables();
        self::assertCount(2, $mailables);
        self::assertSame('Test Mail', $mailables->get(0)?->getLabel());
        self::assertSame('Other Mail', $mailables->get(1)?->getLabel());
    }

    public function test_can_get_grouped_mailables(): void
    {
        Mailbook::add(TestMail::class);
        Mailbook::category('Other')->group(function (): void {
            Mailbook::add(OtherMail::class);
            Mailbook::add(TranslatedMail::class);
        });
        $mailables = Mailbook::groupedMailables();
        self::assertCount(2, $mailables);
        self::assertInstanceOf(MailableItem::class, $mailables->get(0));
        self::assertInstanceOf(MailableGroup::class, $mailables->get(1));
        /** @var MailableGroup $group */
        $group = $mailables->get(1);
        self::assertSame('Other', $group->label);
        self::assertInstanceOf(MailableItem::class, $group->items->get(0));
        self::assertSame('Other Mail', $group->items->get(0)?->getLabel());
        self::assertSame('Translated Mail', $group->items->get(1)?->getLabel());
    }

    public function test_can_retrieve_mailable(): void
    {
        Mailbook::add(TestMail::class);

        $item = Mailbook::retrieve(TestMail::class, null, null);

        self::assertInstanceOf(MailableItem::class, $item);
        self::assertSame(TestMail::class, $item?->class());
    }

    public function test_retrieve_returns_null_for_unknown_class(): void
    {
        Mailbook::add(TestMail::class);

        self::assertNull(Mailbook::retrieve('Unknown', null, null));
    }

    public function test_retrieve_falls_back_to_first_mailable(): void
    {
        Mailbook::add(TestMail::class);

        $item = Mailbook::retrieve('Unknown', null, null, fallback: true);

        self::assertSame(TestMail::class, $item?->class());
    }

    public function test_retrieve_throws_when_no_mails_registered(): void
    {
        $this->expectException(MailbookException::class);

        Mailbook::retrieve(null, null, null);
    }

    public function test_retrieve_selects_variant_and_locale(): void
    {
        config()->set('mailbook.locales', [
            'en' => 'English',
            'nl' => 'Dutch',
        ]);

        Mailbook::add(TestMail::class)->variant('Other', fn (): TestMail => new TestMail);

        $item = Mailbook::retrieve(TestMail::class, 'other', 'nl');

        self::assertSame('other', $item?->currentVariant()?->slug);
        self::assertSame('nl', Mailbook::getLocale());
    }

    public function test_can_capture_message(): void
    {
        $email = new Email;

        self::assertNull(Mailbook::getMessage());

        Mailbook::setMessage($email);
        self::assertSame($email, Mailbook::getMessage());

        Mailbook::clearMessage();
        self::assertNull(Mailbook::getMessage());
    }

    public function test_can_set_and_clear_registrar(): void
    {
        $collection = new MailCollection;

        $registrar = MailRegistrar::make($collection, app(RegistrarContext::class));
        $registrar->label('Custom label');

        Mailbook::setRegistrar($registrar);
        $item = Mailbook::add(TestMail::class);

        self::assertSame('Custom label', $item->getLabel());
        self::assertCount(1, $collection->all());
        self::assertCount(0, Mailbook::mailables());

        Mailbook::clearRegistrar();
        $other = Mailbook::add(OtherMail::class);

        self::assertSame('Other Mail', $other->getLabel());
        self::assertCount(1, $collection->all());
        self::assertCount(1, Mailbook::mailables());
    }

    public function test_mailbook_is_a_container_singleton(): void
    {
        // the facade must not hand out another instance than the container
        self::assertSame(app(MailbookClass::class), app(MailbookClass::class));
        self::assertInstanceOf(MailbookClass::class, Mailbook::getFacadeRoot());
    }
}
