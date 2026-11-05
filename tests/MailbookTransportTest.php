<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests;

use Xammie\Mailbook\MailCapture;
use Xammie\Mailbook\MailbookTransport;

final class MailbookTransportTest extends TestCase
{
    public function test_has_correct_transport_name(): void
    {
        $transport = new MailbookTransport(new MailCapture);
        self::assertSame('mailbook', $transport->__toString());
    }
}
