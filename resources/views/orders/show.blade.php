@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-2xl">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Order {{ $order->order_number }}</h1>
        <x-badge>{{ $order->status }}</x-badge>
    </div>

    <div class="mt-4 bg-white p-4 rounded shadow">
        <p>Total: <strong>{{ number_format($order->total,2) }}</strong></p>
        <hr class="my-2" />
        <h4 class="font-semibold">Items</h4>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->description }} — {{ $item->qty }} x {{ number_format($item->price,2) }} = {{ number_format($item->total,2) }}</li>
            @endforeach
        </ul>
    </div>

    <div class="mt-4">
        <h4 class="font-semibold mb-2">Actions</h4>
        <div class="space-x-2">
            @foreach(App\Models\Order::$allowedTransitions[$order->status] ?? [] as $possible)
                <button x-data @click="if(confirm('Transition to {{ $possible }}?')){fetch('{{ route('orders.transition', $order) }}', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'}, body: JSON.stringify({to:'{{ $possible }}'})}).then(()=> location.reload()) }" class="px-3 py-2 bg-blue-600 text-white rounded text-sm"><x-button>{{ $possible }}</x-button></button>
            @endforeach
        </div>
    </div>
</div>
@endsection
