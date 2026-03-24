@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2> All Books </h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Add New Book</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover mb-0">
            <thead style="background-color: #000; color: white;">
                <tr>
                    <th>ID</th>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Stock</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{  $book->book_name}}</td>
                    <td>{{ $book->book_author }}</td>
                    <td>{{ $book->book_stock }}</td>
                    <td>{{ $book->book_date }}</td>
                    <td>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                            onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No books found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection