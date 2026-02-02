@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-xl">
    <h1 class="text-2xl font-bold mb-4">Tambah Printer</h1>

    <form method="POST" action="{{ route('printers.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm">Nama Printer</label>
            <input name="name" class="w-full border rounded px-3 py-2" required />
        </div>
        <div class="mb-4">
            <label class="block text-sm">Driver</label>
            <select name="driver" class="w-full border rounded px-3 py-2">
                <option value="escpos">ESC/POS</option>
                <option value="raw">Raw/Socket</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm">Host (IP)</label>
            <input name="host" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="block text-sm">Port</label>
            <input name="port" class="w-full border rounded px-3 py-2" />
        </div>
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_default" value="1" class="mr-2" /> Set default printer
            </label>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
    </form>
</div>
@endsection
