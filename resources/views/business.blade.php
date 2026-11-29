<x-layouts.app title="Business">
    @push('styles')
        @vite('resources/css/pages/business.css')
    @endpush

    <section class="relative pt-32 pb-12">
        <div class="relative w-full max-w-7xl mx-auto flex items-center gap-12">
            <img class="max-h-80" src="{{ asset('images/character.jpg') }}" alt="">
            <h1 class="text-6xl font-bold">事業紹介</h1>
        </div>
    </section>

    <section class="py-20">
        <div class="w-full max-w-7xl mx-auto flex gap-12">
            <div class="w-1/2">
                <h2 class="text-3xl leading-tight">人の力で、ビジネスに新しい可能性を。</h2>
                <p class="leading-loose mt-12">私たちウィズウィルは、人と企業、それぞれが持つ可能性を大切にしています。</p>
                <p class="leading-loose mt-4">企業ごとに異なる課題やニーズに寄り添い、必要な人材の提供から現場での実践的なサポートまで、柔軟に対応します。</p>
                <p class="leading-loose mt-4">一人ひとりの力を最大限に活かし、人と企業の双方にとって価値ある出会いと成長を生み出します。</p>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="w-full max-w-7xl mx-auto space-y-12">
            <div class="flex items-center gap-12">
                <div class="w-1/2">
                    <h3 class="text-3xl font-bold">人材派遣・人材支援事業</h3>
                    <h4 class="text-xl font-semibold mt-8">人と企業の、より良い出会いを。</h4>
                    <p class="leading-loose mt-6">企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポートします。一人ひとりの能力を活かし、企業と働く人の双方にとって、より良い環境づくりを目指します。</p>
                </div>
                <div class="w-1/2">
                    <img src="https://placehold.co/600x400" alt="">
                </div>
            </div>

            <div class="flex items-center gap-12">
                <div class="w-1/2">
                    <h3 class="text-3xl font-bold">モバイル事業</h3>
                    <h4 class="text-xl font-semibold mt-8">現場の接客力が、販売の成果を変える。</h4>
                    <p class="leading-loose mt-6">家電量販店や携帯ショップなどの販売現場に、専門知識と接客力を備えたスタッフを配置します。スタッフの育成から現場での販売活動まで、一貫したサポートで企業の販売促進に貢献します。</p>
                </div>
                <div class="w-1/2">
                    <img src="https://placehold.co/600x400" alt="">
                </div>
            </div>
        </div>
    </section>
    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
