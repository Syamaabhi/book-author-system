@extends('layout')

@section('content')
<h3>Add Book</h3>
<form method="POST" action="{{ route('books.store') }}">
@csrf
<select name="author_id">
@foreach($authors as $author)
<option value="{{ $author->id }}">{{ $author->name }}</option>
@endforeach
</select>
<input name="title" placeholder="Title">
<input name="published_year" placeholder="Year">
<textarea name="description" placeholder="Description"></textarea>
<button>Save</button>
</form>
@endsection
