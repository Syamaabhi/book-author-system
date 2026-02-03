@extends('layout')

@section('content')
<a href="{{ route('authors.create') }}">➕ Add Author</a>

<table>
<tr><th>Name</th><th>Email</th><th>Action</th></tr>
@foreach($authors as $author)
<tr>
<td>{{ $author->name }}</td>
<td>{{ $author->email }}</td>
<td>
<a href="{{ route('authors.edit',$author) }}">Edit</a>
<form method="POST" action="{{ route('authors.destroy',$author) }}" style="display:inline">
@csrf @method('DELETE')
<button>Delete</button>
</form>
</td>
</tr>
@endforeach
</table>
@endsection
