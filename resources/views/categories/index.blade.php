<x-layout>

    <h1>Categories</h1>

    <ul>
        @foreach ($categories as $category)
            <li><a href="/categories/{{ $category->id }}">{{ $category->title }}</a></li>
        @endforeach
    </ul>
</x-layout>