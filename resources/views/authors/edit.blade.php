@extends('layout')

@section('content')
<h3>Edit Author</h3>
<form method="POST" action="{{ route('authors.update',$author) }}">
@csrf @method('PUT')
<input name="name" value="{{ $author->name }}">
<input name="email" value="{{ $author->email }}">
<textarea name="bio">{{ $author->bio }}</textarea>
<button>Update</button>
</form>
@endsection
