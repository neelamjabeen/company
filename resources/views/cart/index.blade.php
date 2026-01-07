@extends('layouts.app')
@section('content')
<h2 class="mb-4" style="color:#009878;font-family:'Segoe Script',cursive,sans-serif;">Your Cart</h2>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(count($cart) > 0)
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($cart as $key => $item)
                <tr>
                    <td>
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" width="60" class="me-2 rounded">
                        @endif
                        {{ $item['name'] }}
                    </td>
                    <td>{{ $item['size'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>${{ $item['price'] }}</td>
                    <td>${{ $item['price'] * $item['quantity'] }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $key) }}">
                            @csrf
                            <button class="btn btn-danger btn-sm">Remove</button>
                        </form>
                    </td>
                </tr>
                @php $grandTotal += $item['price'] * $item['quantity']; @endphp
            @endforeach
        </tbody>
    </table>
    <div class="text-end">
        <h4 class="text-success">Grand Total: ${{ $grandTotal }}</h4>
        <a href="#" class="btn btn-emerald">Proceed to Checkout</a>
    </div>
@else
    <div class="alert alert-info">Your cart is empty.</div>
@endif
<a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Continue Shopping</a>
@endsection
