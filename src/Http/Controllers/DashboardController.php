<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\HtmlString;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Http\Requests\MailbookRequest;
use Xammie\Mailbook\Internal\LocaleState;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\MailbookConfig;
use Xammie\Mailbook\Support\FakeSeedGenerator;

class DashboardController
{
    public function __construct(
        private readonly FakeSeedGenerator $fakeSeedGenerator,
        private readonly MailbookConfig $config,
        private readonly LocaleState $localeState,
        private readonly MailRegistry $registry,
    ) {}

    public function __invoke(MailbookRequest $request): View
    {
        $mailables = $this->registry->groupedMailables();

        /** @var MailableItem $current */
        $current = $this->registry->retrieve(
            class: $request->class(),
            variant: $request->variant(),
            locale: $request->locale(),
            fallback: true
        );

        $locale = $this->localeState->current() ?? config('app.locale');

        $url = [
            'class' => $current->class(),
            'variant' => $current->currentVariant()?->slug,
            'locale' => $locale,
            's' => $this->fakeSeedGenerator->getCurrentSeed(),
        ];

        return view('mailbook::dashboard', [
            'current' => $current,
            'subject' => $current->subject(),
            'attachments' => $current->attachments(),
            'size' => $current->size(),
            'items' => $mailables,
            'locales' => $this->config->getLocales(),
            'currentLocale' => $locale,
            'meta' => $current->meta(),
            'preview' => route('mailbook.content', $url),
            'download' => config('mailbook.download'),
            'download_url' => route('mailbook.download', $url),
            'send' => config('mailbook.send'),
            'send_to' => $this->config->getSendTo(),
            'style' => new HtmlString(File::get(__DIR__.'/../../../resources/dist/mailbook.css')),
            'script' => new HtmlString(File::get(__DIR__.'/../../../resources/dist/mailbook.js')),
        ]);
    }
}
