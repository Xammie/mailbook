# Mailbook

[![Latest Version on Packagist](https://img.shields.io/packagist/v/xammie/mailbook.svg?style=flat-square)](https://packagist.org/packages/xammie/mailbook)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/xammie/mailbook/tests.yml?branch=main&label=phpunit&style=flat-square)](https://github.com/xammie/mailbook/actions?query=workflow%3Atests+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/xammie/mailbook.svg?style=flat-square)](https://packagist.org/packages/xammie/mailbook)

Mailbook is a Laravel package that lets you easily inspect your mails without having to actually trigger it in your
application.

[![Example screenshot](./screenshot.png)](https://mailbook.dev)

<p align="center"><a href="https://mailbook.dev/">View demo</a></p>

## Installation

You can install the package via composer:

```bash
composer require --dev xammie/mailbook
```

Next install mailbook into your application

```bash
php artisan mailbook:install
```

## Usage

The `mailbook:install` command will create a route file named `routes/mailbook.php`. In this file you can register your
emails.

```php
// This will use dependency injection if your mailable has parameters
Mailbook::add(VerificationMail::class);

// Use a closure to customize the parameters of the mail instance
Mailbook::add(function (): VerificationMail {
    $user = User::factory()->make();

    return new VerificationMail($user, '/example/url')
});
```

Next head over to `/mailbook` to preview the mailables.

## Registering mails

You can both register mailables that live in `App\Mails` and email notifications in `App\Notifications`.

```php
// Mailable
Mailbook::add(VerificationMail::class);

// Notification
Mailbook::add(InvoiceCreatedNotification::class);
```

You can also use dependency injection in the closure.

```php
// With dependency injection
Mailbook::add(function (VerificationService $verificationService): VerificationMail {
    return new VerificationMail($verificationService, '/example/url');
});

// Without dependency injection
Mailbook::add(function (): VerificationMail {
    $verificationService = app(VerificationService::class);
    
    return new VerificationMail($verificationService, '/example/url');
});
```

## Sending to a user

A notification will most of the time need a user (also called `notifiable` in the notification class).
You can set the desired user with the `::to()` method.

```php
$user = User::factory()->create();

Mailbook::to($user)->add(WelcomeNotification::class);
```

If you don't need a user you can also pass an e-mail address.

```php
Mailbook::to('example@mailbook.dev')->add(WelcomeNotification::class)
```

## Grouping multiple mails

You can group multiple mails under the same category. This can be done using the `category()` and `group()` methods.

```php
Mailbook::category('Invoices')->group(function () {
    Mailbook::add(InvoiceCreatedNotification::class);
    Mailbook::add(InvoicePaidNotification::class);
});
```

To avoid having to pass the same `to()` to every mailable that needs it you can also use the `group()` method. This will
use the notifiable to every mailable inside the group.

```php
Mailbook::to('example@mailbook.dev')->group(function () {
    Mailbook::add(WelcomeNotification::class);
    Mailbook::add(TrialEndedNotification::class);
});
```

It is also possible to chain both `category()` and `to()` to the same group.

```php
Mailbook::to('example@mailbook.dev')
    ->category('Invoices')
    ->group(function () {
        // ...
    });
```

## Adding a comment

You can attach a comment to a mail to give extra context, for example when it gets sent. The comment is shown in the
mail's meta information. This can be done using the `comment()` method.

```php
Mailbook::add(WelcomeNotification::class)
    ->comment('Sent when a user completes registration');
```

Just like `category()`, you can also chain it to a `group()`.

```php
Mailbook::comment('Sent when a user completes registration')->group(function () {
    Mailbook::add(WelcomeNotification::class);
});
```

## Variants

When creating mails you might have a couple of different scenario's that you want to test for one mail, you can use
variants to solve this.

```php
// Use a closure to customize the parameters of the mail instance
Mailbook::add(OrderCreatedMail::class)
    ->variant('1 item', fn () => new OrderCreatedMail(Order::factory()->withOneProduct()->create()))
    ->variant('2 items', fn () => new OrderCreatedMail(Order::factory()->withTwoProducts()->create()));
```

## Localization

When your application supports multiple languages you need to easily preview your mails in these languages. To enable
this feature you have to add the following code to the `mailbook.php` config file.

```php
'locales' => [
    'en' => 'English',
    'nl' => 'Dutch',
    'de' => 'German',
    'es' => 'Spanish'
],
```

This will display a dropdown in mailbook which you can use to switch to a different language.

![Localization](./docs/localization.png)

## Using the database

Most of the time your mailables will need database models. Sometimes you will even preform queries when rendering these
mailables. Mailbook can automatically rollback database changes after rendering. You can enable it in the config with.

```php
'database_rollback' => true,
```

You can now safely use factories and other queries when registering your mailables.

```php
// All database changes are rolled back after rendering the mail.
Mailbook::add(function (): OrderShippedMail {
    $order = Order::factory()->create();
    $tracker = Tracker::factory()->create();
        
    return new OrderShippedMail($order, $tracker);
});
```

Database rollback is disabled by default.

## Sending Mails

Testing your mails outside the browser is important if you want to make sure that everything is displayed correctly.
You can use Mailbook to send mails to an email address of your choice using your default mail driver. This will show a
button in the top-right corner which when pressed will send the currently selected email to the specified address.
You can enable this in the config:

```php
'send' => true,
'send_to' => 'test@mailbook.dev',
```

## Downloading Mails

Every mail can be downloaded as a complete `.eml` file containing the entire message including its headers, just like
it would have if it was really sent. You can open this file in your favorite email client to inspect the raw mail.

This feature is disabled by default, you can enable it in the config:

```php
'download' => true,
```

When enabled a download button will show in the top-right corner of the dashboard.

## Rector

When registering mails with a closure you can add a return type to that closure. Mailbook does not require it to
function, but it uses it to read the class name of the mail through reflection, without having to actually build the
mail through the container. Without a return type, Mailbook has to resolve the mail for every registered closure, which
makes rendering the mailbook page significantly slower.

Since the return type is not required to function, it is easily forgotten. Therefore this package ships a Rector rule
which adds the return type automatically, based on the `new` statements returned by the closure:

```diff
-Mailbook::add(function () {
+Mailbook::add(function (): VerificationMail {
     $user = User::factory()->make();
 
     return new VerificationMail($user, '/example/url');
 });
```

To use the rule, add it to the `rector.php` of your project:

```php
use Rector\Config\RectorConfig;
use Xammie\Mailbook\Rector\AddMailbookClosureReturnTypeRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/routes/mailbook.php',
    ])
    ->withRules([
        AddMailbookClosureReturnTypeRector::class,
    ]);
```

Next run Rector to process your mailbook route file:

```bash
vendor/bin/rector process
```

> [!NOTE]
> The rule requires [Rector](https://getrector.com) to be installed as a dev dependency: `composer require --dev rector/rector`.

Closures are only rewritten when all of their return statements create an instance of the same class using `new`.
Closures that already have a return type, return different classes, or return something else than a new instance are
left untouched.

## Customization

You can publish the config file with:

```bash
php artisan vendor:publish --tag="mailbook-config"
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="mailbook-views"
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](https://github.com/Xammie/mailbook/blob/main/CHANGELOG.md) for more information on what has changed recently.

## Security Vulnerabilities

Please review [our security policy](https://github.com/Xammie/mailbook/security/policy) on how to report security vulnerabilities.

## Credits

- [Max Hoogenbosch](https://github.com/Xammie)
- [All Contributors](https://github.com/Xammie/mailbook/contributors)

## License

The MIT License (MIT). Please see [License File](https://github.com/Xammie/mailbook/blob/main/LICENSE.md) for more information.
