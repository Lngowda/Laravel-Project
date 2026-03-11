@extends('layouts.deault')


@section('header')
    <h2>This is header</h2>
    
@endsection


@section('maincontent')
<h1>Home</h1>
<!-- <a href="{{ route("testpage") }}" >Go to page</a> -->

<main>
    <form action="{{route("form")}}" method="post">
        @csrf
        <label for="fullname">Full Name</label>
        <input type="text" name="fullname" id="fullname" placeholder="full name" required><br><br>
        <label for="Email">Email</label>
        <input type="text" name="Email" id="Email" placeholder="Email" required><br><br>
        <button type="submit">submit</button>
    </form>
</main>
 @endsection

@section('footer')

<!-- <img src="{{ asset('images/img2.jpg') }}" alt="" width="100"> -->

<h2>Footer</h2>
 @endsection
