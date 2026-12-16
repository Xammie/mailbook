<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests\Internal;

use Xammie\Mailbook\Data\MailCollection;
use Xammie\Mailbook\Internal\RegistrarContext;
use Xammie\Mailbook\MailRegistrar;
use Xammie\Mailbook\Tests\TestCase;

final class RegistrarContextTest extends TestCase
{
    public function test_is_empty_by_default(): void
    {
        self::assertNull((new RegistrarContext)->current());
    }

    public function test_can_set_and_clear_current_registrar(): void
    {
        $context = new RegistrarContext;
        $registrar = MailRegistrar::make(new MailCollection, $context);

        $context->set($registrar);
        self::assertSame($registrar, $context->current());

        $context->clear();
        self::assertNull($context->current());
    }
}
