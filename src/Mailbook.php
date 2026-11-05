<?php

declare(strict_types=1);

namespace Xammie\Mailbook;

use Closure;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\Internal\RegistrarContext;

/**
 * The user facing interface to register mails.
 *
 * Registration happens in the mailbook route file via this class. The state
 * itself is owned by container registered services like MailRegistry, which
 * are resolved through dependency injection where needed.
 */
class Mailbook
{
    public function __construct(
        protected MailRegistry $registry,
        protected RegistrarContext $context,
    ) {}

    public function add(string|Closure|Mailable|Notification $class): MailableItem
    {
        return $this->registrar()->add($class);
    }

    public function label(string $label): MailRegistrar
    {
        return $this->registrar()->label($label);
    }

    public function category(string $category): MailRegistrar
    {
        return $this->registrar()->category($category);
    }

    public function comment(string $comment): MailRegistrar
    {
        return $this->registrar()->comment($comment);
    }

    public function to(mixed $notifiable): MailRegistrar
    {
        return $this->registrar()->to($notifiable);
    }

    private function registrar(): MailRegistrar
    {
        return $this->context->current() ?? MailRegistrar::make($this->registry->collection(), $this->context);
    }
}
