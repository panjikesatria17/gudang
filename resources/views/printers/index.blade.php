@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Printers</h1>
        <a href="{{ route('printers.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">Tambah Printer</a>
    </div>

    <div class="grid grid-cols-1 gap-4">
        @foreach($printers as $printer)
            <x-card>
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold">{{ $printer->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $printer->driver }} • {{ $printer->host ?? '-' }}:{{ $printer->port ?? '-' }}</p>
                    </div>
                    <div>
                        @if($printer->is_default)
                            <x-badge>Default</x-badge>
                        @endif
                        <a href="{{ route('printers.show', $printer) }}" class="text-sm text-blue-600 ml-2">Lihat</a>
                    </div>
                </div>
            </x-card>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $printers->links() }}
    </div>
</div>
@endsection
