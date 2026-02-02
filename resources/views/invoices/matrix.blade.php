<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Invoice - Matrix</title>
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="bg-white font-sans">
    <div class="container mx-auto p-4 max-w-full">
        <h2 class="text-lg font-semibold mb-4">Invoice #{{ $invoice->invoice_number }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-xs table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2">No</th>
                        <th class="p-2">Item</th>
                        <th class="p-2">Qty</th>
                        <th class="p-2">Price</th>
                        <th class="p-2">Total</th>
                        <th class="p-2">Meta</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($invoice->items as $i => $item)
                    <tr class="border-t">
                        <td class="p-2">{{ $i+1 }}</td>
                        <td class="p-2">{{ $item->description }}</td>
                        <td class="p-2">{{ $item->qty }}</td>
                        <td class="p-2">{{ number_format($item->price,2) }}</td>
                        <td class="p-2">{{ number_format($item->total,2) }}</td>
                        <td class="p-2">{{ json_encode($invoice->meta ?? []) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
