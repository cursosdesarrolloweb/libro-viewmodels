@extends('layout')
@section('content')
    <table>
        <tr><th>Categoría</th><th>Productos</th></tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
            </tr>
        @endforeach
    </table>
@endsection
