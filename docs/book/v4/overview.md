# Overview

`dot-twigrenderer` is a Dotkernel component that adds Twig extensions to a Mezzio application.

> dot-twigrenderer is a wrapper on top of [mezzio/mezzio-twigrenderer](https://github.com/mezzio/mezzio-twigrenderer).

The package gives these extensions:

| Extension | Twig name | Added |
| --- | --- | --- |
| Authentication | `hasIdentity()`, `getIdentity()` | When the container has `Laminas\Authentication\AuthenticationServiceInterface` |
| Authorization | `isGranted()` | When the container has `Dot\Authorization\AuthorizationInterface` |
| Navigation | `navigation()`, `navigationPartial()`, `pageAttributes()` | When the container has `Dot\Navigation\View\RendererInterface` |
| Flash messenger | `messages()`, `messagesPartial()` | When the container has `Dot\FlashMessenger\View\RendererInterface` |
| Form elements | Twig tests such as `is Text` | Always |
| Date | `time_diff` filter | Only when you add it (see [Configuration](configuration.md)) |
| Translation | `trans` tag and `trans` filter | Only when you add it (see [Configuration](configuration.md)) |

The package also makes the Laminas view helpers available as Twig functions.

The factories use only the PSR-11 container interface.

## Badges

![OSS Lifecycle](https://img.shields.io/osslifecycle/dotkernel/dot-twigrenderer)
![PHP from Packagist (specify version)](https://img.shields.io/packagist/php-v/dotkernel/dot-twigrenderer/4.0.0)

[![GitHub issues](https://img.shields.io/github/issues/dotkernel/dot-twigrenderer)](https://github.com/dotkernel/dot-twigrenderer/issues)
[![GitHub forks](https://img.shields.io/github/forks/dotkernel/dot-twigrenderer)](https://github.com/dotkernel/dot-twigrenderer/network)
[![GitHub stars](https://img.shields.io/github/stars/dotkernel/dot-twigrenderer)](https://github.com/dotkernel/dot-twigrenderer/stargazers)
[![GitHub license](https://img.shields.io/github/license/dotkernel/dot-twigrenderer)](https://github.com/dotkernel/dot-twigrenderer/blob/4.x/LICENSE.md)

[![Build Static](https://github.com/dotkernel/dot-twigrenderer/actions/workflows/continuous-integration.yml/badge.svg?branch=4.x)](https://github.com/dotkernel/dot-twigrenderer/actions/workflows/continuous-integration.yml)
[![codecov](https://codecov.io/gh/dotkernel/dot-twigrenderer/graph/badge.svg?token=M2WTS4DCKX)](https://codecov.io/gh/dotkernel/dot-twigrenderer)
[![PHPStan](https://github.com/dotkernel/dot-twigrenderer/actions/workflows/static-analysis.yml/badge.svg?branch=4.x)](https://github.com/dotkernel/dot-twigrenderer/actions/workflows/static-analysis.yml)
