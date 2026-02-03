@extends('layout')

@section('content')
<h3>Add Author</h3>
<form method="POST" action="{{ route('authors.store') }}">
@csrf
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<textarea name="bio" placeholder="Bio"></textarea>
<button>Save</button>
</form>
@endsection
