<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests\Internal;

use Xammie\Mailbook\Internal\LocaleState;
use Xammie\Mailbook\MailbookConfig;
use Xammie\Mailbook\Tests\TestCase;

final class LocaleStateTest extends TestCase
{
    public function test_starts_without_locale(): void
    {
        self::assertNull($this->make()->current());
    }

    public function test_can_set_configured_locale(): void
    {
        config()->set('mailbook.locales', [
            'en' => 'English',
            'nl' => 'Dutch',
        ]);

        $state = $this->make();

        self::assertSame('nl', $state->set('nl'));
        self::assertSame('nl', $state->current());
    }

    public function test_cannot_set_non_string_locale(): void
    {
        config()->set('mailbook.locales', [
            'en' => 'English',
        ]);

        $state = $this->make();

        self::assertNull($state->set(123));
        self::assertNull($state->current());
    }

    public function test_cannot_set_locale_not_in_config(): void
    {
        config()->set('mailbook.locales', [
            'en' => 'English',
        ]);

        $state = $this->make();

        self::assertNull($state->set('be'));
        self::assertNull($state->current());
    }

    public function test_cannot_set_locale_when_no_locales_are_configured(): void
    {
        config()->set('mailbook.locales', null);

        $state = $this->make();

        self::assertNull($state->set('en'));
        self::assertNull($state->current());
    }

    private function make(): LocaleState
    {
        return new LocaleState(new MailbookConfig);
    }
}
