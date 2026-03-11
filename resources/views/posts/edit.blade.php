<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <h1>Edit Post</h1>
     <form action="{{route('posts.update',$posts->id)}}" method="post">
        @csrf
        <!-- Tells Laravel to treat this as a PUT Method -->
        @method('PUT') 
        <label for="fullname">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $posts->title) }}" placeholder="title" required><br><br>
        <label for="Email">body</label>
       <textarea name="body"> {{ old('body', $posts->body) }}</textarea><br><br>
        <button type="submit">Save</button>
        </form>

        @if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif
    
</body>
</html>