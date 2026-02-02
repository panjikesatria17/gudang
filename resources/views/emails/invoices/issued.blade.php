<html>
<body>
    <h3>Invoice {{ $invoice->invoice_number }} telah diterbitkan</h3>
    <p>Jumlah: {{ number_format($invoice->total,2) }}</p>
    <p>Terima kasih.</p>
</body>
</html>
