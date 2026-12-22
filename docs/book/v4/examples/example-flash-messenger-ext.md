# Using the flash messenger extension

The flash messenger extension adds two Twig functions.
They use the renderer of [dotkernel/dot-flashmessenger](https://github.com/dotkernel/dot-flashmessenger).

The delegator adds this extension only when the container has `Dot\FlashMessenger\View\RendererInterface`.

## messages()

```twig
{{ messages(type = null, channel = 'flash_messenger.channel.default') }}
```

- `type` selects one message type, for example `error` or `success`. When it is `null`, the function shows all types.
- `channel` selects the flash messenger channel.

The function returns an HTML list for each message type.
The `dot-flashmessenger` renderer escapes the messages.

## messagesPartial()

```twig
{{ messagesPartial(partial, params = {}, type = null, channel = 'flash_messenger.channel.default') }}
```

- `partial` is the name of the template that shows the messages. It must not be empty.
- `params` contains more variables for the template.
- `type` and `channel` work as for `messages()`.

The template gets the variables `messages`, `messenger` and `renderer`, and the variables in `params`.

## Example usage

```twig
{{ messages() }}

{{ messages('error') }}

{{ messagesPartial('partial::alerts', {'dismissible': true}) }}
```
