<x-layouts.app title="Recruit">
    {{-- @push('styles')
        @vite('resources/css/pages/philosophy.css')
    @endpush --}}
    <section class="relative pt-32 pb-20">
        <div class="absolute inset-0 overflow-hidden">
            <img class="w-full h-full object-cover object-top" src="https://media.istockphoto.com/id/2269418264/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E6%9D%B1%E4%BA%AC%E5%95%86%E6%A5%AD%E8%A1%97%E3%81%A7%E4%BD%9C%E6%A5%AD%E3%83%90%E3%83%83%E3%82%B0%E3%82%92%E6%8C%81%E3%81%A3%E3%81%A6%E9%80%9A%E5%8B%A4%E3%81%99%E3%82%8B%E6%97%A5%E6%9C%AC%E3%81%AE%E5%AE%9F%E6%A5%AD%E5%AE%B6.jpg?s=2048x2048&w=is&k=20&c=F-ZJQBpS8QCcJNcn_TV7h7F0r3aaynbvd1nl21A_thE=" alt="">
        </div>
        <div class="relative w-full max-w-7xl mx-auto text-white">
            <h1 class="text-6xl font-bold tracking-wider">採用情報</h1>
            <h2 class="text-3xl mt-10">あなたの可能性を、次のステージへ。</h2>
            <p class="max-w-lg text-xl mt-8">新しい仕事、新しい経験、新しい自分との出会い。ウィズウィルは、一人ひとりの想いや可能性を大切にし、自分らしく成長できる働き方をサポートします。</p>
        </div>
    </section>

    <section class="relative py-20">
        <div class="w-full max-w-7xl mx-auto flex items-center gap-12">
            <div class="w-1/2">
                <img class="w-full max-w-100 h-full object-contain mx-auto" src="{{ asset('images/character.jpg') }}" alt="">
            </div>

            <div class="w-1/2">
                <h2 class="letter-reveal text-5xl font-semibold leading-snug">仕事との出会いが、新しい可能性をつくる。</h2>
                <div class="mt-8 max-w-xl leading-loose space-y-6 text-xl reveal-up-stagger" data-reveal-delay="0.2">
                    <p>仕事を選ぶことは、これからの自分を選ぶこと。どんな仕事が自分に合っているのか、どんな経験を積んでいきたいのか。その答えは、一人ひとり違います。</p>
                    <p>ウィズウィルは、あなたの希望や個性に寄り添いながら、新しい仕事への挑戦をサポートします。経験の有無だけではなく、これから成長したいという気持ちも大切にしています。</p>
                </div>
            </div>
        </div>
    </section>

    <section class="relative py-20">

    </section>
    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
