<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Xammie\Mailbook\MailbookConfig;

/**
 * @internal
 */
class LocaleState
{
    protected ?string $locale = null;

    public function __construct(protected MailbookConfig $config) {}

    public function set(mixed $locale): ?string
    {
        if (! is_string($locale) || ! in_array($locale, $this->localeCodes(), true)) {
            return null;
        }

        return $this->locale = $locale;
    }

    public function current(): ?string
    {
        return $this->locale;
    }

    /**
     * @return array<int, string>
     */
    private function localeCodes(): array
    {
        return array_keys($this->config->getLocales());
    }
}
