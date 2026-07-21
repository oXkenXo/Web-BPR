<section class="bg-primary-700 text-white py-14 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl md:text-4xl font-extrabold">{{ $title }}</h1>
        @isset($subtitle)
            <p class="mt-2 text-gray-200 max-w-2xl">{{ $subtitle }}</p>
        @endisset
    </div>
</section>
