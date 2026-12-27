@props(['status'])

<span class="{{ $status->color() }}">{{ $status->label() }}</span>
