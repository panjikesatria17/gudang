<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Invoice - Standard</title>
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <div class="container mx-auto p-6 max-w-4xl bg-white shadow rounded">
        <header class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">{{ $invoice->tenant->company_name ?? 'Company' }}</h1>
                <p class="text-sm text-gray-500">Invoice #{{ $invoice->invoice_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm">Due: {{ optional($invoice->due_date)->format('Y-m-d') }}</p>
                <p class="text-lg font-semibold">Total: {{ number_format($invoice->total,2) }}</p>
            </div>
        </header>

        <table class="w-full table-auto mb-4">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-2">Item</th>
                    <th class="p-2">Qty</th>
                    <th class="p-2">Price</th>
                    <th class="p-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item->description }}</td>
                    <td class="p-2">{{ $item->qty }}</td>
                    <td class="p-2">{{ number_format($item->price,2) }}</td>
                    <td class="p-2">{{ number_format($item->total,2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="flex justify-end">
            <div class="bg-gray-50 p-4 rounded shadow">
                <p class="text-sm text-gray-500">Subtotal</p>
                <p class="text-xl font-bold">{{ number_format($invoice->total,2) }}</p>
            </div>
        </div>

        <div class="mt-4 flex justify-end space-x-2">
            <form method="POST" action="{{ route('invoice.print', $invoice) }}">
                @csrf
                <button type="submit" class="inline-block"><x-button>Print Now</x-button></button>
            </form>
            <a href="{{ route('invoice.pdf', $invoice) }}" class="inline-block"><x-button>Download PDF</x-button></a>
        </div>
    </div>
</body>
</html>
