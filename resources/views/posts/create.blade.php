<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div align="center">
        <h1>Create Posts</h1>
         <form action="{{route("posts.store")}}" method="post">
        @csrf
        <label for="fullname">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="title" required><br><br>
        <label for="Email">body</label>
       <textarea name="body"> {{ old('body') }}</textarea><br><br>
        <button type="submit">Save</button>
    </form>
    @if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif
    </div>
</body>
</html>