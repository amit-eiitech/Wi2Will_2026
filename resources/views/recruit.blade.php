<x-layouts.app title="Recruit">
    @push('styles')
        @vite('resources/css/pages/recruit.css')
    @endpush

    <!-- =========== -->
    <!-- PAGE HEADER -->
    <!-- =========== -->
    <section class="relative pt-36 pb-32 overflow-hidden bg-white">
        <div class="absolute top-0 bottom-0 right-0">
            <img class="h-full object-contain object-right" src="https://media.istockphoto.com/id/2182650232/photo/portrait-of-a-young-business-woman.jpg?s=2048x2048&w=is&k=20&c=GoF-0VXZ16LmfYOKRfAoBSQ9eIKJm8yGd7wyvX2OoRE=" alt="">
        </div>
        <div class="absolute top-0 bottom-0 right-0">
            <img class="w-full h-full object-cover" src="{{ asset('images/page-header-recruit.png') }}" alt="">
        </div>

        <div class="relative mx-auto flex min-h-[40vh] w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <div class="w-full lg:w-1/2">
                <h1 class="letter-reveal h1 mb-12">採用情報</h1>
            </div>
        </div>
    </section>

    <!-- ================= -->
    <!-- SCROLLING MARQUEE -->
    <!-- ================= -->
    <section class="relative overflow-hidden bg-orange-400 py-6">
        <div class="recruit-marquee-viewport overflow-hidden px-12">
            <div class="recruit-marquee-track flex w-max items-center font-display text-4xl font-bold tracking-widest text-white/50">
                <div class="recruit-marquee-group flex shrink-0 items-center gap-12 pr-12">
                    <span>Wi2Will</span>
                    <svg class="size-10 text-orange-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256" fill="none">
                        <path d="M 228 0 C 172.772 0 128 44.772 128 100 L 128 0 L 0 0 L 0 28 C 0 83.228 44.772 128 100 128 L 0 128 L 0 256 L 28 256 C 83.228 256 128 211.228 128 156 L 128 256 L 256 256 L 256 228 C 256 172.772 211.228 128 156 128 L 256 128 L 256 0 Z" fill="currentColor"></path>
                    </svg>

                    <span>Innovation</span>
                    <svg class="size-10 text-orange-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256" fill="none">
                        <path d="M 28 0 C 83.228 0 128 44.772 128 100 C 128 44.772 172.772 0 228 0 L 256 0 L 256 156 C 256 211.228 211.228 256 156 256 L 100 256 C 44.772 256 0 211.228 0 156 L 0 0 Z" fill="currentColor"></path>
                    </svg>

                    <span>Future</span>
                    <svg class="size-10 text-orange-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256" fill="none">
                        <path d="M 228 0 C 172.772 0 128 44.772 128 100 L 128 0 L 0 0 L 0 28 C 0 83.228 44.772 128 100 128 L 0 128 L 0 256 L 28 256 C 83.228 256 128 211.228 128 156 L 128 256 L 256 256 L 256 228 C 256 172.772 211.228 128 156 128 L 256 128 L 256 0 Z" fill="currentColor"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ -->
    <!-- INTRODUCTION -->
    <!-- ============ -->
    <section class="relative flex min-h-screen items-center py-20">
        <div class="mx-auto flex w-full max-w-7xl flex-col-reverse items-center gap-8 px-6 md:flex-row md:gap-12">
            <div class="w-full md:w-[40%]">
                <h2 class="h3 letter-reveal">仕事との出会いが、新しい可能性をつくる。</h2>
                <div class="mt-8 max-w-xl leading-loose space-y-6 text-lg" data-reveal-delay="0.2">
                    <p>仕事を選ぶことは、これからの自分を選ぶこと。どんな仕事が自分に合っているのか、どんな経験を積んでいきたいのか。その答えは、一人ひとり違います。</p>
                    <p>ウィズウィルは、あなたの希望や個性に寄り添いながら、新しい仕事への挑戦をサポートします。経験の有無だけではなく、これから成長したいという気持ちも大切にしています。</p>
                </div>
            </div>

            <div class="w-full md:w-[60%]">
                <img class="h-full w-full object-cover rounded-2xl reveal-opacity" data-reveal-delay="0.3" src="{{ asset('images/recruit-intro.webp') }}" alt="">
            </div>
        </div>
    </section>

    @include('partials.wi2will-in-figures')

    <!-- ============ -->
    <!-- JOB LISTINGS -->
    <!-- ============ -->
    <section id="job-postings" class="relative py-20 min-h-screen">
        <div class="mx-auto w-full max-w-7xl px-6">
            <div class="max-w-3xl">
                <p class="eyebrow">CAREER OPPORTUNITIES</p>
                <h2 class="h2 letter-reveal">募集中の求人</h2>
                <p class="mt-6 text-lg leading-loose">ウィズウィルで、新しい一歩を踏み出しませんか。仕事内容や募集条件をご確認ください。</p>
            </div>

            @include('partials.recruit-job-listings')
        </div>
    </section>

    @include('partials.cta')

    @push('scripts')
        @vite('resources/js/pages/recruit.js')
    @endpush
</x-layouts.app>
