@extends('layout')
@section('content')
    <p>Pendientes de pago: {{ $data['pending'] }}</p>
    <p>Por enviar: {{ $data['toShip'] }}</p>
    <p>Enviados: {{ $data['shipped'] }}</p>
    <p>Ventas: <x-price :cents="$data['sales']" /></p>
    <p>
        Pedido medio:
        @if ($data['average'] === null)
            todavía no hay ventas
        @else
            <x-price :cents="$data['average']" />
        @endif
    </p>

    <h2>Últimos productos</h2>
    <ul>
        @foreach ($latestProducts as $product)
            <li>{{ $product->name }}</li>
        @endforeach
    </ul>
@endsection
