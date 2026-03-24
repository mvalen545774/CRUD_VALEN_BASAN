@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="mb-4"> Edit Book</h2>

                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label"> Book Name</label>
                        <input type="text" name="book_name" class="form-control"
                        value="{{ $book->book_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Author</label>
                        <input type="text" name="book_author" class="form-control"
                        value="{{ $book->book_author }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Stock</label>
                        <input type="number" name="book_stock" class="form-control"
                        value="{{ $book->book_stock }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"> Date</label>
                        <input type="date" name="book_date" class="form-control"
                        value="{{ $book->book_date }}" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"> Update Book</button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection