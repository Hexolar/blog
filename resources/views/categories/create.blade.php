<x-layout>
<x-slot:title>Category creation</x-slot:title>
    <h1>Create a category</h1>

    <form method="POST" action="/categories">
        @csrf
        <input name="title"/>
        @error("title")
            <p>{{ $message }}</p>
        @enderror
        <button>Publish</button>
    </form>
</x-layout>