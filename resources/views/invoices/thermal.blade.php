<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Invoice - Thermal</title>
    <style>
        body { font-family: monospace; font-size: 12px; color:#000; width:58mm; }
        .center { text-align:center }
        hr { border: none; border-top: 1px solid #000; margin:6px 0; }
        .right { text-align: right }
    </style>
</head>
<body>
    <div class="center">
        <strong>{{ $invoice->tenant->company_name ?? 'Company' }}</strong>
        <div>Invoice #{{ $invoice->invoice_number }}</div>
    </div>
    <hr />
    @foreach($invoice->items as $item)
        <div>{{ str_pad($item->description, 20) }} {{ str_pad($item->qty, 3, ' ', STR_PAD_LEFT) }} x {{ number_format($item->price,2) }}</div>
    @endforeach
    <hr />
    <div class="right">Total: {{ number_format($invoice->total,2) }}</div>
    <div class="center">-- Terima Kasih --</div>
</body>
</html>
