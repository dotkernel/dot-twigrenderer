<?php

declare(strict_types=1);

namespace DotTest\Twig\Fixture;

use Closure;
use Psr\Container\ContainerInterface;
use Throwable;

use function array_key_exists;
use function sprintf;

/**
 * A minimal PSR-11 container for the tests.
 *
 * A service is a value or a Closure. The container calls a Closure one time, with the container as argument.
 */
final class InMemoryContainer implements ContainerInterface
{
    /** @var array<string, mixed> */
    private array $services = [];

    /**
     * @param array<string, mixed> $services
     */
    public function __construct(array $services = [])
    {
        foreach ($services as $id => $service) {
            $this->set($id, $service);
        }
    }

    public function set(string $id, mixed $service): void
    {
        $this->services[$id] = $service;
    }

    public function get(string $id): mixed
    {
        if (! $this->has($id)) {
            throw new ServiceNotFoundException(sprintf('Service "%s" is not in the container', $id));
        }

        $service = $this->services[$id];
        if ($service instanceof Closure) {
            try {
                $service = $service($this);
            } catch (Throwable $exception) {
                throw new ContainerErrorException(
                    sprintf('Service "%s" could not be created', $id),
                    0,
                    $exception
                );
            }

            $this->services[$id] = $service;
        }

        return $service;
    }

    public function has(string $id): bool
    {
        return array_key_exists($id, $this->services);
    }
}
