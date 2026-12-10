<x-layouts.app title="{{ $news->title }}">
    <article class="py-32">
        <div class="w-full max-w-4xl mx-auto px-6">
            <a class="link" href="{{ route('news.index') }}">
                <x-lucide-chevron-left class="size-4" />
                お知らせ一覧へ戻る
            </a>

            <header class="mt-8">
                @if ($news->categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach ($news->categories as $category)
                            <span class="rounded-full bg-orange-400 px-3 py-1 text-sm font-bold text-white">
                                {{ $category->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <time datetime="{{ $news->published_at->toIso8601String() }}" class="mt-6 block font-display text-sm">
                    {{ $news->published_at->format('Y-m-d') }}
                </time>
                <h1 class="mt-4 text-4xl md:text-5xl font-serif font-semibold leading-tight">{{ $news->title }}</h1>

                @if ($news->excerpt)
                    <p class="mt-6 text-lg leading-relaxed text-gray-600">{{ $news->excerpt }}</p>
                @endif
            </header>

            @if ($news->featured_image)
                <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}" class="mt-10 w-full max-h-140 rounded-3xl object-cover">
            @endif

            @if ($news->content)
                <div class="prose prose-lg mt-10 max-w-none prose-headings:font-serif prose-a:text-brand-orange prose-img:rounded-2xl">
                    {!! $news->content !!}
                </div>
            @endif
        </div>
    </article>
</x-layouts.app>
