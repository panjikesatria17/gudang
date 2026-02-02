<div x-data="{open: false}" x-show="open" x-cloak class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white rounded shadow p-4 max-w-lg w-full">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-semibold">{{ $title ?? '' }}</h3>
            <button @click="open = false" class="text-gray-600">&times;</button>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
