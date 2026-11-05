<?php

declare(strict_types=1);

namespace Xammie\Mailbook;

use Closure;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;
use Symfony\Component\Mime\Email;
use Xammie\Mailbook\Data\MailableGroup;
use Xammie\Mailbook\Data\MailableItem;

/**
 * The user facing interface to register and inspect mails.
 *
 * Registration happens in the mailbook route file via this class, the state
 * itself is owned by the injected services which are available through the
 * container.
 */
class Mailbook
{
    protected ?MailRegistrar $registrar = null;

    public function __construct(
        protected MailRegistry $registry,
        protected MailCapture $capture,
        protected LocaleState $localeState,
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
        if ($this->registrar instanceof MailRegistrar) {
            return $this->registrar;
        }

        return MailRegistrar::make($this->registry->collection());
    }

    /**
     * @return Collection<int, MailableItem>
     */
    public function mailables(): Collection
    {
        return $this->registry->mailables();
    }

    /**
     * @return Collection<int, MailableItem|MailableGroup>
     */
    public function groupedMailables(): Collection
    {
        return $this->registry->groupedMailables();
    }

    public function retrieve(?string $class, ?string $variant, ?string $locale, bool $fallback = false): ?MailableItem
    {
        return $this->registry->retrieve($class, $variant, $locale, $fallback);
    }

    public function setLocale(mixed $locale): ?string
    {
        return $this->localeState->set($locale);
    }

    public function getLocale(): ?string
    {
        return $this->localeState->current();
    }

    public function getMessage(): ?Email
    {
        return $this->capture->get();
    }

    public function setMessage(Email $message): self
    {
        $this->capture->set($message);

        return $this;
    }

    public function clearMessage(): self
    {
        $this->capture->clear();

        return $this;
    }

    public function setRegistrar(MailRegistrar $registrar): void
    {
        $this->registrar = $registrar;
    }

    public function clearRegistrar(): void
    {
        $this->registrar = null;
    }
}
