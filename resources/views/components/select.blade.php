@props(['name', 'label', 'options', 'value' => null])

@php
    $selected = (string) old($name, $value);
@endphp

<label>
    {{ $label }}
    <select name="{{ $name }}">
        {{ $slot }}
        @foreach ($options as $key => $text)
            <option value="{{ $key }}"
                @selected((string) $key === $selected)>
                {{ $text }}
            </option>
        @endforeach
    </select>
</label>
