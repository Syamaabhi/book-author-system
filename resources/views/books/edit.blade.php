@extends('layout')

@section('content')
<h3>Edit Book</h3>
<form method="POST" action="{{ route('books.update',$book) }}">
@csrf @method('PUT')
<input name="title" value="{{ $book->title }}">
<input name="published_year" value="{{ $book->published_year }}">
<textarea name="description">{{ $book->description }}</textarea>
<button>Update</button>
</form>
@endsection
