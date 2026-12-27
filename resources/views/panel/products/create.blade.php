@extends('layout')
@section('content')
    <form method="post" action="{{ route('panel.products.store') }}">
        @csrf
        <label>Nombre <input name="name" value="{{ old('name') }}"></label>
        <label>Precio en euros <input type="number" name="price" step="0.01" min="0.01" value="{{ old('price') }}"></label>
        <label>Descripción <textarea name="description">{{ old('description') }}</textarea></label>
        <label>Categoría
            <select name="category_id">
                <option value="">Sin categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Estado
            <select name="status">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Se publica <input type="datetime-local" name="available_from" value="{{ old('available_from') }}"></label>
        <label><input type="checkbox" name="is_available" value="1" @checked(old('is_available'))> A la venta</label>
        <button>Guardar</button>
    </form>
@endsection
