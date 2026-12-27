@extends('layout')
@section('content')
    <form method="post" action="{{ $action }}">
        @csrf
        @method($method)

        <label>
            Nombre
            <input name="name" value="{{ $data['name'] }}">
        </label>
        <label>
            Precio en euros
            <input name="price" value="{{ $data['price'] }}"
                type="number" step="0.01" min="0.01">
        </label>
        <label>
            Descripción
            <textarea name="description">{{
                $data['description']
            }}</textarea>
        </label>
        <label>
            Se publica
            <input name="available_from" type="datetime-local"
                value="{{ $data['available_from'] }}">
        </label>
        <label>
            Categoría
            <select name="category_id">
                <option value="">Sin categoría</option>
                @foreach ($categories as $id => $text)
                    <option value="{{ $id }}"
                        @selected($id === $data['category_id'])>
                        {{ $text }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            Estado
            <select name="status">
                @foreach ($statuses as $value => $text)
                    <option value="{{ $value }}"
                        @selected($value === $data['status'])>
                        {{ $text }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <input type="checkbox" name="is_available" value="1"
                @checked($data['is_available'])>
            A la venta
        </label>
        <button>Guardar</button>
    </form>
@endsection
