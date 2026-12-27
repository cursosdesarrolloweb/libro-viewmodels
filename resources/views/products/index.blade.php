@extends('layout')
@section('content')
    <ul>
        @foreach ($products as $product)
            <li>{{ $product->name }}: {{ number_format($product->price / 100, 2, ',', '.') }} €</li>
        @endforeach
    </ul>

    {{ $products->links('pagination') }}
@endsection
