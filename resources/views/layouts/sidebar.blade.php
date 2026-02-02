<aside class="w-64 bg-white shadow h-screen p-4">
    <div class="mb-6">
        <h3 class="font-bold">Gudang SaaS</h3>
    </div>

    <nav class="space-y-2">
        @auth
            @if(auth()->user()->hasRole(config('roles.tenant.admin_cabang')))
                <a href="#" class="block p-2 rounded hover:bg-gray-100">Buat Order</a>
            @endif

            @if(auth()->user()->hasRole(config('roles.tenant.finance')))
                <a href="#" class="block p-2 rounded hover:bg-gray-100">Invoice</a>
            @endif

            @if(auth()->user()->hasRole(config('roles.tenant.purchasing')))
                <a href="#" class="block p-2 rounded hover:bg-gray-100">Purchasing</a>
            @endif

            @if(auth()->user()->hasRole(config('roles.tenant.gudang')))
                <a href="#" class="block p-2 rounded hover:bg-gray-100">Gudang</a>
            @endif

            @if(auth()->user()->hasRole(config('roles.platform.platform_admin')))
                <a href="#" class="block p-2 rounded hover:bg-gray-100">Platform</a>
            @endif
        @endauth

        @guest
            <a href="#" class="block p-2 rounded hover:bg-gray-100">Login</a>
        @endguest
    </nav>
</aside>
