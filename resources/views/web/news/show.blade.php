<x-layout.app>
    <x-page-header :title="$news->title" :subtitle="$news->published_at?->translatedFormat('d F Y')" />

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="rounded-2xl mb-8 w-full object-cover">

            @if ($news->author)
                <p class="text-sm text-gray-500 mb-6">Oleh {{ $news->author->name }}</p>
            @endif

            <div class="prose max-w-none text-gray-600 leading-relaxed whitespace-pre-line">{{ $news->content }}</div>

            <a href="{{ route('news.index') }}" class="inline-block mt-10 text-primary-600 font-semibold text-sm">
                &larr; Kembali ke daftar berita
            </a>
        </div>
    </section>
</x-layout.app>
