<x-layout>
<x-slot:title>Blog creation</x-slot:title>
    <h1>Create a blog post</h1>

    <form method="POST" action="/blogs">
        @csrf
        <input name="title" placeholder="title"/>
        @error("title")
            <p>{{ $message }}</p>
        @enderror
        <textarea name="body" placeholder="Text goes here..."></textarea>
        @error("body")
            <p>{{ $message }}</p>
        @enderror
        <p><strong>Select a category</strong></p>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select>
        @error("category_id")
            <p>{{ $message }}</p>
        @enderror

        <button>Publish</button>
    </form>
</x-layout>