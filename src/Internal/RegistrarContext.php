<?php

declare(strict_types=1);

namespace Xammie\Mailbook\Internal;

use Xammie\Mailbook\MailRegistrar;

/**
 * Keeps track of the registrar that is currently active, so chained context
 * like Mailbook::to(...)->group(...) also applies to registrations done
 * through the facade inside the group closure.
 *
 * @internal
 */
class RegistrarContext
{
    protected ?MailRegistrar $registrar = null;

    public function set(MailRegistrar $registrar): void
    {
        $this->registrar = $registrar;
    }

    public function clear(): void
    {
        $this->registrar = null;
    }

    public function current(): ?MailRegistrar
    {
        return $this->registrar;
    }
}
