@props(['value'])

{{ $value?->setTimezone('Europe/Madrid')->format('d/m/Y H:i') }}
