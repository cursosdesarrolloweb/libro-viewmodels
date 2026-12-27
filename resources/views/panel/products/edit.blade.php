@extends('layout')
@section('content')
    <form method="post" action="{{ route('panel.products.update', $product) }}">
        @csrf
        @method('put')
        <label>Nombre <input name="name" value="{{ old('name', $product->name) }}"></label>
        <label>Precio en euros <input type="number" name="price" step="0.01" min="0.01" value="{{ $price }}"></label>
        <label>Descripción <textarea name="description">{{ old('description') ?? $product->description }}</textarea></label>
        <label>Estado
            <select name="status">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $product->status->value) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Se publica <input type="datetime-local" name="available_from" value="{{ old('available_from', $availableFrom) }}"></label>
        <label><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))> A la venta</label>
        <button>Guardar</button>
    </form>
@endsection
