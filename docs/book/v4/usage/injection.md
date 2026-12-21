# Method 2: Injection with dot-dependency-injection

If your project uses [dot-dependency-injection](https://github.com/dotkernel/dot-dependency-injection), you do not need a factory.
`dot-dependency-injection` reads the `#[Inject]` attribute on the constructor and gets each dependency from the container.

## Step 1: Add the attribute to your service

```php
<?php

declare(strict_types=1);

namespace App\Service;

use Dot\DependencyInjection\Attribute\Inject;
use Mezzio\Template\TemplateRendererInterface;

class ExampleService
{
    #[Inject(
        TemplateRendererInterface::class,
    )]
    public function __construct(
        private TemplateRendererInterface $template
    ) {
    }
}
```

## Step 2: Register your service

Open the `ConfigProvider` of the module that contains your service.
Add an entry under `factories`.
The key is the class name of your service, and the value is `Dot\DependencyInjection\Factory\AttributedServiceFactory`.

```php
<?php

declare(strict_types=1);

namespace App;

use App\Service\ExampleService;
use Dot\DependencyInjection\Factory\AttributedServiceFactory;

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
                ExampleService::class => AttributedServiceFactory::class,
            ],
        ];
    }
}
```

For the installation and the other options, read the [dot-dependency-injection documentation](https://docs.dotkernel.org/dot-dependency-injection/).
