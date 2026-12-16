<?php

declare(strict_types=1);

namespace Xammie\Mailbook;

use Illuminate\Mail\MailManager;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Xammie\Mailbook\Commands\InstallMailbookCommand;
use Xammie\Mailbook\Internal\LocaleState;
use Xammie\Mailbook\Internal\MailbookTransport;
use Xammie\Mailbook\Internal\MailCapture;
use Xammie\Mailbook\Internal\MailRegistry;
use Xammie\Mailbook\Internal\RegistrarContext;

class MailbookServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('mailbook')
            ->hasConfigFile()
            ->hasViews('mailbook')
            ->hasRoute('routes')
            ->hasCommand(InstallMailbookCommand::class);
    }

    public function packageRegistered(): void
    {
        // Register the mailbook state explicitly as singletons, instead of
        // relying on the facade instance cache to keep one instance alive.
        $this->app->singleton(MailCapture::class);
        $this->app->singleton(LocaleState::class);
        $this->app->singleton(MailRegistry::class);
        $this->app->singleton(RegistrarContext::class);
        $this->app->singleton(Mailbook::class);
    }

    public function packageBooted(): void
    {
        $this->app->extend('mail.manager', fn (MailManager $manager): MailManager => $manager->extend(
            'mailbook',
            fn (): MailbookTransport => new MailbookTransport($this->app->make(MailCapture::class)),
        ));
    }
}
