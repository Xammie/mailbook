<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests\Internal;

use Symfony\Component\Mime\Email;
use Xammie\Mailbook\Internal\MailCapture;
use Xammie\Mailbook\Tests\TestCase;

final class MailCaptureTest extends TestCase
{
    public function test_is_empty_by_default(): void
    {
        self::assertNull((new MailCapture)->get());
    }

    public function test_can_set_and_get_message(): void
    {
        $email = new Email;

        $capture = new MailCapture;
        $capture->set($email);

        self::assertSame($email, $capture->get());
    }

    public function test_can_clear_message(): void
    {
        $capture = new MailCapture;
        $capture->set(new Email);
        $capture->clear();

        self::assertNull($capture->get());
    }
}
