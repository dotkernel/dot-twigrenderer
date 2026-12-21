# Upgrading

## Upgrade from version 3 to version 4

Do these steps in this order:

1. Use PHP 8.3 or later.
2. Upgrade `dotkernel/dot-authorization` to version 4, `dotkernel/dot-flashmessenger` to version 4 and `dotkernel/dot-navigation` to version 5. Read the upgrade guides of these packages.
3. Run `composer require dotkernel/dot-twigrenderer:^4.0`.
4. Do the changes in the table below that apply to your application.

## Changes that can break your application

| Change | Symptom | Fix |
| --- | --- | --- |
| PHP 8.2 is not supported | Composer does not install version 4 | Use PHP 8.3, 8.4, 8.5 or 8.6 |
| New major versions of `dot-authorization`, `dot-flashmessenger` and `dot-navigation` | Composer reports a conflict | Upgrade these packages first |
| `navigation()` needs a template name | Twig error `Value for argument "template" is required for function "navigation"` | Change `navigation('main')` to `navigation('main', 'partial::menu')`. In version 3 this call always failed with `dot-navigation` 5 |
| `NavigationExtension::renderMenu()` needs a template name | PHP error `Too few arguments` | Give the template name as the second argument |
| The `lazy_services` configuration and the `LazyServiceFactory` delegators are removed | No error. The navigation and flash messenger renderers are created when the Twig environment is created | No change necessary. If only this package needed `friendsofphp/proxy-manager-lts`, you can remove it |
| The alias from `Laminas\Authentication\AuthenticationServiceInterface` to `Laminas\Authentication\AuthenticationService` is removed | `hasIdentity()` and `getIdentity()` are unknown functions in templates | Register the alias in your application, see [Configuration](configuration.md) |
| `laminas/laminas-servicemanager` is not a direct requirement | No error, because `laminas/laminas-view` requires it | If your application uses Laminas Service Manager directly, require it in your `composer.json` |
| `messagesPartial()` rejects an empty partial name | `InvalidArgumentException` with the message `The partial name must not be empty` | Give a template name |
| `DateExtension::$units` is removed | PHP error when your code reads the property | No public replacement |
| `DateExtension::getPluralizedInterval()` accepts only `int` for `$count` | `TypeError` | Give an integer |
| The `$tag` argument of the `TransNode` constructor is removed | Error in a class that extends `TransNode` | Remove the argument |
| `TransNode::getTransFunction()` is removed | Error in a class that extends `TransNode` | Use `gettext` or `ngettext` directly |
| The compiled `trans` tag uses `yield`, not `echo` | Error in a class that extends `TransNode` and writes `echo` | Write `yield` |
| The `getName()` methods of the extensions are removed | PHP error `Call to undefined method` | Remove the call. Twig 3 does not use these methods |

## New in version 4

- `ConfigProvider` registers factories for `DateExtension` and `TranslationExtension`. You can add them with the `twig.extensions` configuration, see [Configuration](configuration.md).
- The `trans` tag works without Twig deprecations, and the notes of the `trans` tag can contain the PHP closing tag.
- All factories use only the PSR-11 container interface.
