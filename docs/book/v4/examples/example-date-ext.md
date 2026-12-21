# Using the date extension

The date extension adds the Twig filter `time_diff`.
The filter returns the difference between two dates as text, for example `2 days ago` or `in 3 hours`.

The delegator does not add this extension.
To add it, read [Configuration](../configuration.md).

```twig
{{ date|time_diff(now = null, timezone = null) }}
```

- `date` is the date to compare.
- `now` is the reference date. When it is `null`, the filter uses the current time.
- `timezone` is a time zone name or a `DateTimeZone` object. When it is `null`, the filter uses the time zone of the Twig environment.

Each date can be a `DateTimeInterface` object, a date string or a Unix timestamp.

The text uses the largest unit that is not zero: years, months, days, hours, minutes and then seconds.
When the two dates are equal to the second, the result is an empty string.

## Example usage

```twig
{{ '2024-02-18'|time_diff('2024-02-20') }}
```

Result: `2 days ago`.

```twig
{{ '2024-02-22'|time_diff('2024-02-20') }}
```

Result: `in 2 days`.

```twig
Last login: {{ user.lastLogin|time_diff }}
```

The result depends on the current time.
