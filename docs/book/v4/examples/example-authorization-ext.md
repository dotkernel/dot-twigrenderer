# Using the authorization extension

The authorization extension adds the Twig function `isGranted()`.
It uses the authorization service of [dotkernel/dot-authorization](https://github.com/dotkernel/dot-authorization).

```php
public function isGranted(string $permission = ''): bool;
```

The function returns `true` when the authenticated user has the permission.

The delegator adds this extension only when the container has `Dot\Authorization\AuthorizationInterface`.

## Example usage

```twig
{% if hasIdentity() %}
    Welcome, {{ getIdentity().username }}!

    {% if isGranted('admin') %}
        <a href="/admin">Administration</a>
    {% endif %}
{% endif %}
```

The permission is a string. To use a template variable, write the name of the variable without braces: `isGranted(permission)`.
