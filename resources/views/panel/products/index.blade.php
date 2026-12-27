@use('App\Enums\ProductStatus')
@extends('layout')
@section('content')
    <p>
        <a href="{{ route('panel.products.create') }}">
            Producto nuevo
        </a>
    </p>

    <form class="filter" action="{{ route('panel.products.index') }}">
        <select name="category_id">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected($filters->categoryId === $category->id)>
                    {{ $category->name }}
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
                <td>{{ number_format($product->price / 100, 2, ',', '.') }} €</td>
                <td>{{ $product->available_from?->format('d/m/Y H:i') }}</td>
                <td>
                    @if ($product->status === ProductStatus::Published)
                        <span class="bg-green-100">Publicado</span>
                    @else
                        <span class="bg-gray-100">Sin publicar</span>
                    @endif
                </td>
                <td>{{ $product->isVisible() ? 'Sí' : 'No' }}</td>
                <td><a href="{{ route('panel.products.edit', $product) }}">Editar</a></td>
            </tr>
        @empty
            <tr><td colspan="7">{{ $emptyMessage }}</td></tr>
        @endforelse
    </table>

    {{ $products->links('pagination') }}
@endsection
