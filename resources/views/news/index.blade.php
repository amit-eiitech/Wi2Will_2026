<x-layouts.app title="お知らせ">
    <section class="py-32 bg-orange-50">
        <div class="w-full max-w-5xl mx-auto px-6">
            <div class="flex justify-center">
                <div>
                    <div class="eyebrow">NEWS & TOPICS</div>
                    <h1 class="h2 letter-reveal">お知らせ</h1>
                </div>
            </div>

            <div class="mt-12 reveal-up-stagger space-y-8">
                @forelse ($newsItems as $news)
                    <a href="{{ route('news.show', $news->slug) }}" class="grid grid-cols-[1fr_auto] items-center gap-4 bg-white rounded-2xl overflow-hidden shadow-lg transition-colors duration-300 hover:bg-gray-50 group">
                        <div class="min-w-0">
                            <time datetime="{{ $news->published_at->toIso8601String() }}" class="text-sm bg-brand-yellow rounded-br px-2.5 p-1.5">
                                {{ $news->published_at->format('Y 年 m 月 d 日') }}
                            </time>
                            <div class="px-8 pt-2 pb-8">
                                <h2 class="text-xl mt-3">{{ $news->title }}</h2>
                                @if ($news->excerpt)
                                    <p class="mt-2 line-clamp-2 leading-relaxed">{{ $news->excerpt }}</p>
                                @endif
                            </div>
                        </div>

                        <span class="btn-icon-orange mr-6" aria-label="Next">
                            <x-lucide-arrow-right />
                        </span>
                    </a>
                @empty
                    <p class="py-16 text-center text-olive-600">現在、お知らせはありません。</p>
                @endforelse
            </div>

            @if ($newsItems->hasPages())
                <nav class="mt-12 flex justify-center" aria-label="お知らせページ送り">
                    {{ $newsItems->links() }}
                </nav>
            @endif
        </div>
    </section>
</x-layouts.app>
