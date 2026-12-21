# Using the translation extension

The translation extension adds the Twig tag `trans` and the Twig filter `trans`.
Both use the PHP functions `gettext()` and `ngettext()`, so the PHP extension `gettext` is necessary.

The delegator does not add this extension.
To add it, read [Configuration](../configuration.md).

## The trans filter

```twig
{{ 'Hello world'|trans }}
```

## The trans tag

Translate a text:

```twig
{% trans %}Hello world{% endtrans %}
```

Translate a string or the value of a variable:

```twig
{% trans 'Hello world' %}
{% trans message %}
```

Use variables in the text.
Only simple variables are allowed, without filters.
The text that `gettext()` gets is `Hello %name%`, and the extension replaces `%name%` with the value:

```twig
{% trans %}Hello {{ name }}{% endtrans %}
```

Use a plural form.
The expression after `plural` is the count.
The `count` variable in the text contains the absolute value of the count:

```twig
{% trans %}One apple{% plural apples|length %}{{ count }} apples{% endtrans %}
```

Add notes for the translators.
The notes go into a comment in the compiled template:

```twig
{% trans %}Save{% notes %}The label of the save button{% endtrans %}
```

## Translation files

The `gettext` extension reads the translations from `.mo` files.
Edit the `.po` files with a tool such as [Poedit](https://poedit.net/), then compile them to `.mo` files.
For an example configuration with more languages, see the `local.php.dist` file of [Dotkernel Frontend](https://github.com/dotkernel/frontend/blob/4.0/config/autoload/local.php.dist).

> The operating system must have the locales of your languages.
> For example, on AlmaLinux run `dnf install glibc-all-langpacks`, then restart PHP-FPM.
