@props(['name', 'label', 'value' => null])

<label>
    {{ $label }}
    <input name="{{ $name }}" value="{{ old($name, $value) }}"
        {{ $attributes }}>
</label>
