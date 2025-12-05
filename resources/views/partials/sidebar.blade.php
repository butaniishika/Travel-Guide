<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<div class="w-64 bg-gray-900 min-h-screen text-gray-100 flex flex-col">

    <!-- Logo / Header -->
    <div class="p-6 flex items-center justify-center border-b border-gray-700 mb-6">
        <h2 class="text-2xl font-bold text-white">Admin Panel</h2>
    </div>

    <!-- Menu -->
    <nav class="flex-1 p-4 space-y-3">
        @php
        $menuItems = [
            ['name'=>'Dashboard','route'=>'admin.dashboard','icon'=>'dashboard'],
            ['name'=>'Blogs','route'=>'admin.blogs.index','icon'=>'article'],
            ['name'=>'Categories','route'=>'admin.categories.index','icon'=>'category'],
            ['name'=>'Destinations','route'=>'admin.destinations.index','icon'=>'place'],
            ['name'=>'Hotels','route'=>'admin.hotels.index','icon'=>'hotel'],
            ['name'=>'Testimonials','route'=>'admin.testimonials.index','icon'=>'chat'],
            ['name'=>'Users','route'=>'admin.users.index','icon'=>'people'], // Added Users
        ];
        @endphp


        @foreach($menuItems as $item)
            <a href="{{ route($item['route']) }}" 
               class="flex items-center px-4 py-3 rounded hover:bg-gray-800 transition-colors
                      @if(request()->routeIs($item['route'] . '*')) bg-gray-800 @endif">
                <span class="material-icons mr-3">{{ $item['icon'] }}</span>
                {{ $item['name'] }}
            </a>
        @endforeach

        <a href="{{ route('home') }}" 
           class="flex items-center px-4 py-3 mt-6 rounded bg-blue-600 hover:bg-blue-500 transition-colors">
            <span class="material-icons mr-3">visibility</span>
            View Frontend
        </a>
    </nav>

    <!-- Footer / Logout -->
    <div class="p-4 border-t border-gray-700 mt-auto">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 bg-red-600 rounded hover:bg-red-500 transition-colors">
                <span class="material-icons mr-3">logout</span>
                Logout
            </button>
        </form>
    </div>
</div>
