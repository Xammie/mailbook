<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Http\Requests\MailbookRequest;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\MailbookConfig;

class MailSendController
{
    public function __construct(private readonly MailbookConfig $config, private readonly MailRegistry $registry) {}

    public function __invoke(MailbookRequest $request): RedirectResponse
    {
        if (! config('mailbook.send')) {
            abort(404);
        }

        $current = $this->registry->retrieve(
            class: $request->class(),
            variant: $request->variant(),
            locale: $request->locale(),
        );

        if (! $current instanceof MailableItem) {
            abort(404);
        }

        $current->send($this->config->getSendToStrict());

        return redirect()->back();
    }
}
