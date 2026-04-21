<x-frontend-layout>
    <section class="py-10 bg-gray-50">
        <div class="container grid grid-cols-3 gap-8">

            <!-- Main Search Results -->
            <div class="md:col-span-2">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">
                    Search Result for "{{ $request->q ?? '' }}"
                </h1>

                @foreach ($articles as $article)
                    <div class="mb-6">
                        <a href="{{ route('article', $article->id) }}"
                            class="grid grid-cols-3 group items-center gap-2 bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300">

                            <img class="w-full h-[160px] sm:h-52 object-cover" src="{{ asset($article->image) }}"
                                alt="{{ $article->title }}">

                            <div class="p-5">
                                <h3
                                    class="font-semibold text-lg leading-tight line-clamp-2 group-hover:text-red-700 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <div class="line-clamp-2 text-sm text-gray-600 mt-3">
                                    {!! $article->description !!}
                                </div>
                                <div class="text-sm mt-2 text-gray-500">
                                    Published Date: {{ toNepaliDate($article->created_at->format('Y-m-d')) }} |
                                    Viewed By: {{ $article->views }}
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Sidebar Advertisements -->
            <div class="space-y-4">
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
    </section>
</x-frontend-layout>
