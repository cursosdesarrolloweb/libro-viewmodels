<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Tienda</title>
    <style>
        body { max-width: 960px; margin: 0 auto; padding: 24px; font: 16px/1.5 system-ui, sans-serif; color: #121212; }
        nav { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        a { color: inherit; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; white-space: nowrap; }
        button, input, select, textarea { padding: 6px 12px; font: inherit; }
        form { margin: 12px 0; } form.filter { display: flex; flex-wrap: wrap; gap: 8px; } label { display: block; margin-bottom: 8px; }
        footer { margin-top: 24px; padding: 12px; background: #f4f2ef; font-weight: 600; }
        .status { padding: 12px; background: #dcfce7; } .error { padding: 12px; background: #fee2e2; }
        .bg-yellow-100 { background: #fef9c3; } .text-yellow-800 { color: #854d0e; }
        .bg-green-100 { background: #dcfce7; } .text-green-800 { color: #166534; } .bg-gray-100 { background: #f3f4f6; }
        td span, p span { padding: 2px 8px; } .pages { display: flex; gap: 16px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('panel.dashboard') }}">Resumen</a>
        <a href="{{ route('panel.products.index') }}">Productos</a>
        <a href="{{ route('panel.categories.index') }}">Categorías</a>
        <a href="{{ route('products.index') }}">Ver la tienda</a>
    </nav>
    @include('menu')
    <h1>{{ $title }}</h1>
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    @yield('content')
    <footer>Consultas de esta página: {{ App\Support\QueryCounter::count() }}</footer>
</body>
</html>
