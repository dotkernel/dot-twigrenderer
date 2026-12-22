# Configuration

## Register the ConfigProvider

Add this line to the list of config providers in `config/config.php`:

```php
Dot\Twig\ConfigProvider::class,
```

The `ConfigProvider` registers these services:

- A factory for each extension of this package.
- A factory for `Laminas\View\HelperPluginManager`, with the alias `ViewHelperManager`.
- A delegator for `Twig\Environment`. The delegator adds the extensions and the Laminas view helpers to the Twig environment.

The configuration uses the `factories`, `aliases` and `delegators` keys of the `dependencies` configuration.
The factories use only the PSR-11 container interface.

## Extensions that the delegator adds

The delegator adds an extension only when the container has the service that the extension needs:

| Extension | Service that must be in the container |
| --- | --- |
| `AuthenticationExtension` | `Laminas\Authentication\AuthenticationServiceInterface` |
| `AuthorizationExtension` | `Dot\Authorization\AuthorizationInterface` |
| `NavigationExtension` | `Dot\Navigation\View\RendererInterface` |
| `FlashMessengerExtension` | `Dot\FlashMessenger\View\RendererInterface` |
| `FormElementsExtension` | None |

This package does not register `AuthenticationServiceInterface`.
If your application uses the authentication extension, register the service in your application, for example:

```php
'aliases' => [
    Laminas\Authentication\AuthenticationServiceInterface::class => Laminas\Authentication\AuthenticationService::class,
],
```

## Add the date and translation extensions

The delegator does not add `DateExtension` and `TranslationExtension`.
To use them, add them to the `twig.extensions` configuration of `mezzio/mezzio-twigrenderer`:

```php
'twig' => [
    'extensions' => [
        Dot\Twig\Extension\DateExtension::class,
        Dot\Twig\Extension\TranslationExtension::class,
    ],
],
```

`mezzio/mezzio-twigrenderer` gets each extension in this list from the container.
The `ConfigProvider` of this package registers a factory for both extensions.

The translation extension needs the PHP extension `gettext`.

## View helpers

The `view_helpers` key configures the `HelperPluginManager`.
When a template calls a Twig function that does not exist, the delegator looks for a view helper with the same name.
If the view helper exists, Twig calls it and does not escape the result.
