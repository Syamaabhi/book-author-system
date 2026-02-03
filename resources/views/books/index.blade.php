@extends('layout')

@section('content')
<a href="{{ route('books.create') }}">➕ Add Book</a>

<table class="table-auto w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">ID</th>
            <th class="border px-4 py-2">Title</th>
            <th class="border px-4 py-2">Description</th>
            <th class="border px-4 py-2">Year</th>
            <th class="border px-4 py-2">Author</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td class="border px-4 py-2">{{ $book->id }}</td>
            <td class="border px-4 py-2">{{ $book->title }}</td>
            <td class="border px-4 py-2">{{ $book->description }}</td>
            <td class="border px-4 py-2">{{ $book->year }}</td>
            <td class="border px-4 py-2">{{ $book->author->name }}</td>
            <td class="border px-4 py-2">
                <a href="{{ route('books.edit', $book->id) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
