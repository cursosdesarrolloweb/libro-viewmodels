@extends('layout')
@section('content')
    <p>Pendientes de pago: {{ $pending }}</p>
    <p>Por enviar: {{ $toShip }}</p>
    <p>Enviados: {{ $shipped }}</p>
    <p>Ventas: {{ number_format($sales / 100, 2, ',', '.') }} €</p>
    <p>Pedido medio: {{ number_format($average / 100, 2, ',', '.') }} €</p>

    <h2>Últimos productos</h2>
    <ul>
        @foreach ($latestProducts as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>
@endsection
