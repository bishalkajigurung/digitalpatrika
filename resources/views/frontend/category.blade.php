<x-frontend-layout
    title="{{ $category->title ?? 'Category' }}"
    :description="$category->meta_description"
    :keywords="$category->meta_keywords">

    <section class="py-10 md:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <!-- Category Title -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-10 border-l-4 border-red-700 pl-5">
                {{ $category->title }}
            </h1>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Main Articles Area -->
                <div class="lg:col-span-8">

                    @if ($category->articles->isNotEmpty())

                        @foreach ($category->articles as $article)
                            <div class="mb-8 last:mb-0">
                                <a href="{{ route('article', $article->id) }}"
                                   class="group grid grid-cols-1 md:grid-cols-3 gap-6  bg-gray-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 p-3">

                                    <!-- Article Image -->
                                    <div class="md:col-span-1">
                                        <img
                                            class="w-full h-52 md:h-full object-cover rounded-2xl"
                                            src="{{ asset($article->image) }}"
                                            alt="{{ $article->title }}">
                                    </div>

                                    <!-- Article Content -->
                                    <div class="md:col-span-2 p-4 md:p-2 flex flex-col justify-center">
                                        <h3 class="font-semibold text-xl leading-tight line-clamp-2 group-hover:text-red-700 transition-colors">
                                            {{ $article->title }}
                                        </h3>

                                        <div class="line-clamp-3 text-gray-600 mt-4 text-[15.5px]">
                                            {!! $article->description !!}
                                        </div>

                                        <div class="flex items-center gap-4 text-sm text-gray-500 mt-6">
                                            <span>
                                                {{ toNepaliDate($article->created_at->format('Y-m-d')) }}
                                            </span>
                                            <span class="text-red-700">•</span>
                                            <span>
                                                Viewed: {{ $article->views }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach

                    @else
                        <p class="text-gray-500 text-center py-20">No articles available in this category yet.</p>
                    @endif

                </div>

                <!-- Sidebar - Advertisement  -->
                <div class="lg:col-span-4">
                    <div class="sticky top-8 space-y-10">

                        @if ($other_advertises->count() > 0)
                            @foreach ($other_advertises as $ad)
                                <div class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all">

                                    <!-- Text Section -->
                                    <div class="p-7 md:p-8">
                                        <div class="uppercase tracking-widest text-xs font-medium text-gray-500 mb-3">
                                            ADVERTISEMENT
                                        </div>

                                        <h3 class="text-2xl font-bold text-gray-900 leading-tight">
                                            {{ $ad->title ?? 'Increase Comfort with Energy-Efficient Solutions' }}
                                        </h3>

                                        <p class="mt-4 text-gray-600 text-[17px] leading-relaxed">
                                            {{ $ad->description ?? 'Get premium quality products at the best price. Contact us today for a free estimate.' }}
                                        </p>

                                        <a href="{{ $ad->redirect_url }}"
                                           target="_blank"
                                           class="mt-7 inline-flex items-center justify-center w-full bg-red-700 hover:bg-red-800 text-white font-semibold py-4 rounded-2xl transition-all">
                                            FREE ESTIMATE →
                                        </a>
                                    </div>

                                    <!-- Image Section -->
                                    <div>
                                        <img
                                            class="w-full h-auto object-cover"
                                            src="{{ asset($ad->image) }}"
                                            alt="Advertisement">
                                    </div>

                                </div>
                            @endforeach
                        @else
                            <!-- Optional: Empty state -->
                            <div class="bg-white border border-dashed border-gray-300 rounded-3xl p-8 text-center text-gray-400">
                                Advertisement space
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

</x-frontend-layout>
