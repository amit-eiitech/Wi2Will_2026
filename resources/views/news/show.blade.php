<x-layouts.app title="{{ $news->title }}">
    <article class="min-h-screen py-20 md:py-32 bg-orange-50">
        <div class="w-full max-w-4xl mx-auto px-6">
            <nav class="mb-10 flex w-full cursor-pointer flex-wrap items-center gap-2 rounded-lg bg-orange-50 px-4 py-3 text-sm text-gray-500" aria-label="パンくずリスト">
                <a href="{{ route('home') }}" class="transition-colors hover:text-orange-dark">ホーム</a>
                <x-lucide-chevron-right class="size-4" aria-hidden="true" />
                <a href="{{ route('news.index') }}" class="transition-colors hover:text-orange-dark">お知らせ</a>
                <x-lucide-chevron-right class="size-4" aria-hidden="true" />
                <span class="min-w-0 truncate text-gray-700" aria-current="page">{{ $news->title }}</span>
            </nav>

            <header class="border-b border-orange-warm/40 pb-12 md:pb-16">
                @if ($news->categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach ($news->categories as $category)
                            <span class="rounded-lg bg-brand-yellow px-6 py-2 font-bold">
                                {{ $category->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <time datetime="{{ $news->published_at->toIso8601String() }}" class="mt-8 block text-lg text-orange-dark">
                    {{ $news->published_at->format('Y 年 m 月 d 日') }}
                </time>
                <h1 class="mt-5 text-3xl font-bold leading-tight md:text-5xl">{{ $news->title }}</h1>

                {{-- @if ($news->excerpt)
                    <p class="mt-8 max-w-3xl text-lg leading-relaxed text-gray-600 md:text-xl">{{ $news->excerpt }}</p>
                @endif --}}
            </header>

            <div class="mx-auto max-w-4xl pt-12 md:pt-16">
                @if ($news->featured_image)
                    <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}" class="mb-10 w-full max-h-140 rounded-3xl object-cover md:mb-14">
                @endif

                @if ($news->content)
                    <div class="prose prose-lg max-w-none leading-loose prose-a:text-brand-orange prose-img:rounded-2xl">
                        {!! $news->content !!}
                    </div>
                @endif
            </div>
        </div>
    </article>
</x-layouts.app>
