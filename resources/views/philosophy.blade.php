<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/philosophy.css')
    @endpush

    <!-- PAGE HEADER -->
    <section class="relative pt-32 pb-20 bg-brand-cream/90">
        <div class="relative mx-auto flex w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <h1 class="h1 letter-reveal w-full lg:w-1/2">私たちの理念</h1>

            <div class="reveal-opacity w-full md:w-3/4 lg:w-1/2" data-reveal-delay="0.2">
                <div class="arrow-image-composition">
                    <img class="arrow-image-decoration arrow-image-decoration-before" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                    <div class="arrow-image-mask" style="--arrow-image-mask: url('{{ asset('images/arrow-2.svg') }}')">
                        <img class="h-full w-full object-cover grayscale-100" src="{{ asset('images/employee-2.jpg') }}" alt="">
                    </div>
                    <img class="arrow-image-decoration arrow-image-decoration-after" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>

    <!-- INTRO -->
    <section class="py-20">
        <div class="w-full max-w-7xl mx-auto flex gap-12">
            <div class="w-1/2 reveal-up-stagger" data-reveal-delay="0.2">
                <h2 class="h2 letter-reveal">人の可能性を信じ、挑戦を支え、未来を彩る。</h2>
                <p class="text-lg leading-loose mt-12">
                    私たちは、人と企業、それぞれが持つ可能性を大切にしています。 人と人、人と企業をつなぎ、新しい挑戦と成長の機会を生み出す。一つひとつの出会いを大切にし、期待を超えるサービスを通じて、すべての人に感動を届けることを目指します。
                </p>

                {{-- <a class="btn-primary mt-12" href="#values">
                    <span class="icon"><x-lucide-chevron-right /></span>
                    詳しく見る
                </a> --}}
            </div>
        </div>
    </section>

    <!-- PURPOSE, MISSION, VISION -->
    <section class="py-20">
        <div class="w-full max-w-7xl mx-auto flex rounded-3xl overflow-hidden">
            <!-- PURPOSE -->
            <div class="flex-1 bg-orange-warm py-16 px-12 reveal-up-stagger" data-reveal-delay="0.2">
                <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">purpose</div>
                <h3 class="text-3xl font-bold">
                    人の可能性を信じ挑戦を支え、未来を彩る
                </h3>
                <p class="leading-loose mt-10">私たちが存在する理由。</p>
            </div>

            <!-- MISSION -->
            <div class="flex-1 bg-yellow-bright py-16 px-10 reveal-up-stagger" data-reveal-delay="0.4">
                <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">mission</div>
                <h3 class="text-3xl font-bold">
                    人を想い、期待を超え、<br>すべての人に感動を
                </h3>
                <p class="leading-loose mt-10">人と企業、それぞれが持つ可能性をつなぎ、新しい挑戦と成長の機会を生み出す。私たちは、ただ人と仕事をつなぐだけではなく、期待を超える仕事とサービスを通じて、新しい価値と感動を届け続けます。</p>
            </div>

            <!-- VISION -->
            <div class="flex-1 bg-brand-cream py-16 px-12 reveal-up-stagger" data-reveal-delay="0.6">
                <div class="font-display text-3xl text-gray-900/40 tracking-[0.2em] mb-8" aria-hidden="true">vision</div>
                <h3 class="text-3xl font-bold">
                    挑戦する人が輝き、可能性が広がり続ける社会へ
                </h3>
                <p class="leading-loose mt-10">一人ひとりが自分の可能性を信じ、挑戦できる社会へ。人と企業をつなぎ、新しい仕事や経験、出会いを生み出すことで、成長するきっかけをつくります。挑戦が成長につながり、成長が新たな感動を生み、その感動が次の可能性へつながっていく。私たちは、そんな未来を目指します。</p>
            </div>
        </div>
    </section>

    <!-- VALUES -->
    <section id="values" class="philosophy bg-white">
        <img class="absolute right-0 top-0 translate-y-1/3 z-0 opacity-10 w-[50vw]" src="{{ asset('images/arrow-1-filled.svg') }}" alt="">

        <div class="philosophy-inner w-full max-w-7xl mx-auto">

            <span class="eyebrow">OUR PHILOSOPHY</span>
            <h2 class="h2 letter-reveal mb-12">理念</h2>

            <div class="philosophy-section">
                <div class="philosophy-container">
                    <!-- 1. CHALLENGE -->
                    <div class="philosophy-row">
                        <div class="philosophy-content">
                            <h3>
                                <span class="philosophy-label">
                                    <span class="philosophy-number">01</span>
                                    <span class="philosophy-name">challeng<span class="text-orange-500">E</span></span>
                                </span>
                                <span class="philosophy-title block">挑戦</span>
                            </h3>
                            <p class="philosophy-copy">可能性を信じ、まず一歩踏み出そう。</p>
                            <p class="philosophy-copy">失敗を恐れず、新しいことに挑戦する。</p>
                            <p class="philosophy-copy">現状に満足せず、自ら考え、行動し、成長し続ける。</p>
                        </div>
                        <div class="philosophy-media">
                            <img class="philosophy-image" src="https://media.istockphoto.com/id/1438046959/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%81%BF%E3%82%93%E3%81%AA%E3%81%A7%E4%BB%B2%E8%89%AF%E3%81%8F%E5%83%8D%E3%81%8F%E3%83%99%E3%83%B3%E3%83%81%E3%83%A3%E3%83%BC%E4%BC%81%E6%A5%AD%E3%81%AE%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9.jpg?s=2048x2048&w=is&k=20&c=vTpTYJUEIXIyePRLkrMoC2BTUlxWtYv3B5FPTO8_unw=" alt="">
                        </div>
                    </div>

                    <!-- 2. INTEGRITY -->
                    <div class="philosophy-row">
                        <div class="philosophy-content">
                            <h3>
                                <span class="philosophy-label">
                                    <span class="philosophy-number">02</span>
                                    <span class="philosophy-name">integrit<span class="text-orange-500">Y</span></span>
                                </span>
                                <span class="philosophy-title block">誠実</span>
                            </h3>
                            <p class="philosophy-copy">人にも仕事にも、まっすぐ向き合おう。</p>
                            <p class="philosophy-copy">約束を守り、嘘やごまかしのない仕事をする。</p>
                            <p class="philosophy-copy">相手の立場を考え、責任を持った行動を積み重ねる。</p>
                        </div>
                        <div class="philosophy-media">
                            <img class="philosophy-image" src="https://media.istockphoto.com/id/2268375017/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9%E3%81%A7%E5%85%B1%E3%81%AB%E6%88%90%E5%8A%9F%E3%82%92%E7%A5%9D%E3%81%86%E5%A5%B3%E6%80%A7%E3%81%9F%E3%81%A1.jpg?s=2048x2048&w=is&k=20&c=qcT2rBpf84ZshX3Q-jqdRRUj2i9WWhmj5KHWYrkFyWI=" alt="">
                        </div>
                    </div>

                    <!-- 3. PASSION -->
                    <div class="philosophy-row">
                        <div class="philosophy-content">
                            <h3>
                                <span class="philosophy-label">
                                    <span class="philosophy-number">03</span>
                                    <span class="philosophy-name">passio<span class="text-orange-500">N</span></span>
                                </span>
                                <span class="philosophy-title block">情熱</span>
                            </h3>
                            <p class="philosophy-copy">仕事に想いを込め、本気で取り組む。</p>
                            <p class="philosophy-copy">「どうしたらもっと良くなるか」を考え、一歩先まで行動する。</p>
                            <p class="philosophy-copy">その情熱が、人を動かし、新しい価値を生み出す。</p>
                        </div>
                        <div class="philosophy-media">
                            <img class="philosophy-image" src="https://media.istockphoto.com/id/2151094994/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%B9%E3%83%BC%E3%83%84%E3%82%92%E7%9D%80%E3%81%9F%E7%94%B7%E5%A5%B3.jpg?s=2048x2048&w=is&k=20&c=lqSpqbuaFpMMLjsy53FFZavnrQPeSG1i3PbEQ1X2Z7g=" alt="">
                        </div>
                    </div>

                    <!-- 4. GRATITUDE -->
                    <div class="philosophy-row">
                        <div class="philosophy-content">
                            <h3>
                                <span class="philosophy-label">
                                    <span class="philosophy-number">04</span>
                                    <span class="philosophy-name">gratitud<span class="text-orange-500">E</span></span>
                                </span>
                                <span class="philosophy-title block">感謝</span>
                            </h3>
                            <p class="philosophy-copy">すべての出会いと支えに、感謝を忘れない。</p>
                            <p class="philosophy-copy">仕事は一人では成り立たない。</p>
                            <p class="philosophy-copy">仲間、お客様、取引先、関わるすべての人への「ありがとう」を大切にする。</p>
                        </div>
                        <div class="philosophy-media">
                            <img class="philosophy-image" src="https://media.istockphoto.com/id/2234460457/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E6%B4%97%E7%B7%B4%E3%81%95%E3%82%8C%E3%81%9F%E3%82%A2%E3%82%B8%E3%82%A2%E7%B3%BB%E3%83%9E%E3%83%AC%E3%83%BC%E3%82%B7%E3%82%A2%E4%BA%BA%E5%AE%9F%E6%A5%AD%E5%AE%B6%E3%81%AE%E8%82%96%E5%83%8F%E7%94%BB.jpg?s=2048x2048&w=is&k=20&c=PJLWjYBTd8I1R7dHtj7icTsWxyG71Qd2Ki_r1EWhrqk=" alt="">
                        </div>
                    </div>

                    <!-- 5. IMPRESSION -->
                    <div class="philosophy-row">
                        <div class="philosophy-content">
                            <h3>
                                <span class="philosophy-label">
                                    <span class="philosophy-number">05</span>
                                    <span class="philosophy-name">impressio<span class="text-orange-500">N</span></span>
                                </span>
                                <span class="philosophy-title block">感動</span>
                            </h3>
                            <p class="philosophy-copy">期待を超え、心を動かす仕事をしよう。</p>
                            <p class="philosophy-copy">言われたことをするだけで終わらず、相手の期待の一歩先へ。</p>
                            <p class="philosophy-copy">小さな気づきと行動を積み重ね、すべての人に感動を届ける。</p>
                        </div>
                        <div class="philosophy-media">
                            <img class="philosophy-image" src="https://media.istockphoto.com/id/860887548/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E8%8B%A5%E3%81%84%E6%97%A5%E6%9C%AC%E5%A5%B3%E6%80%A7%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9-%E3%83%AA%E3%83%BC%E3%83%80%E3%83%BC%E3%81%A8%E5%BD%BC%E5%A5%B3%E3%81%AE%E3%83%81%E3%83%BC%E3%83%A0.jpg?s=2048x2048&w=is&k=20&c=yOqRrRMQNTr-ObAV-13DlXQ7pawHe69_cRzXJ5LiNO8=" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta')

    @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush
</x-layouts.app>
