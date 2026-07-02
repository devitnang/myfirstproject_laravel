@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <h1 class="h3 mb-4">Add Product</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                @include('products._form')

                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
