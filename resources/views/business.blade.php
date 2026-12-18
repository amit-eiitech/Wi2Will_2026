<x-layouts.app title="Business">
    @push('styles')
        @vite('resources/css/pages/business.css')
    @endpush

    <!-- =========== -->
    <!-- PAGE HEADER -->
    <!-- =========== -->
    <section class="relative pt-36 pb-32 overflow-hidden bg-white">
        <div class="absolute top-0 bottom-0 right-0">
            <img class="h-full object-contain object-right" src="{{ asset('images/business-header-image.webp') }}" alt="">
        </div>
        <div class="absolute top-0 bottom-0 right-0">
            <img class="w-full h-full object-cover" src="{{ asset('images/page-header-business.png') }}" alt="">
        </div>

        <div class="relative mx-auto flex min-h-[40vh] w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <div class="w-full lg:w-1/2">
                <h1 class="letter-reveal h1 mb-12">事業紹介</h1>
                <div class="max-w-xl">
                    <h2 class="text-3xl font-bold">人の力で、ビジネスに新しい可能性を。</h2>
                    <p class="text-lg leading-loose mt-12">私たちウィズウィルは、人と企業、それぞれが持つ可能性を大切にしています。企業ごとに異なる課題やニーズに寄り添い、必要な人材の提供から現場での実践的なサポートまで、柔軟に対応し、一人ひとりの力を最大限に活かすことで、人と企業の双方にとって価値ある出会いと成長を生み出します。</p>
                </div>
            </div>
        </div>
    </section>

    {{-- <img class="relative w-full" src="{{ asset('images/wave-1.svg') }}" alt=""> --}}

    <!-- ============= -->
    <!-- BUSINESS GRID -->
    <!-- ============= -->
    <section id="business-grid" class="py-32 bg-orange-50">
        <div class="business-grid-items relative w-full max-w-7xl mx-auto px-6">
            <!-- 1. Recruitment -->
            <div class="business-grid-card">
                <div class="business-grid-content reveal-opacity">
                    <h3 class="business-grid-heading">人材派遣・人材支援事業</h3>
                    <div class="business-grid-copy-wrap">
                        <h4 class="business-grid-subtitle">人と企業の、より良い出会いを。</h4>
                        <p class="business-grid-copy">企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポートします。一人ひとりの能力を活かし、企業と働く人の双方にとって、より良い環境づくりを目指します。</p>
                    </div>
                </div>
                <div class="business-grid-icon" style="background-image: url('/images/recruitment-circle.png')">
                    <img src="{{ asset('images/businessman-shaking-hands.svg') }}" alt="">
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-mobile-3.jpg') }}" alt="">
                </div>
            </div>

            <!-- 2. Mobile -->
            <div class="business-grid-card">
                <div class="business-grid-content reveal-opacity">
                    <h3 class="business-grid-heading">モバイル事業</h3>
                    <div class="business-grid-copy-wrap">
                        <h4 class="business-grid-subtitle">現場の接客力が、販売の成果を変える。</h4>
                        <p class="business-grid-copy">家電量販店や携帯ショップなどの販売現場に、専門知識と接客力を備えたスタッフを配置します。スタッフの育成から現場での販売活動まで、一貫したサポートで企業の販売促進に貢献します。</p>
                    </div>
                </div>
                <div class="business-grid-icon" style="background-image: url('/images/mobile-circle.png')">
                    <img src="{{ asset('images/business-person-showing-a-smartphone.svg') }}" alt="">
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-mobile-2.jpg') }}" alt="">
                </div>
            </div>

            <!-- 3. Promotion -->
            <div class="business-grid-card">
                <div class="business-grid-content reveal-opacity">
                    <h3 class="business-grid-heading">プロモーション事業</h3>
                    <div class="business-grid-copy-wrap">
                        <h4 class="business-grid-subtitle">人の力で、伝えたい想いを届ける。</h4>
                        <p class="business-grid-copy">商品発表会や展示会、販売キャンペーンなど、さまざまなイベントに経験豊富なスタッフを手配します。現場の運営からお客様へのアプローチまで、企業のプロモーション活動を支えます。</p>
                    </div>
                </div>
                <div class="business-grid-icon" style="background-image: url('/images/promotion-circle.png')">
                    <img src="{{ asset('images/people-who-support.svg') }}" alt="">
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-promotion-1.jpg') }}" alt="">
                </div>
            </div>

            <!-- 4. Training -->
            <div class="business-grid-card">
                <div class="business-grid-content reveal-opacity">
                    <h3 class="business-grid-heading">研修事業</h3>
                    <div class="business-grid-copy-wrap">
                        <h4 class="business-grid-subtitle">学びを力に、自信を成長に。</h4>
                        <p class="business-grid-copy">実践的な研修と丁寧な育成サポートを通じて、一人ひとりのスキルアップを支援します。現場で活かせる知識と対応力を育み、人材の成長を組織全体の成果につなげます。</p>
                    </div>
                </div>
                <div class="business-grid-icon" style="background-image: url('/images/training-circle.png')">
                    <img src="{{ asset('images/class.svg') }}" alt="">
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-training-4.jpg') }}" alt="">
                </div>
            </div>

            <!-- 5. Engineering Services -->
            <div class="business-grid-card">
                <div class="business-grid-content reveal-opacity">
                    <h3 class="business-grid-heading">エンジニア事業</h3>
                    <div class="business-grid-copy-wrap">
                        <h4 class="business-grid-subtitle">技術の力で、企業の未来を支える。</h4>
                        <p class="business-grid-copy">企業のIT関連業務を、専門知識を持つエンジニアがサポートします。技術力と柔軟な対応を活かし、企業のシステムや業務環境を支え、安定した事業運営に貢献します。</p>
                    </div>
                </div>
                <div class="business-grid-icon" style="background-image: url('/images/engineering-circle.png')">
                    <img src="{{ asset('images/white-hacker-female.svg') }}" alt="">
                </div>
                <div class="business-grid-media reveal-opacity" data-reveal-delay="0.3">
                    <img src="{{ asset('images/business/b-engg-2.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta')
</x-layouts.app>
