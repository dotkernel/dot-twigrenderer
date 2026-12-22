# Changelog

All notable changes to this project are documented in this file.

## 4.0.0 - TBD

### Changed

- Supported PHP versions are 8.3, 8.4, 8.5 and 8.6.
- Require `dotkernel/dot-authorization` ^4.0, `dotkernel/dot-flashmessenger` ^4.0 and `dotkernel/dot-navigation` ^5.0.
- The Twig function `navigation()` and `NavigationExtension::renderMenu()` need a template name.
- The `trans` tag uses `yield` and the current Twig 3 API. `TransNode` has the `#[YieldReady]` attribute.
- `DateExtension::getPluralizedInterval()` accepts only `int` for `$count`.
- `messagesPartial()` throws `InvalidArgumentException` for an empty partial name.
- All factories use only the PSR-11 container interface.
- Tests use PHPUnit 12, a PSR-11 fixture container and real collaborators. PHPUnit fails on deprecations, notices and warnings.
- PHPStan runs at level 8.
- GitHub Actions use `actions/checkout@v7`, `actions/cache@v6`, `codecov/codecov-action@v7` and `shivammathur/setup-php@v2`.

### Added

- `FormElementsExtensionFactory`, `DateExtensionFactory` and `TranslationExtensionFactory`, registered in `ConfigProvider`.
- Direct requirements on `twig/twig` and `psr/container`.
- `ext-gettext` in `suggest`.
- Documentation for version 4, with an upgrade guide.

### Deprecated

- Nothing

### Removed

- PHP 8.2 support.
- `laminas/laminas-servicemanager` as a direct requirement.
- The `lazy_services` configuration and the `LazyServiceFactory` delegators.
- The alias from `Laminas\Authentication\AuthenticationServiceInterface` to `Laminas\Authentication\AuthenticationService`.
- `DateExtension::$units`.
- `TransNode::getTransFunction()` and the `$tag` argument of the `TransNode` constructor.
- The `getName()` methods of the extensions.

### Fixed

- `navigation()` always failed with `dot-navigation` 5, because the extension gave an empty template name.
- The Twig environment could not be created without `friendsofphp/proxy-manager-lts`.
- The PHP closing tag in the notes of the `trans` tag made the compiled template invalid.
- The Twig deprecations of the `trans` tag.

## 3.8.0 - 2026-03-27

### Changed

- Added PHP 8.5 support.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.7.0 - 2025-11-18

### Changed

- Added PHP 8.4 support.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- PHP 8.1 support.

### Fixed

- Nothing

## 3.6.0 - 2025-03-08

### Changed

- PHPStan replaces Psalm for static analysis.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- A call to a deprecated function.

## 3.5.1 - 2024-06-29

### Changed

- The README says that the package is a wrapper on top of `mezzio/mezzio-twigrenderer`.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.5.0 - 2024-05-03

### Changed

- Nothing

### Added

- `SECURITY.md`.
- Documentation.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.4.3 - 2024-01-31

### Changed

- Updated the tests.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Require `doctrine/doctrine-module`.

### Fixed

- Nothing

## 3.4.2 - 2024-01-18

### Changed

- Updated the dependencies.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.4.1 - 2023-08-29

### Changed

- Nothing

### Added

- Codecov and badges.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- A test.

## 3.4.0 - 2023-07-12

### Changed

- `dotkernel/dot-authorization` replaces `mezzio/mezzio-authorization`.

### Added

- PHPUnit tests, Laminas Coding Standard, Psalm and GitHub Actions.

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.3.0 - 2023-03-29

### Changed

- Nothing

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Require `laminas/laminas-dependency-plugin`.

### Fixed

- Nothing

## 3.2.1 - 2022-05-06

### Changed

- Nothing

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Require ocramius/proxy-manager

### Fixed

- Nothing

## 3.2.0 - 2022-04-29

### Changed

- Added PHP 8.0 and 8.1 compatibility.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 3.1.1 - 2020-11-06

### Changed

- Composer 2 compatibility.
- Update composer.json to require version 2 of laminas/laminas-dependency-plugin to be Composer 2 compatible.
- bump laminas/laminas-dependency-plugin ^2.1
- require-dev compatibility with Composer 2

### Added

- Nothing

### Deprecated

- laminas/laminas-dependency-plugin version 1

### Removed

- Nothing

### Fixed

- require-dev compatibility with Composer 2

## 2.0.0 - 2020-01-30

### Changed

- Laminas and Mezzio migration.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Support

### Fixed

- Nothing

## 1.3.0 - 2019-12-05

### Changed

- Replaced calls to PSR-0 class names with their PSR-4 equivalents.

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Support

### Fixed

- Nothing

## 1.2.0 - 2019-05-20

### Changed

- fixed the initial installation issue

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Support

### Fixed

- Nothing

## 1.1.0 - 2018-05-14

### Changed

- added php 7.1 support

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 1.0.0 - 2018-05-03

### Changed

- updated dependencies
- support from `zendframework/zend-expressive-twigrenderer^1.0` to `2.0`

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Support

### Fixed

- Nothing

## 0.2.0 - 2017-03-17

### Changed

- updated factories to PSR11 container

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 0.1.1 - 2017-03-11

Updated php file headers doc blocks

### Added

- Nothing

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing

## 0.1.0 - 2017-03-09

Initial tagged release

### Added

- Everything

### Deprecated

- Nothing

### Removed

- Nothing

### Fixed

- Nothing
