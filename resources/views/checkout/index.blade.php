@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="bg-white rounded-xl shadow-md p-8">
        <!-- Order Summary -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
            <div class="space-y-3">
                @foreach($cart->items as $item)
                <div class="flex justify-between text-gray-700">
                    <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                    <span class="font-semibold">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                </div>
                @endforeach
            </div>

            @php
                $total = $cart->items->sum(function($item) {
                    return $item->product->price * $item->quantity;
                });
            @endphp

            <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between text-xl font-bold text-gray-900">
                <span>Total</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>

        <!-- Checkout Form -->
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Shipping Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="address" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                        <input type="text" name="city" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Postal Code</label>
                        <input type="text" name="postal_code" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
                <div class="space-y-3">
                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="radio" name="payment_method" value="cod" checked class="mr-3">
                        <div>
                            <div class="font-semibold text-gray-900">Cash on Delivery</div>
                            <div class="text-sm text-gray-600">Pay when you receive your order</div>
                        </div>
                    </label>
                    <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 opacity-50">
                        <input type="radio" name="payment_method" value="card" disabled class="mr-3">
                        <div>
                            <div class="font-semibold text-gray-900">Credit/Debit Card</div>
                            <div class="text-sm text-gray-600">Coming soon</div>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold text-lg shadow-lg">
                Place Order
            </button>
        </form>
    </div>
</div>
@endsection
