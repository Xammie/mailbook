<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Symfony\Component\Mime\Email;
use Xammie\Mailbook\Data\ResolvedMail;
use Xammie\Mailbook\Support\ConfigInjector;

/**
 * @internal
 */
class MailableSender
{
    private readonly ConfigInjector $injector;

    private readonly MailCapture $capture;

    private readonly LocaleState $localeState;

    public function __construct(
        private readonly Mailable|Notification $subject,
        public mixed $notifiable = null,
        ?MailCapture $capture = null,
        ?LocaleState $localeState = null,
    ) {
        $this->injector = new ConfigInjector;
        $this->capture = $capture ?? app(MailCapture::class);
        $this->localeState = $localeState ?? app(LocaleState::class);
    }

    public function collect(): ResolvedMail
    {
        $this->inject();
        $this->useLocale();
        $this->send();

        /** @var Email $mail */
        $mail = $this->capture->get();

        $this->cleanup();

        return new ResolvedMail($mail);
    }

    private function inject(): void
    {
        $this->injector
            ->set('mail.default', 'mailbook')
            ->set('mail.driver', 'mailbook')
            ->set('mail.mailers.mailbook', ['transport' => 'mailbook'])
            ->set('queue.default', 'sync');
    }

    private function cleanup(): void
    {
        $this->capture->clear();

        $this->injector->revert();
    }

    private function useLocale(): void
    {
        $locale = $this->localeState->current();

        if ($locale) {
            $this->subject->locale($locale);
        }
    }

    private function send(): void
    {
        if (! $this->subject instanceof Notification) {
            if (method_exists($this->subject, 'beforeCommit')) {
                // prevent the mail from being sent after the transaction is committed
                $this->subject->beforeCommit();
            }

            Mail::to($this->notifiable ?? 'remove@mailbook.dev')->send($this->subject);

            return;
        }

        if (is_object($this->notifiable) && method_exists($this->notifiable, 'notify')) {
            NotificationFacade::sendNow($this->notifiable, $this->subject);
        } else {
            NotificationFacade::route('mail', $this->notifiable ?? 'remove@mailbook.dev')->notifyNow($this->subject);
        }
    }
}
