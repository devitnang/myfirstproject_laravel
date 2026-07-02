@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <h1 class="h3 mb-4">Edit Product</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                @include('products._form', ['product' => $product])

                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('products.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
@endsection
