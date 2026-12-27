<nav>
    @foreach ($menuCategories as $id => $name)
        <a href="{{ route('panel.products.index', [
            'category_id' => $id,
        ]) }}">{{ $name }}</a>
    @endforeach
</nav>
