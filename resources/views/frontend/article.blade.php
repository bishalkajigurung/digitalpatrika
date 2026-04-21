<x-frontend-layout
    title="{{ $article->title ?? 'Article' }}"
    :description="$article->meta_description"
    :keywords="$article->meta_keywords"
    :image="$article->image">

    <section class="py-10 md:py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Main Article Content -->
                <div class="lg:col-span-8">

                    <!-- Meta Information -->
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-gray-500 mb-6">
                        <span>
                            Published: {{ toNepaliDate($article->created_at->format('Y-m-d')) }}
                        </span>
                        <span class="text-red-700">•</span>
                        <span>
                            Views: {{ $article->views }}
                        </span>
                        <span class="text-red-700">•</span>
                        <span>
                            By: {{ $article->author ?? 'Digital Patrika' }}
                        </span>
                    </div>

                    <!-- Article Image -->
                    <div class="mb-8">
                        <img
                            class="w-full rounded-3xl shadow-sm object-cover"
                            src="{{ asset($article->image) }}"
                            alt="{{ $article->title }}">
                    </div>

                    <!-- Article Title -->
                    <h1 class="text-3xl md:text-4xl font-bold leading-tight text-gray-900 mb-8">
                        {{ $article->title }}
                    </h1>

                    <!-- Article Content -->
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! $article->description !!}
                    </div>

                </div>

                <!-- Sidebar - Advertisement (Text on Top + Image Below) -->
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
                                            {{ $ad->description ?? 'Get premium quality at the best price. Contact us today for a free estimate and consultation.' }}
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
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

</x-frontend-layout>
