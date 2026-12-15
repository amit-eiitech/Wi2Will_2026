<x-layouts.app title="Business">
    @push('styles')
        @vite('resources/css/pages/business.css')
    @endpush

    <!-- PAGE HEADER -->
    <section class="relative pt-32 pb-20 bg-brand-cream/90">
        <div class="relative mx-auto flex w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <h1 class="letter-reveal h1 w-full lg:w-1/2">事業紹介</h1>

            <div class="reveal-opacity w-full md:w-3/4 lg:w-1/2" data-reveal-delay="0.2">
                <div class="arrow-image-composition">
                    <img class="arrow-image-decoration arrow-image-decoration-before" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                    <div class="arrow-image-mask" style="--arrow-image-mask: url('{{ asset('images/arrow-2.svg') }}')">
                        <img class="h-full w-full object-cover grayscale-100" src="{{ asset('images/business/b-mobile-3.jpg') }}" alt="">
                    </div>
                    <img class="arrow-image-decoration arrow-image-decoration-after" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>

    <section class="relative py-20">
        <div class="w-full max-w-7xl mx-auto flex gap-12">
            <div class="w-1/2 reveal-up-stagger" data-reveal-delay="0.2">
                <h2 class="h2 letter-reveal">人の力で、ビジネスに新しい可能性を。</h2>
                <p class="leading-loose mt-12">私たちウィズウィルは、人と企業、それぞれが持つ可能性を大切にしています。企業ごとに異なる課題やニーズに寄り添い、必要な人材の提供から現場での実践的なサポートまで、柔軟に対応し、一人ひとりの力を最大限に活かすことで、人と企業の双方にとって価値ある出会いと成長を生み出します。</p>

                {{-- <a class="btn-primary mt-12" href="#business-grid">
                    <span class="icon"><x-lucide-chevron-right /></span>
                    詳しく見る
                </a> --}}
            </div>
        </div>

        {{-- <div class="absolute right-0 bottom-0">
            <svg class="size-[25vw] text-brand-cream" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="256" height="256" fill="none">
                <path d="M 0 256 L 0 128 L 128 128 Z M 128 256 L 128 128 L 256 128 Z M 0 128 L 0 0 L 128 0 Z M 128 128 L 128 0 L 256 0 Z" fill="currentColor"></path>
            </svg>
        </div> --}}
    </section>

    <!-- BUSINESS GRID -->
    <section id="business-grid" class="py-20">
        <div class="business-grid-items">
            <!-- 1. Recruitment -->
            <div class="business-grid-item">
                <div class="business-grid-content reveal-opacity">
                    <span class="business-grid-number">01</span>
                    <h3 class="business-grid-title">人材派遣・人材支援事業</h3>
                    <h4 class="business-grid-subtitle">人と企業の、より良い出会いを。</h4>
                    <p class="business-grid-copy">企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポートします。一人ひとりの能力を活かし、企業と働く人の双方にとって、より良い環境づくりを目指します。</p>
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-mobile-3.jpg') }}" alt="">
                </div>
            </div>

            <!-- 2. Mobile -->
            <div class="business-grid-item">
                <div class="business-grid-content reveal-opacity">
                    <span class="business-grid-number">02</span>
                    <h3 class="business-grid-title">モバイル事業</h3>
                    <h4 class="business-grid-subtitle">現場の接客力が、販売の成果を変える。</h4>
                    <p class="business-grid-copy">家電量販店や携帯ショップなどの販売現場に、専門知識と接客力を備えたスタッフを配置します。スタッフの育成から現場での販売活動まで、一貫したサポートで企業の販売促進に貢献します。</p>
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-mobile-2.jpg') }}" alt="">
                </div>
            </div>

            <!-- 3. Promotion -->
            <div class="business-grid-item">
                <div class="business-grid-content reveal-opacity">
                    <span class="business-grid-number">03</span>
                    <h3 class="business-grid-title">プロモーション事業</h3>
                    <h4 class="business-grid-subtitle">人の力で、伝えたい想いを届ける。</h4>
                    <p class="business-grid-copy">商品発表会や展示会、販売キャンペーンなど、さまざまなイベントに経験豊富なスタッフを手配します。現場の運営からお客様へのアプローチまで、企業のプロモーション活動を支えます。</p>
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-promotion-1.jpg') }}" alt="">
                </div>
            </div>

            <!-- 4. Training -->
            <div class="business-grid-item">
                <div class="business-grid-content reveal-opacity">
                    <span class="business-grid-number">04</span>
                    <h3 class="business-grid-title">研修事業</h3>
                    <h4 class="business-grid-subtitle">学びを力に、自信を成長に。</h4>
                    <p class="business-grid-copy">実践的な研修と丁寧な育成サポートを通じて、一人ひとりのスキルアップを支援します。現場で活かせる知識と対応力を育み、人材の成長を組織全体の成果につなげます。</p>
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-training-4.jpg') }}" alt="">
                </div>
            </div>

            <!-- 5. Engineering Services -->
            <div class="business-grid-item">
                <div class="business-grid-content rreveal-opacity">
                    <span class="business-grid-number">05</span>
                    <h3 class="business-grid-title">エンジニア事業</h3>
                    <h4 class="business-grid-subtitle">技術の力で、企業の未来を支える。</h4>
                    <p class="business-grid-copy">企業のIT関連業務を、専門知識を持つエンジニアがサポートします。技術力と柔軟な対応を活かし、企業のシステムや業務環境を支え、安定した事業運営に貢献します。</p>
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-engg-2.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta', ['videoUrl' => 'https://www.pexels.com/download/video/7652715/'])

    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
