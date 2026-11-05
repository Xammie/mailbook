<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Symfony\Component\Mime\Email;

/**
 * @internal
 */
class MailCapture
{
    protected ?Email $message = null;

    public function set(Email $message): void
    {
        $this->message = $message;
    }

    public function get(): ?Email
    {
        return $this->message;
    }

    public function clear(): void
    {
        $this->message = null;
    }
}
