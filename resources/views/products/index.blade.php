@extends('layout')
@section('content')
    <ul>
        @foreach ($products as $product)
            <li>{{ $product->name }}: <x-price :cents="$product->price" /></li>
        @endforeach
    </ul>

    {{ $products->links('pagination') }}
@endsection
