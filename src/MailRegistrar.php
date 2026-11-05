<?php

declare(strict_types=1);

namespace Xammie\Mailbook;

use Closure;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Xammie\Mailbook\Data\MailableItem;
use Xammie\Mailbook\Data\MailCollection;
use Xammie\Mailbook\Internal\RegistrarContext;

class MailRegistrar
{
    protected ?string $label = null;

    protected ?string $category = null;

    protected ?string $comment = null;

    protected mixed $notifiable = null;

    public function __construct(protected MailCollection $collection, protected RegistrarContext $context) {}

    public static function make(MailCollection $collection, RegistrarContext $context): self
    {
        return new self($collection, $context);
    }

    public function label(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function category(string $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function comment(string $comment): self
    {
        $this->comment = $comment;

        return $this;
    }

    public function to(mixed $notifiable): self
    {
        $this->notifiable = $notifiable;

        return $this;
    }

    public function add(string|Closure|Mailable|Notification $class): MailableItem
    {
        $item = new MailableItem($class, $this->notifiable);

        if ($this->label) {
            $item->label($this->label);
        }

        if ($this->category) {
            $item->category($this->category);
        }

        if ($this->comment) {
            $item->comment($this->comment);
        }

        $this->collection->push($item);

        return $item;
    }

    public function group(Closure $closure): self
    {
        $this->context->set($this);

        $closure();

        $this->context->clear();

        return $this;
    }
}
