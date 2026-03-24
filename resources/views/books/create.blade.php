@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="mb-4"> Add New Book</h2>

                <form action="{{ route('books.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label"> Book Name </label>
                        <input type="text" name="book_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Author </label>
                        <input type="text" name="book_author" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Stock </label>
                        <input type="number" name="book_stock" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label"> Date</label>
                        <input type="date" name="book_date" class="form-control" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"> Save Book</button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection