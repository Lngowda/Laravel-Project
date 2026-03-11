<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post</title>
</head>

<body>
    <h2>Posts</h2>
    <a href="{{ route('posts.create') }}">Create New Post</a>
    <div align="center">
        @foreach($posts as $post)
            <div>
                <h2>{{ $post->title }}</h2>
                <p> {{ $post->body }} </p>
                <a href="{{ route('posts.edit',$post->id) }}">Edit</a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('are you sure you wana delete')">Delete</button>
                </form>
            </div>
        @endforeach
    </div>

</body>

</html>