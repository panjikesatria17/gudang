@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-xl">
    <h1 class="text-2xl font-bold mb-2">Printer: {{ $printer->name }}</h1>

    <x-card>
        <p>Driver: <strong>{{ $printer->driver }}</strong></p>
        <p>Host: <strong>{{ $printer->host ?? '-' }}:{{ $printer->port ?? '-' }}</strong></p>
        <p>Paper width: <strong>{{ $printer->paper_width }}mm</strong></p>
        <p>Default: <strong>{{ $printer->is_default ? 'Yes' : 'No' }}</strong></p>
    </x-card>

    <div class="mt-4">
        <a href="{{ route('printers.index') }}" class="text-sm text-blue-600">Kembali</a>
    </div>
</div>
@endsection
