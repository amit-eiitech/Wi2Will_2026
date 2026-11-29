<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/business.css')
    @endpush

    <section class="py-32 mt-32 bg-gray-200">
        <div class="w-full max-w-7xl mx-auto">
            <h1 class="text-white text-6xl">人と企業をつなぎ、可能性を広げる。</h1>
            <p>人材の力と現場の経験を活かし、企業が抱えるさまざまな課題に向き合います。人材支援から営業・プロモーション、研修、エンジニアリングまで、幅広いサービスを通じて企業の成長をサポートします。</p>
        </div>
    </section>

    <section>
        <div class="w-full max-w-7xl mx-auto">
            <h2>人の力で、ビジネスに新しい可能性を。</h2>
            <p>私たちウィズウィルは、人と企業、それぞれが持つ可能性を大切にしています。</p>
            <p>企業ごとに異なる課題やニーズに寄り添い、必要な人材の提供から現場での実践的なサポートまで、柔軟に対応します。</p>
            <p>一人ひとりの力を最大限に活かし、人と企業の双方にとって価値ある出会いと成長を生み出します。</p>
        </div>
    </section>

    <section>
        <div class="w-full max-w-7xl mx-auto">
            <div class="flex items-center gap-12">
                <div class="w-1/2">
                    <h3>人材派遣・人材支援事業</h3>
                    <h4>人と企業の、より良い出会いを。</h4>
                    <p>企業のニーズに合わせた人材の派遣・支援を通じて、さまざまな現場の人手不足や業務課題をサポートします。一人ひとりの能力を活かし、企業と働く人の双方にとって、より良い環境づくりを目指します。</p>
                </div>
                <div class="w-1/2">
                    <img src="https://images.openai.com/static-rsc-4/cxEXuDIdr1oyGQJ-TmSeigu9dCE8HvCRZfTyJXLtKxiRCAR_AerxdEbAndQx-AxVuiUJ4ZMd7tMHEuAbrBKbZfvFKvW1SneDDaOKk_K9Jmsm2_8dSwfOQe5qjhpEScCxi29JYvY8iEJ_0bDyVwVfCA0SRnfDAprHViRs3lOHRHLJnlLix17AjusxTN1iqVR8?purpose=fullsize" alt="">
                </div>
            </div>
        </div>
    </section>
    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
