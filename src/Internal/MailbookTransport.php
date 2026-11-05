<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Stringable;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Message;
use Symfony\Component\Mime\MessageConverter;

/**
 * @internal
 */
class MailbookTransport extends AbstractTransport implements Stringable
{
    public function __construct(protected MailCapture $capture)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        /** @var Message $originalMessage */
        $originalMessage = $message->getOriginalMessage();

        $email = MessageConverter::toEmail($originalMessage);

        $this->capture->set($email);
    }

    public function __toString(): string
    {
        return 'mailbook';
    }
}
