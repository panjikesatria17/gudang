@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Orders</h1>
        <a href="{{ route('orders.create') }}" class="inline-block"><x-button>Buat Order</x-button></a>
    <x-table>
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Order</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-right">Total</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-t">
                <td class="p-2">{{ $order->order_number }}<div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div></td>
                <td class="p-2"><x-badge>{{ $order->status }}</x-badge></td>
                <td class="p-2 text-right">{{ number_format($order->total,2) }}</td>
                <td class="p-2 text-center"><a href="{{ route('orders.show', $order) }}" class="text-sm text-blue-600">Lihat</a></td>
            </tr>
            @endforeach
        </tbody>
    </x-table>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
