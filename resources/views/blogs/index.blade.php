<x-layout>

    <h1>Blogs</h1>

    <ul>
        @foreach ($blogs as $blog)
            <li><a href="/blogs/{{ $blog->id }}">{{ $blog->title }}</a></li>
        @endforeach
    </ul>
</x-layout>