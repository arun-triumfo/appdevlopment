<aside class="w-64 bg-gray-800 text-white flex flex-col">
    <div class="p-4 border-b border-gray-700">
        <h1 class="text-xl font-bold">{{ config('app.name') }}</h1>
        <p class="text-sm text-gray-400">Admin Panel</p>
    </div>

    <nav class="flex-1 overflow-y-auto p-4">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    Dashboard
                </a>
            </li>

            <li class="pt-4">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Products</p>
            </li>
            <li>
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-box w-5 mr-3"></i>
                    Products
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-tags w-5 mr-3"></i>
                    Categories
                </a>
            </li>
            <li>
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.inventory.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-warehouse w-5 mr-3"></i>
                    Inventory
                </a>
            </li>

            <li class="pt-4">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Orders</p>
            </li>
            <li>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-shopping-cart w-5 mr-3"></i>
                    Orders
                </a>
            </li>
            <li>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.customers.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    Customers
                </a>
            </li>

            <li class="pt-4">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Marketing</p>
            </li>
            <li>
                <a href="{{ route('admin.coupons.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.coupons.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-ticket-alt w-5 mr-3"></i>
                    Coupons
                </a>
            </li>

            <li class="pt-4">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Content</p>
            </li>
            <li>
                <a href="{{ route('admin.pages.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.pages.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-file-alt w-5 mr-3"></i>
                    Pages
                </a>
            </li>

            @auth('web')
            @if(auth('web')->user()->isAdmin())
            <li class="pt-4">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase">Settings</p>
            </li>
            <li>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.settings.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-cog w-5 mr-3"></i>
                    Settings
                </a>
            </li>
            @endif
            @endauth
        </ul>
    </nav>

    @auth('web')
    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium">{{ auth('web')->user()->name }}</p>
                <p class="text-xs text-gray-400">{{ ucfirst(str_replace('_', ' ', auth('web')->user()->role)) }}</p>
            </div>
        </div>
    </div>
    @endauth
</aside>
