<?php

declare(strict_types=1);

namespace DotTest\Twig\Laminas\View;

use Dot\Twig\Laminas\View\HelperPluginManagerFactory;
use DotTest\Twig\Fixture\InMemoryContainer;
use Exception;
use Laminas\View\Helper\EscapeHtml;
use Laminas\View\HelperPluginManager;
use PHPUnit\Framework\TestCase;

class HelperPluginManagerFactoryTest extends TestCase
{
    public function testWillNotInstantiateWithoutConfig(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unable to find config');

        (new HelperPluginManagerFactory())(new InMemoryContainer());
    }

    public function testWillNotInstantiateWithoutViewHelpers(): void
    {
        $container = new InMemoryContainer(['config' => ['test']]);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Unable to find view_helpers config');

        (new HelperPluginManagerFactory())($container);
    }

    public function testWillInstantiate(): void
    {
        $container = new InMemoryContainer(['config' => ['view_helpers' => []]]);

        $manager = (new HelperPluginManagerFactory())($container);

        $this->assertSame(HelperPluginManager::class, $manager::class);
        $this->assertTrue($manager->has(EscapeHtml::class));
    }

    public function testWillUseViewHelpersConfig(): void
    {
        $container = new InMemoryContainer([
            'config' => [
                'view_helpers' => [
                    'aliases' => ['myEscape' => EscapeHtml::class],
                ],
            ],
        ]);

        $manager = (new HelperPluginManagerFactory())($container);

        $this->assertTrue($manager->has('myEscape'));
        $this->assertInstanceOf(EscapeHtml::class, $manager->get('myEscape'));
    }
}
