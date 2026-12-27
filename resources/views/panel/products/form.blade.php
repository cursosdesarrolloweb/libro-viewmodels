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
        <x-select name="category_id" label="Categoría"
            :value="$data['category_id']" :options="$categories">
            <option value="">Sin categoría</option>
        </x-select>
        <x-select name="status" label="Estado"
            :value="$data['status']" :options="$statuses" />

        <input type="hidden" name="is_available" value="0">
        <label>
            <input type="checkbox" name="is_available" value="1"
                @checked(old('is_available', $data['is_available']))>
            A la venta
        </label>
        <button>Guardar</button>
    </form>
@endsection
