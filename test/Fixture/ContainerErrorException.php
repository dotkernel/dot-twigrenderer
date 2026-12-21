<?php

declare(strict_types=1);

namespace DotTest\Twig\Fixture;

use Psr\Container\ContainerExceptionInterface;
use RuntimeException;

final class ContainerErrorException extends RuntimeException implements ContainerExceptionInterface
{
}
