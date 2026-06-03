<x-layout>
<x-slot:title>
    {{ $blog->title }}
</x-slot:title>
    <h1>{{ $blog->title }}</h1>
    <p><strong>Category:</strong> {{ $blog->category->title }}</p>
    <p>{{ $blog->body }}</p>
    <p><a href="/blogs/{{ $blog->id }}/edit">Reģidēt</a></p>
    <form action="/blogs/{{ $blog->id }}" method="POST">
        @method("DELETE")
        @csrf
        <button>Dzēst</button>
    </form>
    <h2>Comments:</h2>
    <form method="POST" action="/blogs/{{ $blog->id }}/comments">
    @csrf
    
    <label for="username">Username:</label>
    <input name="username" id="username" value="{{ old('username') }}">
    @error("username")
        <p>{{ $message }}</p>
    @enderror

    <textarea name="body" placeholder="Write something here...">{{ old('body') }}</textarea>
    @error("body")
        <p>{{ $message }}</p>
    @enderror

    <button type="submit">Publish</button>
</form>

@foreach($blog->comments as $comment)
    <strong>{{ $comment->username }}</strong> 
    <small>• {{ $comment->created_at->format('Y-m-d H:i') }}</small>
    <p>{{ $comment->body }}</p>
@endforeach
</x-layout>