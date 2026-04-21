<x-frontend-layout title="Home" description="Digital Patrika - Online News Portal in Nepal"
    keywords="digital patrika, nepali news, nepal news, online newspaper">

    <!-- Hero + Most Viewed Section -->
    <section class="py-10 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

                <!-- Main Latest News -->
                <div class="lg:col-span-8">
                    <a href="{{ route('article', $latest->id) }}"
                        class="group block overflow-hidden rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-300">
                        <img class="w-full aspect-video object-cover"
                            src="{{ asset($latest->image ?? 'images/default.jpg') }}" alt="{{ $latest->title }}">
                        <div class="p-6 md:p-8 bg-white">
                            <h1
                                class="text-2xl md:text-3xl lg:text-4xl font-bold leading-tight group-hover:text-red-700 transition-colors">
                                {{ $latest->title }}
                            </h1>
                            <div class="line-clamp-3 mt-5 text-gray-600 text-base md:text-lg">
                                {!! $latest->description !!}
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Most Viewed Sidebar -->
                <div class="lg:col-span-4">
                    <h2 class="text-xl md:text-2xl font-bold text-red-700 mb-6 flex items-center gap-3">
                        <span class="inline-block w-4 h-4 bg-red-700 rounded-full"></span>
                        MOST VIEWED
                    </h2>
                    <div class="space-y-6">
                        @foreach ($most_views as $most)
                            <a href="{{ route('article', $most->id) }}"
                                class="group flex gap-4 bg-white p-4 rounded-2xl hover:bg-gray-50 transition-all">
                                <img class="w-28 h-20 md:w-32 md:h-24 object-cover rounded-xl flex-shrink-0"
                                    src="{{ asset($most->image) }}" alt="{{ $most->title }}">
                                <div class="flex-1">
                                    <h3
                                        class="font-semibold text-base md:text-lg line-clamp-2 group-hover:text-red-700 transition-colors">
                                        {{ $most->title }}
                                    </h3>
                                    <div class="line-clamp-2 text-sm text-gray-600 mt-2">
                                        {!! $most->description !!}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Categories & Articles Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-16">

            @foreach ($categories as $category)
                @if (count($category->articles) > 0)
                    <div>

                        <!-- Category Title -->
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 border-l-4 border-red-700 pl-4 mb-8">
                            {{ $category->title }}
                        </h2>

                        <!-- Articles Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($category->articles as $article)
                                <a href="{{ route('article', $article->id) }}"
                                    class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                                    <img class="w-full h-52 object-cover" src="{{ asset($article->image) }}"
                                        alt="{{ $article->title }}">
                                    <div class="p-6">
                                        <h3
                                            class="font-semibold text-lg leading-tight line-clamp-2 group-hover:text-red-700 transition-colors">
                                            {{ $article->title }}
                                        </h3>
                                        <div class="line-clamp-2 text-sm text-gray-600 mt-3">
                                            {!! $article->description !!}
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <!-- Redesigned Advertisement - Simple Image Only (Full Width) -->
                        @if ($home_advertises->count() > 0)
                            <div class="mt-12 space-y-8">
                                @foreach ($home_advertises as $ad)
                                    <div class="max-w-7xl mx-auto px-4 sm:px-6">
                                        <a href="{{ $ad->redirect_url }}" target="_blank" class="block group">
                                            <div
                                                class="relative overflow-hidden rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-300">
                                                <img class="w-full h-auto max-h-[420px] object-cover"
                                                    src="{{ asset($ad->image) }}" alt="Advertisement">

                                                <!-- Optional subtle overlay for better look -->
                                                <div
                                                    class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endif
            @endforeach

        </div>
    </section>

</x-frontend-layout>
