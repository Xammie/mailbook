<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Illuminate\Support\Collection;
use Xammie\Mailbook\Data\MailableGroup;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Data\MailCollection;
use Xammie\Mailbook\Exceptions\MailbookException;

/**
 * @internal
 */
class MailRegistry
{
    protected MailCollection $collection;

    protected bool $hasCollected = false;

    public function __construct(protected LocaleState $localeState)
    {
        $this->collection = new MailCollection;
    }

    /**
     * @return Collection<int, MailableItem>
     */
    public function mailables(): Collection
    {
        $this->collect();

        return $this->collection->all();
    }

    /**
     * @return Collection<int, MailableItem|MailableGroup>
     */
    public function groupedMailables(): Collection
    {
        $output = collect();
        $items = $this->mailables();
        $categories = [];

        foreach ($items as $item) {
            if ($item->hasCategory() && ! in_array($item->getCategory(), $categories, true)) {
                $categories[] = $item->getCategory();
                $categoryItems = $items
                    ->filter(fn (MailableItem $mailable) => $mailable->getCategory() === $item->getCategory())
                    ->values();

                $output->push(new MailableGroup(
                    label: $item->getCategory() ?? '',
                    items: $categoryItems,
                ));
            } elseif (! in_array($item->getCategory(), $categories, true)) {
                $output->push($item);
            }
        }

        return $output;
    }

    public function retrieve(?string $class, ?string $variant, ?string $locale, bool $fallback = false): ?MailableItem
    {
        $mailables = $this->mailables();

        if ($mailables->isEmpty()) {
            throw new MailbookException('No mailbook mailables registered');
        }

        $selected = null;

        if ($class) {
            $selected = $mailables->first(fn (MailableItem $mailable) => mb_strtolower($mailable->class()) === mb_strtolower($class));
        }

        if (! $selected instanceof MailableItem && $fallback) {
            $selected = $mailables->first();
        }

        if (! $selected instanceof MailableItem) {
            return null;
        }

        $selected->selectVariant($variant);

        $this->localeState->set($locale ?? config('app.locale'));

        return $selected;
    }

    public function collection(): MailCollection
    {
        return $this->collection;
    }

    private function collect(): void
    {
        if ($this->hasCollected) {
            return;
        }

        $filename = config('mailbook.route_file', base_path('routes/mailbook.php'));

        if (is_string($filename) && file_exists($filename)) {
            include $filename;

            $this->hasCollected = true;
        }
    }
}
