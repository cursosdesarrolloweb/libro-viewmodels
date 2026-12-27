@extends('layout')
@section('content')
    @can('create', App\Models\Product::class)
        <p>
            <a href="{{ route('panel.products.create') }}">
                Producto nuevo
            </a>
        </p>
    @endcan

    <form class="filter" action="{{ route('panel.products.index') }}">
        <select name="category_id">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $id => $name)
                <option value="{{ $id }}"
                    @selected($filters->categoryId === $id)>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        <select name="status">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}"
                    @selected($filters->status?->value === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <select name="is_available">
            <option value="">A la venta o retirados</option>
            <option value="1"
                @selected($filters->isAvailable === true)>
                A la venta
            </option>
            <option value="0"
                @selected($filters->isAvailable === false)>
                Retirados
            </option>
        </select>
        <button>Filtrar</button>
    </form>

    <table>
        <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Se publica</th><th>Estado</th><th>En la tienda</th><th></th></tr>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name ?? 'Sin categoría' }}</td>
                <td><x-price :cents="$product->price" /></td>
                <td><x-date :value="$product->available_from" /></td>
                <td><x-status :status="$product->status" /></td>
                <td>{{ $product->isVisible() ? 'Sí' : 'No' }}</td>
                <td>
                    @can('update', $product)
                        <a href="{{ route('panel.products.edit', $product) }}">
                            Editar
                        </a>
                    @endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="7">{{ $emptyMessage }}</td></tr>
        @endforelse
    </table>

    {{ $products->links('pagination') }}
@endsection
