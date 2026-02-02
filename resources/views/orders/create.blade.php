@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Buat Order</h1>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm">Order Number</label>
            <input name="order_number" class="w-full border rounded px-3 py-2" required />
        </div>
        <div class="mb-4">
            <label class="block text-sm">Total</label>
            <input name="total" type="number" step="0.01" class="w-full border rounded px-3 py-2" required />
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded"><x-button>Simpan</x-button></button>
    </form>
</div>
@endsection
