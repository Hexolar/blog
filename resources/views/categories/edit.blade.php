<x-layout>
<x-slot:title>Edit category</x-slot:title>
<h1>Edit category</h1>

    <form method="POST" action="/categories/{{ $category->id }}">
        @method('PUT')
        @csrf
        <label>
            Edit a category:
            <input name="title" value="{{ $category->title }}">
        </label>
        @error("title")
            <p>{{ $message }}</p>
        @enderror
        <button class="edit-btn">Update</button>
    </form>
</x-layout>