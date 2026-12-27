@extends('layout')
@section('content')
    <p>Pendientes de pago: {{ $pending }}</p>
    <p>Por enviar: {{ $toShip }}</p>
    <p>Enviados: {{ $shipped }}</p>
    <p>Ventas: <x-price :cents="$sales" /></p>
    <p>Pedido medio: <x-price :cents="$average" /></p>

    <h2>Últimos productos</h2>
    <ul>
        @foreach ($latestProducts as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>
@endsection
