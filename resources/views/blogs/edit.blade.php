<x-layout>
<x-slot:title>Edit blog</x-slot:title>
<h1>Edit blog</h1>

    <form method="POST" action="/blogs/{{ $blog->id }}">
        @method('PUT')
        @csrf
        <label>
            Edit the title:
            <input name="title" value="{{ $blog->title }}">
        </label>
        @error("title")
            <p>{{ $message }}</p>
        @enderror
        <label>
            <textarea name="body">{{ $blog->body }}</textarea>
        </label>
        @error("body")
            <p>{{ $message }}</p>
        @enderror
        <label>
            <select name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ $blog->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->title }}
                    </option>
                @endforeach
            </select>
        </label>
        @error("category_id")
            <p>{{ $message }}</p>
        @enderror
        <button class="edit-btn">Update</button>
    </form>
</x-layout>