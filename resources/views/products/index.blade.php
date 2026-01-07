@extends('layouts.app')
@section('content')
<h2 class="mb-4" style="color:#009878;font-family:'Segoe Script',cursive,sans-serif;">Emerald Collection</h2>
<div class="mb-4">
    <form method="GET" action="" class="row g-2">
        <div class="col-md-3">
            <select class="form-select" name="category">
                <option value="">All Categories</option>
                <option value="Stitched">Stitched</option>
                <option value="Unstitched">Unstitched</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="type">
                <option value="">All Types</option>
                <option value="3 Piece">3 Piece</option>
                <option value="2 Piece">2 Piece</option>
                <option value="Shirt Piece">Shirt Piece</option>
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control" name="search" placeholder="Search for products...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-emerald w-100" type="submit">Search</button>
        </div>
    </form>
</div>
<div class="row">
    @forelse($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0" style="border-radius:1.5rem;">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="border-radius:1.5rem 1.5rem 0 0;">
                @else
                    <img src="https://via.placeholder.com/350x200/009878/ffffff?text=Emerald+Brand" class="card-img-top" alt="No Image" style="border-radius:1.5rem 1.5rem 0 0;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="mb-1"><span class="badge bg-success">{{ $product->category }}</span> <span class="badge bg-secondary">{{ $product->type }}</span></p>
                    <p class="card-text">PKR {{ number_format($product->price) }}</p>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-emerald">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning">No products found.</div>
        </div>
    @endforelse
</div>
@endsection