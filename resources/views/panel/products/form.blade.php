@extends('layout')
@section('content')
    <form method="post" action="{{ $action }}">
        @csrf
        @method($method)

        <x-field name="name" label="Nombre" :value="$data['name']" />
        <x-field name="price" label="Precio en euros"
            :value="$data['price']"
            type="number" step="0.01" min="0.01" />
        <label>
            Descripción
            <textarea name="description">{{
                old('description', $data['description'])
            }}</textarea>
        </label>
        <x-field name="available_from" label="Se publica"
            :value="$data['available_from']" type="datetime-local" />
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
