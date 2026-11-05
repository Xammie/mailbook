<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Tests\Internal;

use Xammie\Mailbook\Internal\MailbookTransport;
use Xammie\Mailbook\Internal\MailCapture;
use Xammie\Mailbook\Tests\TestCase;

final class MailbookTransportTest extends TestCase
{
    public function test_has_correct_transport_name(): void
    {
        $transport = new MailbookTransport(new MailCapture);
        self::assertSame('mailbook', $transport->__toString());
    }
}
