@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $product->name }}</h1>
        <div>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-link">Back to list</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $product->description ?: '—' }}</dd>

                <dt class="col-sm-3">Price</dt>
                <dd class="col-sm-9">${{ number_format($product->price, 2) }}</dd>

                <dt class="col-sm-3">Stock</dt>
                <dd class="col-sm-9">{{ $product->stock }}</dd>

                <dt class="col-sm-3">Created</dt>
                <dd class="col-sm-9">{{ $product->created_at->format('M d, Y H:i') }}</dd>
            </dl>
        </div>
    </div>
@endsection
