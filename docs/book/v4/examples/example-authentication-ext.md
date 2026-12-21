# Using the authentication extension

The authentication extension adds two Twig functions.
They use the authentication service of [laminas/laminas-authentication](https://github.com/laminas/laminas-authentication).

| Twig function | Result |
| --- | --- |
| `hasIdentity()` | `true` when a user is authenticated, `false` when not |
| `getIdentity()` | The identity that the authentication service stores, or `null` |

The delegator adds this extension only when the container has `Laminas\Authentication\AuthenticationServiceInterface`.
See [Configuration](../configuration.md).

## Example usage

```twig
{% if hasIdentity() %}
    Welcome, {{ getIdentity().username }}!
{% else %}
    Welcome, guest!
{% endif %}
```

The type of the identity depends on your application.
In this example, the identity has a `username` property, method or array key.
