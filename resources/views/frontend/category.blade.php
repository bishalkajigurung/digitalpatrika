<x-frontend-layout title="{{ $category->title ?? 'Category' }}">
    <div class="max-w-7xl mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">
            {{ $category->title }}
        </h1>

        <p class="text-gray-600">
            Category page for <strong>{{ $category->title }}</strong>
        </p>

        <!-- You can later add articles of this category here -->
    </div>
</x-frontend-layout>
