@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded shadow" alt="{{ $product->name }}" style="border:4px solid #009878;">
        @else
            <img src="https://via.placeholder.com/400x400/009878/ffffff?text=Emerald+Brand" class="img-fluid rounded shadow" alt="No Image" style="border:4px solid #009878;">
        @endif
    </div>
    <div class="col-md-6">
        <h2 style="color:#009878;font-family:'Segoe Script',cursive,sans-serif;">{{ $product->name }}</h2>
        <p class="mb-1"><span class="badge bg-success">{{ $product->category }}</span> <span class="badge bg-secondary">{{ $product->type }}</span></p>
        <h4 class="text-success">PKR {{ number_format($product->price) }}</h4>
        <p>{{ $product->description }}</p>
        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <div class="mb-3">
                <label for="size" class="form-label">Size</label>
                <select id="size" name="size" class="form-select w-50">
                    <option>Small</option>
                    <option>Medium</option>
                    <option>Large</option>
                    <option>XL</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="form-control w-25" value="1" min="1">
            </div>
            <button type="submit" class="btn btn-emerald">Add to Cart</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Back to Products</a>
        </form>
    </div>
</div>
@endsection