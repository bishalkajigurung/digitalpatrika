<!-- Header -->
<header class="bg-white shadow-sm sticky top-0 z-50">

    <!-- Top Bar -->
    <div class="bg-red-700 text-white py-2 text-sm">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="font-medium">
                    {{ toNepaliDate(now()->format('Y-m-d')) }}
                </span>
            </div>

            <!-- Login Button -->
            <a href="{{route('login')}}"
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
                <a href="#" class="hover:text-red-700 transition-colors">गृहपृष्ठ</a>
                <a href="#" class="hover:text-red-700 transition-colors">समाचार</a>
                <a href="#" class="hover:text-red-700 transition-colors">मनोरञ्जन</a>
                <a href="#" class="hover:text-red-700 transition-colors">खेलकुद</a>
                <a href="#" class="hover:text-red-700 transition-colors">विचार</a>
                <a href="#" class="hover:text-red-700 transition-colors">शिक्षा</a>
                <a href="#" class="hover:text-red-700 transition-colors">स्वास्थ्य</a>
                <a href="#" class="hover:text-red-700 transition-colors">अर्थतन्त्र</a>
            </nav>

            <!-- Right Side -->
            <div class="flex items-center gap-4">
                <!-- Search Bar -->
                <div class="relative hidden sm:block">
                    <input type="text" placeholder="Search news..."
                        class="bg-gray-100 border border-gray-200 focus:border-red-500 w-80 pl-12 py-3 rounded-3xl text-sm focus:outline-none transition-all">
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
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

</header>

<!-- Mobile Menu -->
<div id="mobile-menu" class="hidden md:hidden bg-white border-b shadow-sm">
    <nav class="flex flex-col px-6 py-8 gap-6 text-lg font-medium">
        <a href="#" class="py-2">गृहपृष्ठ</a>
        <a href="#" class="py-2">समाचार</a>
        <a href="#" class="py-2">मनोरञ्जन</a>
        <a href="#" class="py-2">खेलकुद</a>
        <a href="#" class="py-2">विचार</a>
        <a href="#" class="py-2">शिक्षा</a>
        <a href="#" class="py-2">स्वास्थ्य</a>
        <a href="#" class="py-2">अर्थतन्त्र</a>
    </nav>
</div>

<script>
    // Mobile Menu Toggle
    document.getElementById('mobile-btn').addEventListener('click', () => {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
