<!-- Header -->
<header class="bg-white shadow-sm top-0 z-50">

    <!-- Top Bar -->
    <div class="bg-red-700 text-white py-2 text-sm">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="font-medium">
                    {{ toNepaliDate(now()->format('Y-m-d')) }}
                </span>
            </div>

            <!-- Login Button -->
            <a href="{{ route('login') }}"
                class="px-6 py-3 text-sm font-semibold border border-gray-300 rounded-3xl hover:bg-gray-50 transition-colors">
                Sign In
            </a>
        </div>
    </div>


    <!-- Main Header -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex items-center justify-between">

            <!-- Logo -->
            <div class="flex items-center gap-4">
                <div class="w-40 h-40  flex items-center justify-center">
                    <img src="{{ asset('image/logo.png') }}" alt="logo">
                </div>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8 text-base font-medium">
                <a href="{{ route('home') }}" class="hover:text-red-700 transition-colors">गृहपृष्ठ</a>
                @foreach ($categories as $category)
                    <a href="{{ route('category', $category->slug) }}"
                        class="hover:text-red-700 transition-colors">{{ $category->title }}</a>
                @endforeach
            </nav>

            <!-- Right Side -->
            <div class="flex items-center gap-4">
                <!-- Search Bar -->
                <div class="relative hidden sm:block">
                    <form action="{{ route('search') }}" method="GET" class="relative group">
                        <input type="search" id="search" name="q" placeholder="Search news..."
                            class="bg-gray-100 border border-gray-200 focus:border-red-700 w-80 pl-12 py-3 rounded-3xl text-sm focus:outline-none transition-all focus:bg-white focus:ring-1 focus:ring-red-200"
                            autocomplete="off">

                        <button type="submit"
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-700 transition-colors">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </button>
                    </form>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden border-t border-gray-100 bg-white">
                    <button id="mobile-btn"
                        class="w-full py-4 flex items-center justify-center gap-2 text-sm font-medium text-gray-700">
                        <i class="fa-solid fa-bars text-lg"></i>
                        <span>Menu</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Header Advertise -->

    @if ($header_advertise)
        <div class="container">
            <a href="{{ $header_advertise->redirect_url }}" target="_blank">
                <img class="w-full h-auto max-h-[400px] object-cover rounded-xl" src="{{ $header_advertise->image }}"
                    alt="header banner">
            </a>
        </div>
    @endif

</header>

<!-- Mobile Menu -->
<div id="mobile-menu" class="hidden md:hidden bg-white border-b shadow-sm">
    <nav class="flex flex-col px-6 py-8 gap-6 text-lg font-medium">
        <a href="{{ route('home') }}" class="py-2">गृहपृष्ठ</a>
        @foreach ($categories as $category)
            <a href="#" class="py-2">{{ $category->title }}</a>
        @endforeach
    </nav>
</div>

<script>
    // Mobile Menu Toggle
    document.getElementById('mobile-btn').addEventListener('click', () => {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
