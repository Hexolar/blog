<x-layout>
<x-slot:title>
    {{ $category->title }}
</x-slot:title>
    <h1>{{ $category->title }}</h1>
    <p><a href="/categories/{{ $category->id }}/edit">Reģidēt</a></p>
    <form action="/categories/{{ $category->id }}" method="POST">
        @method("DELETE")
        @csrf
        <button>Dzēst</button>
    </form>
</x-layout>