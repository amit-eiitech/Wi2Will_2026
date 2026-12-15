<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/home.css')
    @endpush

    <!-- HERO SECTION -->
    <section class="hero-section relative flex min-h-screen flex-col overflow-hidden bg-black pt-28 sm:pt-32">
        <div class="home-loader" role="status" aria-label="Loading hero video">
            <div class="home-loader-content">
                <span class="home-loader-label" aria-hidden="true">WI2WILL</span>
                <span class="home-loader-count" data-home-loader-count aria-hidden="true">0%</span>
                <span class="home-loader-label" aria-hidden="true">LOADING</span>
            </div>
        </div>

        <!-- Background video -->
        <video class="absolute inset-0 w-full h-full object-cover opacity-90" src="{{ asset('videos/fv_001_1080p.mp4') }}" muted loop playsinline preload="auto"></video>

        <!-- Video overlay -->
        <div class="absolute inset-0 bg-linear-to-br from-black/5 to-black/40"></div>

        <!-- Hero content -->
        <div class="relative z-1 flex justify-end w-full sm:w-[90%] mt-auto ml-auto">
            <div class="px-6 pb-8 lg:pb-12 text-white sm:pb-12 lg:px-12">
                <!-- Main Heading -->
                <h1 class="reveal-up text-[clamp(2.75rem,min(6vw,10vh),6rem)] leading-[1.1] font-bold text-shadow-md" data-reveal-delay="0.2">
                    可能性を信じ、<br>未来を彩る。
                </h1>
                <div class="reveal-up-stagger pl-2" data-reveal-delay="0.4">
                    <h2 class="text-lg sm:text-xl lg:text-2xl font-semibold mt-4 sm:mt-5 lg:mt-6">人を想い、期待を超え、すべての<br>人に感動を。</h2>
                    <p class="hero-description text-sm md:text-base leading-relaxed max-w-md mt-4 lg:mt-5 text-shadow-md">
                        人と企業をつなぎ、一人ひとりの可能性を広げる。<br class="hidden sm:block">ウィズウィルは、人材と企業の成長を支え、新しい価値を生み出します。
                    </p>

                    <!-- CTA -->
                    <a href="#about" class="hero-cta btn-primary mt-6 lg:mt-8">
                        <span class="icon"><x-lucide-chevron-right /></span>
                        事業紹介を見る
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute left-0 bottom-5 z-10 hidden flex-col justify-center gap-2 xl:flex">
            <div class="bg-black/90 p-4 rounded-r flex gap-3 justify-around opacity-70 transition-opacity duration-300 hover:opacity-100">
                <a href="https://www.instagram.com/wi2will?igsh=MWtwdDh2ZDB5NTBoag%3D%3D" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <img class="size-6" src="{{ asset('images/svgs/instagram.svg') }}" alt="Instagram">
                </a>
                <a href="https://x.com/wi2will?s=21" target="_blank" rel="noopener noreferrer" aria-label="X">
                    <img class="size-6" src="{{ asset('images/svgs/x.svg') }}" alt="X">
                </a>
            </div>

            <a href="{{ route('recruit') }}" class="bg-amber-400/90 p-4 rounded-r flex items-center gap-3 opacity-70 transition-opacity duration-300 hover:opacity-100">
                採用情報
                <x-lucide-arrow-right class="size-4" />
            </a>
        </div>

        <!-- Rounded decorations -->
        {{-- <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-2 h-[clamp(4rem,12vw,8rem)] w-full" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-orange-400" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg>

        <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-2 h-[clamp(2rem,9vw,4.5rem)] w-full" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-amber-300" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg> --}}
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="relative flex min-h-screen w-full items-center py-20 xl:py-48">
        <div class="relative z-5 w-full max-w-7xl mx-auto flex items-center flex-wrap lg:flex-nowrap gap-12 px-6">

            {{-- Left Side --}}
            <div class="lg:w-1/2" data-reveal-group>
                <!-- Main Heading -->
                <div class="eyebrow reveal-up">ABOUT US</div>
                <h2 class="h2 letter-reveal mb-8">私たちについて</h2>

                <div class="reveal-up-stagger">
                    <h3 class="text-2xl font-bold leading-relaxed mb-12">人と企業の可能性をつなぎ、新しい価値を創造する。</h3>

                    <div class="max-w-lg space-y-6 lg:text-lg" data-reveal-delay="0.2">
                        <p>ウィズウィルは、人材サービスを軸に、人材派遣・人材支援、研修・教育、営業支援、プロモーション支援など、幅広い<br>サービスを展開しています。</p>
                        <p>企業が抱える課題と、働く一人ひとりの可能性。その両方に向き合い、現場のニーズに合わせた柔軟なサポートを<br>提供します。</p>
                        <p>単に人と仕事をつなぐだけではなく、現場を理解し、一歩先の提案と行動で新しい価値を生み出していきます。</p>
                    </div>

                    <a href="{{ route('philosophy') }}" class="btn-primary mt-12">
                        <span class="icon"><x-lucide-chevron-right /></span>
                        詳しく見る
                    </a>
                </div>
            </div>

            {{-- Right Side --}}
            <div class="relative mx-auto w-full max-w-xl lg:w-1/2" aria-hidden="true">
                <div class="about-collage grid aspect-square grid-cols-12 grid-rows-12 gap-3 md:gap-4">
                    <div class="col-span-7 row-span-8 overflow-hidden rounded-full bg-orange-warm">
                        <img class="h-full w-full object-cover" src="{{ asset('images/images-89.png') }}" alt="">
                    </div>

                    <div class="col-start-10 col-span-3 row-span-3 rounded-full bg-yellow-bright"></div>

                    <div class="col-start-8 col-span-5 row-start-4 row-span-5 overflow-hidden rounded-full bg-yellow-gold">
                        <img class="h-full w-full object-cover" src="{{ asset('images/images-107.png') }}" alt="">
                    </div>

                    <div class="col-start-2 col-span-3 row-start-9 row-span-4 rounded-full bg-brand-indigo"></div>

                    <div class="col-start-6 col-span-4 row-start-9 row-span-4 overflow-hidden rounded-full bg-yellow-bright">
                        <img class="h-full w-full object-cover" src="{{ asset('images/images-109.png') }}" alt="">
                    </div>

                    <div class="col-start-11 col-span-2 row-start-10 row-span-2 rounded-full bg-brand-orange"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- BUSINESS SECTION -->
    <section id="business" class="relative bg-white">
        {{-- <div class="business-background" aria-hidden="true"></div> --}}
        <div class="relative w-full max-w-7xl mx-auto px-6 py-48">
            <div class="mx-auto mb-12">
                <div class="eyebrow">BUSINESS</div>
                <h2 class="h2 letter-reveal">事業紹介</h2>
            </div>

            <!-- MARQUEES -->
            <div class="w-full mt-20">
                <div class="business-rows flex flex-col ms-auto">

                    <!-- 01 STAFFING & RECRUITMENT SERVICES -->
                    <div class="business-row" data-direction="right" data-speed="300">
                        <div class="business-row-content">
                            <div class="business-row-label" aria-hidden="true">recruitment</div>
                            <h3 class="business-row-title">人材派遣・人材支援事業</h3>
                            <p class="business-row-copy">企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポート。一人ひとりの能力を活かし、企業と働く人の双方にとってより良い環境づくりを目指します。</p>
                            <a href="{{ route('business') }}#business-grid" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>

                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="https://placehold.co/600x400/F5F3E8/000000/png" alt="" />
                                    <img src="https://placehold.co/600x400/F5F3E8/000000/png" alt="" />
                                    <img src="https://placehold.co/600x400/F5F3E8/000000/png" alt="" />
                                    <img src="https://placehold.co/600x400/F5F3E8/000000/png" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 02 MOBILE -->
                    <div class="business-row" data-direction="left" data-speed="300">
                        <div class="business-row-content">
                            <div class="business-row-label" aria-hidden="true">mobile business</div>
                            <h3 class="business-row-title">モバイル事業</h3>
                            <p class="business-row-copy">家電量販店や携帯ショップなどの販売現場に、専門知識と接客力を備えたスタッフを配置。スタッフの育成から現場での販売活動まで、一貫したサポートで企業の販売促進に貢献します。</p>
                            <a href="{{ route('business') }}#business-grid" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>

                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="{{ asset('images/business/b-mobile-1.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-mobile-2.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-mobile-3.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-mobile-4.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-mobile-5.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 03 PROMOTION -->
                    <div class="business-row" data-direction="right" data-speed="300">
                        <div class="business-row-content">
                            <div class="business-row-label" aria-hidden="true">promotional activities</div>
                            <h3 class="business-row-title">プロモーション事業</h3>
                            <p class="business-row-copy">商品発表会や展示会、販売キャンペーンなど、さまざまなイベントに経験豊富なスタッフを手配。現場の運営からお客様へのアプローチまで、企業のプロモーション活動を支えます。</p>
                            <a href="{{ route('business') }}#business-grid" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>

                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="{{ asset('images/business/b-promotion-1.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-promotion-2.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-promotion-3.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-promotion-4.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 03 TRAINING -->
                    <div class="business-row" data-direction="left" data-speed="300">
                        <div class="business-row-content">
                            <div class="business-row-label" aria-hidden="true">training programs</div>
                            <h3 class="business-row-title">研修事業</h3>
                            <p class="business-row-copy">実践的な研修と丁寧な育成サポートを通じて、一人ひとりのスキルアップを支援。現場で活かせる知識と対応力を育み、人材の成長を組織全体の成果につなげます。</p>
                            <a href="{{ route('business') }}#business-grid" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>

                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="{{ asset('images/business/b-training-1.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-training-2.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-training-3.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-training-4.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-training-5.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 05 ENGINEERING SERVICES -->
                    <div class="business-row" data-direction="right" data-speed="300">
                        <div class="business-row-content">
                            <div class="business-row-label" aria-hidden="true">engineering services</div>
                            <h3 class="business-row-title">エンジニア事業</h3>
                            <p class="business-row-copy">企業のシステム開発やIT関連業務を、専門知識を持つエンジニアがサポート。技術力と柔軟な対応で、企業の業務環境やシステム運用を支えます。</p>
                            <a href="{{ route('business') }}#business-grid" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>

                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="{{ asset('images/business/b-engg-1.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-engg-2.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-engg-3.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CULTURE SECTION -->
    <section class="culture-video-section bg-linear-to-b from-brand-orange to-orange-light relative py-32">
        <svg class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[clamp(3rem,9vw,4.5rem)] w-full -scale-y-100" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-white" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg>

        <div class="relative w-full max-w-7xl mx-auto flex flex-col gap-12 items-center px-6">
            <div>
                <div class="eyebrow">OUR CULTURE</div>
                <h2 class="h2 letter-reveal mb-8">人が輝く、ウィズウィルの現場</h2>
                <p class="max-w-xl mx-auto text-xl text-center reveal-up">ウィズウィルの取り組みや、私たちが大切にしている人とのつながり。その一端を動画でご紹介します。</p>
            </div>

            <div class="relative w-full aspect-video rounded-4xl bg-black border-[1rem] border-white overflow-hidden">
                <div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/1244543895?h=de158572cd&amp;autopause=0&amp;autoplay=0&amp;muted=1&amp;playsinline=1&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" referrerpolicy="strict-origin-when-cross-origin" style="position:absolute;top:0;left:0;width:100%;height:100%;" title="wi2will様　001"></iframe></div>
                <script src="https://player.vimeo.com/api/player.js"></script>
            </div>
        </div>
    </section>

    <!-- NEWS -->
    <section id="news" class="relative py-32">
        <div class="w-full max-w-7xl mx-auto flex flex-wrap px-6 gap-12">
            <div class="lg:w-2/5">
                <div class="eyebrow">NEWS & TOPICS</div>
                <h2 class="h2 letter-reveal">お知らせ</h2>
                <p class="text-lg mt-8">ウィズウィルからのお知らせや最新情報を<br>ご紹介します。</p>
                <a href="{{ route('news.index') }}" class="btn-primary mt-8 inline-flex items-center gap-2">
                    <span class="icon"><x-lucide-chevron-right /></span>
                    お知らせ一覧
                </a>
            </div>

            <div class="flex:w-3/5 reveal-up-stagger">
                @forelse ($latestNews as $news)
                    <a href="{{ route('news.show', $news->slug) }}" class="flex gap-4 items-center border-b border-gray-200 py-6 transition-colors duration-300 hover:bg-brand-cream/50 group">
                        <span class="shrink-0 whitespace-nowrap text-sm px-3">{{ $news->published_at->format('Y 年 m 月 d 日') }}</span>
                        <span class="min-w-0 grow">{{ $news->title }}</span>
                        <span class="px-3">
                            <x-lucide-chevrons-right class="size-5 text-olive-400 transition-all duration-300 group-hover:text-brand-orange group-hover:translate-x-0.5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="relative pb-32">
        <div class="w-full max-w-7xl mx-auto space-y-12">
            <div class="reveal-opacity relative flex rounded-3xl overflow-hidden">
                <!-- For Businesses -->
                <a href="{{ route('business') }}" class="block relative w-1/2 aspect-4/3 group overflow-hidden">
                    <div class="absolute inset-0 z-0">
                        <img class="w-full h-full object-cover" src="https://kaboompics.com/cache_1/5/d/e/2/a/5de2ae236cc206618f4634f91c207917a16a15da.jpeg" alt="">
                    </div>
                    <div class="relative z-1 w-full h-full flex flex-col gap-2 items-center justify-center bg-amber-300/80 transition-colors duration-300 group-hover:bg-amber-300/30">
                        <span class="block font-display text-orange-500 tracking-widest">FOR BUSINESSES</span>
                        <span class="block text-white text-5xl font-bold transition-all duration-300 group-hover:tracking-[0.15em]">企業のご担当者様へ</span>
                    </div>
                </a>

                <!-- For Job Seekers -->
                <a href="{{ route('recruit') }}#job-postings" class="block relative w-1/2 group overflow-hidden">
                    <div class="absolute inset-0 z-0">
                        <img class="w-full h-full object-cover" src="https://media.istockphoto.com/id/1412239096/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%BF%E3%83%96%E3%83%AC%E3%83%83%E3%83%88%E3%81%A7%E6%B3%A8%E6%96%87%E3%82%92%E3%83%81%E3%82%A7%E3%83%83%E3%82%AF%E3%81%99%E3%82%8B%E9%AD%85%E5%8A%9B%E7%9A%84%E3%81%AA%E3%82%A2%E3%82%B8%E3%82%A2%E3%81%AE%E8%B5%B7%E6%A5%AD%E5%AE%B6%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9%E3%82%A6%E3%83%BC%E3%83%9E%E3%83%B3.jpg?s=2048x2048&w=is&k=20&c=6dTFW1Cl63OeZKVB-ILWa_yv1h5Y2IcKxlpaNLammsw=" alt="">
                    </div>
                    <div class="relative z-1 w-full h-full flex flex-col gap-2 items-center justify-center bg-blue-900/80 transition-colors duration-300 group-hover:bg-blue-900/30">
                        <span class="block font-display text-orange-500 tracking-widest">FOR JOB SEEKERS</span>
                        <span class="block text-white text-5xl font-bold transition-all duration-300 group-hover:tracking-[0.15em]">お仕事をお探しの方へ</span>
                    </div>
                </a>
            </div>
        </div>
    </section>



    @push('scripts')
        @vite('resources/js/pages/home.js')
    @endpush
</x-layouts.app>


<!-- Rotating Circular Text -->
{{-- <div class="about-orbit absolute -top-20 -right-16 z-0 w-42.5 h-42.5 pointer-events-none">
                    <svg viewBox="0 0 170 170" class="w-full h-full overflow-visible">
                        <defs>
                            <path id="about-circle-path" d="M 85,85 m -65,0 a 65,65 0 1,1 130,0 a 65,65 0 1,1 -130,0" />
                        </defs>

                        <text fill="#F2733F" font-size="14" font-weight="700" letter-spacing="2">
                            <textPath href="#about-circle-path" startOffset="0%" textLength="408" lengthAdjust="spacing">・PEOPLE・IDEAS・POSSIBILITIES</textPath>
                        </text>
                    </svg>
                </div> --}}

{{-- <img class="hero-arrow-top absolute -left-40 -top-10 z-2 opacity-30 w-100" src="{{ asset('images/arrow-1-filled.svg') }}" alt=""> --}}
{{-- <img class="hero-arrow-bottom absolute -right-20 -bottom-40 opacity-80 z-2 w-160" src="{{ asset('images/arrow-1-filled.svg') }}" alt=""> --}}

{{-- <div class="w-full xl:w-1/4 flex flex-col justify-center">
                <div class="eyebrow">WITH INNOVATION</div>
                <h1 class="letter-reveal text-7xl font-bold leading-tight italic mb-6">全ての人に<br>感動を</h1>
                <p class="reveal-up text-md leading-loose">営業活動中の組織のつなぎとして、 もしくは転職活動中のスキルアップとして 自分の実力をフル活用して働けます。 安心な教育体制と高いインセンティブで プラスできる環境をwi2 willが提供します。 あなたも「wi2 will」を有効活用しませんか？</p>
                <a href="#contact" class="btn-primary mt-12">
                    <span class="icon">
                        <x-lucide-chevron-right />
                    </span>
                    探索する
                </a>
            </div> --}}


{{-- <img class="absolute z-0 top-0 right-[10vw] w-[15vw] opacity-10" src="src/assets/images/graphic-1.svg" alt="" /> --}}
{{-- <div class="absolute z-1 right-30 bottom-0 text-[clamp(9rem,12vw,12rem)] text-outlined max-w-4xl font-black leading-none pointer-events-none">WHAT'S WI2WILL</div> --}}
