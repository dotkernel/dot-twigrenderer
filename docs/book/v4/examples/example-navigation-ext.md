# Using the navigation extension

The navigation extension adds three Twig functions.
They use the renderer of [dotkernel/dot-navigation](https://github.com/dotkernel/dot-navigation).

The delegator adds this extension only when the container has `Dot\Navigation\View\RendererInterface`.

| Twig function | Result |
| --- | --- |
| `navigation(container, template, params = {})` | Renders the navigation container with the template |
| `navigationPartial(container, partial, params = {})` | Renders the navigation container with the partial template |
| `pageAttributes(page)` | The attributes of a page as HTML attributes, with a space before each attribute |

- `container` is the name of a navigation container from the `dot_navigation` configuration, or a `NavigationContainer` object.
- `template` and `partial` are template names. They must not be empty.
- `params` contains more variables for the template.

The template gets the variables `container` and `navigation`, and the variables in `params`.
Twig does not escape the output of these functions.

## Example usage

In the layout:

```twig
{{ navigation('main_menu', 'partial::main-menu', {'class': 'navbar-nav'}) }}
```

In `partial::main-menu`:

```twig
<ul class="{{ class }}">
    {% for page in container %}
        {% if navigation.isAllowed(page) %}
            <li{{ pageAttributes(page) }}>
                <a href="{{ navigation.getHref(page) }}">{{ page.getOption('label') }}</a>
            </li>
        {% endif %}
    {% endfor %}
</ul>
```

## Change from version 3

In version 3, `navigation()` had only the `container` argument, and it always failed with `dot-navigation` 5.
In version 4, the `template` argument is required.
