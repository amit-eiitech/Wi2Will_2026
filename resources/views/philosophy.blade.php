<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/philosophy.css')
    @endpush

    <!-- =========== -->
    <!-- PAGE HEADER -->
    <!-- =========== -->
    <section class="relative pt-36 pb-32 overflow-hidden bg-white">
        <div class="absolute top-0 bottom-0 right-0">
            <img class="h-full object-contain object-right" src="{{ asset('images/philosophy-header-image.webp') }}" alt="">
        </div>
        <div class="absolute top-0 bottom-0 right-0">
            <img class="w-full h-full object-cover" src="{{ asset('images/page-header-philosophy.png') }}" alt="">
        </div>

        <div class="relative mx-auto flex min-h-[40vh] w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <div class="w-full lg:w-1/2">
                <h1 class="letter-reveal h1 mb-12">私たちの理念</h1>
                <div class="max-w-xl">
                    <h2 class="text-3xl font-bold">人の可能性を信じ、挑戦を支え、<br>未来を彩る。</h2>
                    <p class="text-lg leading-loose mt-12">
                        私たちは、人と企業、それぞれが持つ可能性を大切にしています。 人と人、人と企業をつなぎ、新しい挑戦と成長の機会を生み出す。一つひとつの出会いを大切にし、期待を超えるサービスを通じて、すべての人に感動を届けることを目指します。
                    </p>
                </div>
            </div>
        </div>
        {{-- <img class="relative w-full" src="{{ asset('images/wave-1.svg') }}" alt=""> --}}
    </section>

    <!-- ============ -->
    <!-- INTRODUCTION -->
    <!-- ============ -->
    {{-- <section class="py-20  bg-linear-to-b from-orange-light to-orange-warm">
        <div class="w-full max-w-7xl mx-auto flex gap-12">
            <div class="w-1/2 reveal-up-stagger" data-reveal-delay="0.2">
                <h2 class="h3 letter-reveal">人の可能性を信じ、挑戦を支え、未来を彩る。</h2>
                <p class="text-lg leading-loose mt-12">
                    私たちは、人と企業、それぞれが持つ可能性を大切にしています。 人と人、人と企業をつなぎ、新しい挑戦と成長の機会を生み出す。一つひとつの出会いを大切にし、期待を超えるサービスを通じて、すべての人に感動を届けることを目指します。
                </p>
            </div>
        </div>
    </section> --}}

    <!-- PURPOSE, MISSION, VISION -->
    <section class="py-20">
        <div class="w-full max-w-7xl mx-auto flex rounded-4xl overflow-hidden">
            <!-- PURPOSE -->
            <div id="purpose" class="flex-1 bg-orange-warm py-16 px-16 reveal-up-stagger" data-reveal-delay="0.2">
                <div class="relative z-2">
                    <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">purpose</div>
                    <h3 class="text-3xl font-bold">
                        人の可能性を信じ挑戦を支え、未来を彩る
                    </h3>
                    <p class="leading-loose mt-10">私たちが存在する理由。</p>
                </div>
            </div>

            <!-- MISSION -->
            <div id="mission" class="flex-1 bg-yellow-bright py-16 px-16 reveal-up-stagger" data-reveal-delay="0.4">
                <div class="relative z-2">
                    <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">mission</div>
                    <h3 class="text-3xl font-bold">
                        人を想い、期待を超え、すべての人に<br>感動を
                    </h3>
                    <p class="leading-loose mt-10">人と企業、それぞれが持つ可能性をつなぎ、新しい挑戦と成長の機会を生み出す。私たちは、ただ人と仕事をつなぐだけではなく、期待を超える仕事とサービスを通じて、新しい価値と感動を届け続けます。</p>
                </div>
            </div>

            <!-- VISION -->
            <div id="vision" class="flex-1 bg-brand-cream py-16 px-16 reveal-up-stagger" data-reveal-delay="0.6">
                <div class="relative z-2">
                    <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">vision</div>
                    <h3 class="text-3xl font-bold">
                        挑戦する人が輝き、可能性が広がり続ける社会へ
                    </h3>
                    <p class="leading-loose mt-10">一人ひとりが自分の可能性を信じ、挑戦できる社会へ。人と企業をつなぎ、新しい仕事や経験、出会いを生み出すことで、成長するきっかけをつくります。挑戦が成長につながり、成長が新たな感動を生み、その感動が次の可能性へつながっていく。私たちは、そんな未来を目指します。</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PHILOSOPHY VALUES -->
    <div class="bg-white">
        <img src="{{ asset('images/philosophy-graphic.png') }}" alt="">
    </div>
    @include('partials.philosophy-card-stack')

    @include('partials.cta')
</x-layouts.app>
