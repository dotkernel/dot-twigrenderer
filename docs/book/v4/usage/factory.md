# Method 1: Factory

## Step 1: Create a factory that gets the template renderer from the container

```php
<?php

declare(strict_types=1);

namespace App\Service;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

class ExampleServiceFactory
{
    public function __invoke(ContainerInterface $container): ExampleService
    {
        return new ExampleService(
            $container->get(TemplateRendererInterface::class)
        );
    }
}
```

## Step 2: Use the template renderer in your service

```php
<?php

declare(strict_types=1);

namespace App\Service;

use Mezzio\Template\TemplateRendererInterface;

class ExampleService
{
    public function __construct(
        private TemplateRendererInterface $template
    ) {
    }

    public function renderPage(): string
    {
        return $this->template->render('page::example', ['title' => 'Example']);
    }
}
```

## Step 3: Register the factory

Open the `ConfigProvider` of the module that contains your service.
Add an entry under `factories`.
The key is the class name of your service, and the value is the class name of your factory.

```php
<?php

declare(strict_types=1);

namespace App;

use App\Service\ExampleService;
use App\Service\ExampleServiceFactory;

class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => $this->getDependencies(),
        ];
    }

    public function getDependencies(): array
    {
        return [
            'factories' => [
                ExampleService::class => ExampleServiceFactory::class,
            ],
        ];
    }
}
```
