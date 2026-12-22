# Using the form elements extension

The form elements extension adds a Twig test for each element class of [laminas/laminas-form](https://github.com/laminas/laminas-form).
A test is true when the value is an instance of the element class.

The test names are the short class names:
`Button`, `Captcha`, `Checkbox`, `Collection`, `Color`, `Csrf`, `Date`, `DateSelect`, `DateTime`, `DateTimeLocal`, `DateTimeSelect`, `Email`, `Fieldset`, `File`, `Hidden`, `Image`, `Month`, `MonthSelect`, `MultiCheckbox`, `Number`, `Password`, `Radio`, `Range`, `Search`, `Select`, `Submit`, `Tel`, `Text`, `Textarea`, `Time`, `Url` and `Week`.

A `Laminas\Form\Form` object is also a `Fieldset`.

## Example usage

```twig
{% for element in form %}
    {% if element is Hidden %}
        {{ formElement(element) }}
    {% elseif element is Checkbox %}
        <label>{{ formElement(element) }} {{ element.label }}</label>
    {% else %}
        {{ formRow(element) }}
    {% endif %}
{% endfor %}
```

`formElement()` and `formRow()` are view helpers of `laminas/laminas-form`.
They are available when your application registers `Laminas\Form\ConfigProvider`, because the delegator makes view helpers available as Twig functions.
