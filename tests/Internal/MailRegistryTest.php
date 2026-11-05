<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests\Internal;

use Xammie\Mailbook\Data\MailableGroup;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Exceptions\MailbookException;
use Xammie\Mailbook\Facades\Mailbook;
use Xammie\Mailbook\Internal\LocaleState;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\Internal\RegistrarContext;
use Xammie\Mailbook\MailbookConfig;
use Xammie\Mailbook\MailRegistrar;
use Xammie\Mailbook\Tests\Fixtures\Mails\OtherMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TestMail;
use Xammie\Mailbook\Tests\Fixtures\Mails\TranslatedMail;
use Xammie\Mailbook\Tests\TestCase;

final class MailRegistryTest extends TestCase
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

    public function test_can_get_grouped_mailables(): void
    {
        Mailbook::add(TestMail::class);
        Mailbook::category('Other')->group(function (): void {
            Mailbook::add(OtherMail::class);
            Mailbook::add(TranslatedMail::class);
        });

        $mailables = app(MailRegistry::class)->groupedMailables();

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

    public function test_retrieve_throws_when_registry_is_empty(): void
    {
        $registry = $this->makeRegistry();

        $this->expectException(MailbookException::class);

        $registry->retrieve(null, null, null);
    }

    public function test_can_retrieve_mailable(): void
    {
        Mailbook::add(TestMail::class);

        $item = app(MailRegistry::class)->retrieve(TestMail::class, null, null);

        self::assertInstanceOf(MailableItem::class, $item);
        self::assertSame(TestMail::class, $item?->class());
    }

    public function test_retrieve_matches_class_case_insensitive(): void
    {
        $registry = $this->makeRegistry();

        $this->makeRegistrar($registry)->add(TestMail::class);

        $item = $registry->retrieve(mb_strtolower(TestMail::class), null, 'en');

        self::assertSame(TestMail::class, $item?->class());
    }

    public function test_retrieve_returns_null_for_unknown_class(): void
    {
        Mailbook::add(TestMail::class);

        self::assertNull(app(MailRegistry::class)->retrieve('Unknown', null, null));
    }

    public function test_retrieve_falls_back_to_first_mailable(): void
    {
        Mailbook::add(TestMail::class);

        $item = app(MailRegistry::class)->retrieve('Unknown', null, null, fallback: true);

        self::assertSame(TestMail::class, $item?->class());
    }

    public function test_retrieve_selects_variant_and_locale(): void
    {
        config()->set('mailbook.locales', [
            'en' => 'English',
            'nl' => 'Dutch',
        ]);

        Mailbook::add(TestMail::class)->variant('Other', fn (): TestMail => new TestMail);

        $item = app(MailRegistry::class)->retrieve(TestMail::class, 'other', 'nl');

        self::assertSame('other', $item?->currentVariant()?->slug);
        self::assertSame('nl', app(LocaleState::class)->current());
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
