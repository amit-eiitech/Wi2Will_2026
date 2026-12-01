<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/home.css')
    @endpush

    <!-- HERO SECTION -->
    <section class="hero-section relative min-h-[95vh] flex justify-center items-center overflow-hidden">
        <!-- Background video -->
        <video class="absolute inset-0 w-full h-full object-cover" src="https://media.istockphoto.com/id/2186030622/ja/%E3%83%93%E3%83%87%E3%82%AA/%E6%97%A5%E6%9C%AC%E4%BA%BA%E7%94%B7%E6%80%A7%E3%83%81%E3%83%BC%E3%83%A0%E3%83%AA%E3%83%BC%E3%83%80%E3%83%BC%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9%E3%83%9F%E3%83%BC%E3%83%86%E3%82%A3%E3%83%B3%E3%82%B0%E3%81%A7%E3%81%AE%E3%83%87%E3%82%A3%E3%82%B9%E3%82%AB%E3%83%83%E3%82%B7%E3%83%A7%E3%83%B3%E3%82%A2%E3%82%A4%E3%83%87%E3%82%A2%E3%81%AE%E5%A3%B2%E3%82%8A%E8%BE%BC%E3%81%BF%E4%BC%9A%E8%AD%B0%E5%AE%A4%E3%81%AE%E3%83%A9%E3%83%83%E3%83%97%E3%83%88%E3%83%83%E3%83%97%E3%81%A7%E3%81%AE%E8%A8%88%E7%94%BB%E3%82%B0%E3%83%AB%E3%83%BC%E3%83%97%E3%82%B3%E3%83%A9%E3%83%9C%E3%83%AC%E3%83%BC%E3%82%B7%E3%83%A7%E3%83%B3%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9%E3%81%A7%E3%81%AE%E8%B2%A1%E5%8B%99%E3%83%88%E3%83%AC%E3%83%BC.mp4?s=mp4-640x640-is&k=20&c=pH6JcATjfInwP3Ojr9jqbiW2IqOSqw0fBiuWw6AHX60=" alt=""autoplay muted loop></video>
        <!-- Video overlay -->
        <div class="absolute inset-0 bg-linear-to-br from-blue-900/5 to-blue-900/40"></div>

        <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-0 h-[clamp(6rem,12vw,8rem)] w-full" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-brand-orange" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg>

        <svg class="pointer-events-none absolute inset-x-0 bottom-0 z-0 h-[clamp(3rem,9vw,4.5rem)] w-full" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-brand-yellow" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg>

        <div class="absolute right-0 bottom-0 pr-20 pb-24 z-1 max-w-7xl mx-auto">
            <div class="text-white">
                <!-- Main Heading -->
                <h1 class="text-[5.5rem] font-bold leading-snug text-shadow-lg">
                    <span class="letter-reveal">可能性を信じ、</span><br>
                    <span class="letter-reveal text-orange-500">未来を彩る。</span>
                </h1>
                <div class="reveal-up-stagger">
                    <h2 class="text text-3xl font-semibold mt-8">人を想い、期待を超え、すべての人に感動を。</h2>
                    <p class="text-lg leading-relaxed max-w-md mt-6 text-shadow-md">人と企業をつなぎ、一人ひとりの可能性を広げる。ウィズウィルは、人材と企業の成長を支え、新しい価値を生み出します。</p>

                    <!-- CTA -->
                    <a href="#contact" class="btn-pill mt-8">
                        事業紹介を見る
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="relative py-32 w-full bg-brand-cream/70">
        <div class="relative z-5 w-full max-w-7xl mx-auto flex px-12">
            <div class="w-1/2">
                <!-- Main Heading -->
                <div class="eyebrow">ABOUT US</div>
                <h2 class="letter-reveal text-6xl font-semibold mb-8">私たちについて</h2>

                <div class="max-w-md reveal-up-stagger">
                    <h3 class="text-2xl font-bold leading-relaxed mb-12">人と企業の可能性をつなぎ、新しい価値を創造する。</h3>
                    <a href="{{ route('contact') }}" class="btn-primary">
                        <span class="icon"><x-lucide-chevron-right /></span>
                        詳しく見る
                    </a>
                </div>
            </div>

            <div class="w-1/2 relative flex justify-center items-center">
                <div class="max-w-md space-y-6 text-xl reveal-up-stagger" data-reveal-delay="0.2">
                    <p class="leading-loose">ウィズウィルは、人材サービスを軸に、人材派遣・人材支援、研修・教育、営業支援、プロモーション支援など、幅広いサービスを展開しています。</p>
                    <p class="leading-loose">企業が抱える課題と、働く一人ひとりの可能性。その両方に向き合い、現場のニーズに合わせた柔軟なサポートを提供します。</p>
                    <p class="leading-loose">単に人と仕事をつなぐだけではなく、現場を理解し、一歩先の提案と行動で新しい価値を生み出していきます。</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BUSINESS SECTION -->
    <section id="business" class="relative py-32">
        <div class="w-full max-w-7xl mx-auto px-12">
            <div class="mx-auto">
                <div class="eyebrow">BUSINESS</div>
                <h2 class="letter-reveal text-6xl font-semibold mb-12">事業紹介</h2>
            </div>

            <!-- MARQUEES -->
            <div class="w-full mt-20">
                <div class="business-rows flex flex-col gap-40 max-w-[75vw] ms-auto">

                    <!-- 01 STAFFING & RECRUITMENT SERVICES -->
                    <div class="business-row flex-row-reverse" data-direction="right" data-speed="300">
                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="https://placehold.co/600x400/F2733F/FFFFFF/png" alt="" />
                                    <img src="https://placehold.co/600x400/F2733F/FFFFFF/png" alt="" />
                                    <img src="https://placehold.co/600x400/FFCA3A/FFFFFF/png" alt="" />
                                    <img src="https://placehold.co/600x400/F2733F/FFFFFF/png" alt="" />
                                </div>
                            </div>
                        </div>

                        <div class="w-140 reveal-up">
                            <div class="text-xs tracking-widest text-orange-600 flex gap-2.5 items-center mb-3">
                                <x-lucide-square-arrow-right class="size-4" />
                                STAFFING & RECRUITMENT SERVICES
                            </div>
                            <h3 class="text-3xl font-semibold mb-4">人材派遣・人材支援事業</h3>
                            <p class="text-md leading-loose mb-4">企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポート。一人ひとりの能力を活かし、企業と働く人の双方にとってより良い環境づくりを目指します。</p>
                            <a href="{{ route('business') }}" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>
                    </div>

                    <!-- 02 MOBILE -->
                    <div class="business-row" data-direction="left" data-speed="300">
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

                        <div class="w-140 reveal-up">
                            <div class="text-xs tracking-widest text-orange-600 flex gap-2.5 items-center mb-3">
                                <x-lucide-square-arrow-right class="size-4" />
                                MOBILE BUSINESS
                            </div>
                            <h3 class="text-3xl font-semibold mb-4">モバイル事業</h3>
                            <p class="text-md leading-loose mb-4">家電量販店や携帯ショップなどの販売現場に、専門知識と接客力を備えたスタッフを配置。スタッフの育成から現場での販売活動まで、一貫したサポートで企業の販売促進に貢献します。</p>
                            <a href="" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>
                    </div>

                    <!-- 03 PROMOTION -->
                    <div class="business-row flex-row-reverse" data-direction="right" data-speed="300">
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

                        <div class="w-140 reveal-up">
                            <div class="text-xs tracking-widest text-orange-600 flex gap-2.5 items-center mb-3">
                                <x-lucide-square-arrow-right class="size-4" />
                                PROMOTIONAL ACTIVITIES
                            </div>
                            <h3 class="text-3xl font-semibold mb-4">プロモーション事業</h3>
                            <p class="text-md leading-loose mb-4">商品発表会や展示会、販売キャンペーンなど、さまざまなイベントに経験豊富なスタッフを手配。現場の運営からお客様へのアプローチまで、企業のプロモーション活動を支えます。</p>
                            <a href="" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>
                    </div>

                    <!-- 03 TRAINING -->
                    <div class="business-row" data-direction="left" data-speed="300">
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

                        <div class="w-140 reveal-up">
                            <div class="text-xs tracking-widest text-orange-600 flex gap-2.5 items-center mb-3">
                                <x-lucide-square-arrow-right class="size-4" />
                                TRAINING PROGRAMS
                            </div>
                            <h3 class="text-3xl font-semibold mb-4">研修事業</h3>
                            <p class="text-md leading-loose mb-4">実践的な研修と丁寧な育成サポートを通じて、一人ひとりのスキルアップを支援。現場で活かせる知識と対応力を育み、人材の成長を組織全体の成果につなげます。</p>
                            <a href="" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>
                    </div>

                    <!-- 05 ENGINEERING SERVICES -->
                    <div class="business-row flex-row-reverse" data-direction="right" data-speed="300">
                        <div class="business-marquee reveal-opacity" data-reveal-delay="0.5">
                            <div class="business-track">
                                <div class="business-images">
                                    <img src="{{ asset('images/business/b-engg-1.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-engg-2.jpg') }}" alt="" />
                                    <img src="{{ asset('images/business/b-engg-3.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>

                        <div class="w-140 reveal-up">
                            <div class="text-xs tracking-widest text-orange-600 flex gap-2.5 items-center mb-3">
                                <x-lucide-square-arrow-right class="size-4" />
                                ENGINEERING SERVICES
                            </div>
                            <h3 class="text-3xl font-semibold mb-4">エンジニア事業</h3>
                            <p class="text-md leading-loose mb-4">企業のシステム開発やIT関連業務を、専門知識を持つエンジニアがサポート。技術力と柔軟な対応で、企業の業務環境やシステム運用を支えます。</p>
                            <a href="" class="btn-primary">
                                <span class="icon"><x-lucide-chevron-right /></span>
                                詳しく見る
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CULTURE SECTION -->
    <section class="culture-video-section bg-dotted relative py-32">
        <svg class="pointer-events-none absolute inset-x-0 top-0 z-0 h-[clamp(3rem,9vw,4.5rem)] w-full -scale-y-100" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <path class="fill-white" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
        </svg>

        <div class="relative w-full max-w-7xl mx-auto flex flex-col gap-12 items-center px-12">
            <div>
                <div class="eyebrow">OUR CULTURE</div>
                <h2 class="letter-reveal text-6xl font-semibold">人が輝く、ウィズウィルの現場</h2>
                <p class="max-w-xl mx-auto mt-8 text-xl text-center reveal-up">ウィズウィルの取り組みや、私たちが大切にしている人とのつながり。その一端を動画でご紹介します。</p>
            </div>

            <div class="relative w-full aspect-video rounded-3xl bg-black overflow-hidden">
                <div style="padding:56.25% 0 0 0;position:relative;"><iframe src="https://player.vimeo.com/video/1244543895?h=de158572cd&amp;autopause=0&amp;autoplay=0&amp;muted=1&amp;playsinline=1&amp;player_id=0&amp;app_id=58479" frameborder="0" allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" referrerpolicy="strict-origin-when-cross-origin" style="position:absolute;top:0;left:0;width:100%;height:100%;" title="wi2will様　001"></iframe></div>
                <script src="https://player.vimeo.com/api/player.js"></script>
            </div>
        </div>
    </section>

    <!-- NEWS -->
    <section id="news" class="relative py-32">
        <div class="w-full max-w-7xl mx-auto flex">
            <div class="w-2/5 px-12 pt-12">
                <div class="eyebrow">NEWS & TOPICS</div>
                <h2 class="letter-reveal relative z-10 text-6xl font-bold font-display leading-none tracking-wide">お知らせ</h2>
                <p class="reveal-up text-lg mt-8">ウィズウィルからのお知らせや最新情報を<br>ご紹介します。</p>
            </div>

            <div class="w-3/5 reveal-up-stagger">
                @forelse ($latestNews as $news)
                    <a href="{{ route('news.show', $news->slug) }}" class="flex items-center border-b border-gray-200 py-6 transition-colors duration-300 hover:bg-gray-100 group">
                        <span class="w-30 text-sm px-3">{{ $news->published_at->format('Y-m-d') }}</span>
                        <span class="grow">{{ $news->title }}</span>
                        <span class="px-3"><x-lucide-chevrons-right class="size-5 text-gray-400 transition-all duration-300 group-hover:text-brand-orange group-hover:translate-x-0.5" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="relative py-32 bg-brand-cream/50">
        <div class="w-full max-w-7xl mx-auto space-y-12">
            <div>
                <h2 class="text-4xl text-center reveal-up">進歩的な世界の一員になりましょう</h2>
            </div>

            <!-- Service choice -->
            <div class="relative flex rounded-3xl overflow-hidden">
                <a href="" class="block relative w-1/2 aspect-4/3 group overflow-hidden">
                    <div class="absolute inset-0 z-0">
                        <img class="w-full h-full object-cover" src="https://media.istockphoto.com/id/2212248317/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E7%8F%BE%E4%BB%A3%E3%81%AE%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9%E3%81%A7%E5%BE%AE%E7%AC%91%E3%82%80%E8%87%AA%E4%BF%A1%E3%81%AB%E6%BA%80%E3%81%A1%E3%81%9F%E3%82%A2%E3%82%B8%E3%82%A2%E3%81%AE%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9%E3%82%A6%E3%83%BC%E3%83%9E%E3%83%B3.jpg?s=2048x2048&w=is&k=20&c=sH_bhr7pzHuo_Fa2GA0hlcZTlwCbo-5kGc_Dj05PRi8=" alt="">
                    </div>
                    <div class="relative z-1 w-full h-full flex flex-col gap-2 items-center justify-center bg-amber-300/80 transition-colors duration-300 group-hover:bg-amber-300/30">
                        <span class="block text-sm text-orange-500">FOR BUSINESSES</span>
                        <span class="letter-reveal text-white text-5xl font-bold transition-all duration-300 group-hover:tracking-[0.15em]">企業のご担当者様へ</span>
                    </div>
                </a>
                <a href="" class="block relative w-1/2 group overflow-hidden">
                    <div class="absolute inset-0 z-0">
                        <img class="w-full h-full object-cover" src="https://media.istockphoto.com/id/1412239096/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%BF%E3%83%96%E3%83%AC%E3%83%83%E3%83%88%E3%81%A7%E6%B3%A8%E6%96%87%E3%82%92%E3%83%81%E3%82%A7%E3%83%83%E3%82%AF%E3%81%99%E3%82%8B%E9%AD%85%E5%8A%9B%E7%9A%84%E3%81%AA%E3%82%A2%E3%82%B8%E3%82%A2%E3%81%AE%E8%B5%B7%E6%A5%AD%E5%AE%B6%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9%E3%82%A6%E3%83%BC%E3%83%9E%E3%83%B3.jpg?s=2048x2048&w=is&k=20&c=6dTFW1Cl63OeZKVB-ILWa_yv1h5Y2IcKxlpaNLammsw=" alt="">
                    </div>
                    <div class="relative z-1 w-full h-full flex flex-col gap-2 items-center justify-center bg-blue-900/80 transition-colors duration-300 group-hover:bg-blue-900/30">
                        <span class="block text-sm text-orange-500">FOR JOB SEEKERS</span>
                        <span class="letter-reveal block text-white text-5xl font-bold transition-all duration-300 group-hover:tracking-[0.15em]">お仕事をお探しの方へ</span>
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
{{-- <div class="absolute z-1 right-30 bottom-0 text-[clamp(9rem,12vw,12rem)] text-outlined max-w-4xl font-black font-display leading-none pointer-events-none">WHAT'S WI2WILL</div> --}}
