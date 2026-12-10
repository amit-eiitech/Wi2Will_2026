<x-layouts.app title="Recruit">
    @push('styles')
        @vite('resources/css/pages/recruit.css')
    @endpush

    <!-- PAGE HEADER -->
    <section class="relative pt-32 pb-20 bg-brand-cream/90">
        <div class="relative mx-auto flex w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <h1 class="h1 letter-reveal w-full lg:w-1/2">採用情報</h1>

            <div class="reveal-opacity w-full md:w-3/4 lg:w-1/2">
                <div class="arrow-image-composition">
                    <img class="arrow-image-decoration arrow-image-decoration-before" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                    <div class="arrow-image-mask" style="--arrow-image-mask: url('{{ asset('images/arrow-2.svg') }}')">
                        <img class="h-full w-full object-cover grayscale-100" src="https://images.pexels.com/photos/8441790/pexels-photo-8441790.jpeg" alt="">
                    </div>
                    <img class="arrow-image-decoration arrow-image-decoration-after" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>

    <!-- Scrolling marquee -->
    <section class="relative overflow-hidden bg-orange-400 py-6">
        <div class="recruit-marquee-viewport overflow-hidden px-12">
            <div class="recruit-marquee-track flex w-max items-center text-4xl font-bold font-display tracking-widest text-white/50">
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

    <!-- Introduction -->
    <section class="relative py-20">
        <div class="mx-auto flex w-full max-w-7xl flex-col-reverse items-start gap-8 px-6 md:flex-row md:gap-12">
            <div class="w-full md:w-[40%]">
                <h2 class="h2 letter-reveal">仕事との出会いが、新しい可能性をつくる。</h2>
                <div class="mt-8 max-w-xl leading-loose space-y-6 text-lg" data-reveal-delay="0.2">
                    <p>仕事を選ぶことは、これからの自分を選ぶこと。どんな仕事が自分に合っているのか、どんな経験を積んでいきたいのか。その答えは、一人ひとり違います。</p>
                    <p>ウィズウィルは、あなたの希望や個性に寄り添いながら、新しい仕事への挑戦をサポートします。経験の有無だけではなく、これから成長したいという気持ちも大切にしています。</p>
                </div>
            </div>

            <div class="w-full md:w-[60%]">
                <img class="h-full w-full object-cover rounded-2xl reveal-opacity" data-reveal-delay="0.3" src="https://media.istockphoto.com/id/2182650232/photo/portrait-of-a-young-business-woman.jpg?s=2048x2048&w=is&k=20&c=GoF-0VXZ16LmfYOKRfAoBSQ9eIKJm8yGd7wyvX2OoRE=" alt="">
            </div>
        </div>
    </section>

    <!-- Wi2Will in figures -->
    <section class="relative py-20">
        <div class="mx-auto w-full max-w-7xl px-6">
            <div class="flex justify-center">
                <div>
                    <div class="eyebrow">wi2will in figures</div>
                    <h2 class="h2 letter-reveal">数字で分かるウィズウイル</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 mt-12 reveal-up-stagger">
                <!-- Men vs Women -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">男女比</h3>
                    <div class="grid grid-cols-2 gap-6 justify-items-center items-end mt-8">
                        <div class="text-center w-full">
                            <x-lucide-mars class="size-28 mx-auto text-orange-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">74.2%</span>
                            <span class="block text-3xl font-normal text-black mt-4">男性</span>
                        </div>
                        <div class="text-center w-full">
                            <x-lucide-venus class="size-28 mx-auto text-amber-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">25.8%</span>
                            <span class="block text-3xl font-normal text-black mt-4">女性</span>
                        </div>
                    </div>
                </div>

                <!-- Average age -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">平均年齢</h3>
                    <div class="flex justify-center items-end mt-8">
                        <div class="text-center">
                            <x-lucide-heart class="size-24 mx-auto text-orange-400 fill-orange-400" />
                            <span class="block text-7xl font-display font-normal text-black mt-4">33<span class="text-3xl ml-2">歳</span></span>
                        </div>
                    </div>
                </div>

                <!-- Average overtime -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">平均残業時間</h3>
                    <div class="flex justify-center items-end mt-8">
                        <div class="text-center">
                            <x-lucide-clock-fading class="size-24 mx-auto text-orange-400" />
                            <span class="block text-7xl font-display font-normal text-black mt-4">2<span class="text-3xl ml-2">時間</span></span>
                        </div>
                    </div>
                </div>

                <!-- Dog vs Cat -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">犬派・猫派</h3>
                    <div class="grid grid-cols-2 gap-6 justify-items-center items-end mt-8">
                        <div class="text-center w-full">
                            <x-lucide-dog class="size-24 mx-auto text-orange-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">69%</span>
                            <span class="block text-3xl font-normal text-black mt-4">犬派</span>
                        </div>
                        <div class="text-center w-full">
                            <x-lucide-cat class="size-24 mx-auto text-amber-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">31%</span>
                            <span class="block text-3xl font-normal text-black mt-4">猫派</span>
                        </div>
                    </div>
                </div>

                <!-- Morning vs Night -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">朝型・夜型</h3>
                    <div class="grid grid-cols-2 gap-6 justify-items-center items-end mt-8">
                        <div class="text-center w-full">
                            <x-lucide-sun class="size-24 mx-auto text-orange-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">34%</span>
                            <span class="block text-3xl font-normal text-black mt-4">朝型</span>
                        </div>
                        <div class="text-center w-full">
                            <x-lucide-moon class="size-24 mx-auto text-amber-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">66%</span>
                            <span class="block text-3xl font-normal text-black mt-4">夜型</span>
                        </div>
                    </div>
                </div>

                <!-- Indoor vs Outdoor -->
                <div class="p-8 rounded-4xl flex flex-col bg-brand-cream/50">
                    <h3 class="text-2xl text-center font-bold bg-orange-400 text-white rounded-full px-4 py-2.5 tracking-widest">インドア・アウトドア</h3>
                    <div class="grid grid-cols-2 gap-6 justify-items-center items-end mt-8">
                        <div class="text-center w-full">
                            <x-lucide-house-heart class="size-24 mx-auto text-orange-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">59%</span>
                            <span class="block text-2xl font-normal text-black mt-4">インドア</span>
                        </div>
                        <div class="text-center w-full">
                            <x-lucide-sport-shoe class="size-24 mx-auto text-amber-400" />
                            <span class="block text-5xl font-display font-normal text-black mt-4">41%</span>
                            <span class="block text-2xl font-normal text-black mt-4">アウトドア</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job listing -->
    <section id="job-postings" class="relative bg-brand-cream/50 py-20">
        <div class="mx-auto w-full max-w-7xl px-6">
            <div class="max-w-3xl">
                <p class="eyebrow">CAREER OPPORTUNITIES</p>
                <h2 class="h2 letter-reveal">募集中の求人</h2>
                <p class="mt-6 text-lg leading-loose">ウィズウィルで、新しい一歩を踏み出しませんか。仕事内容や募集条件をご確認ください。</p>
            </div>

            @if ($jobPosts->isNotEmpty())
                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3 reveal-up-stagger">
                    @foreach ($jobPosts as $jobPost)
                        <article class="flex h-full flex-col gap-8 rounded-2xl border border-orange-200 bg-white p-8">
                            <div>
                                @if ($jobPost->department)
                                    <p class="inline px-2.5 py-1 rounded-full tracking-wider text-white bg-orange-400">{{ $jobPost->department }}</p>
                                @endif
                                <h3 class="mt-3 text-2xl font-semibold leading-snug">{{ $jobPost->title }}</h3>
                            </div>

                            <dl class="grid gap-3">
                                @if ($jobPost->employment_type)
                                    <div class="flex flex-wrap gap-x-3">
                                        <dt class="font-semibold text-gray-600">雇用形態</dt>
                                        <dd>{{ $jobPost->employment_type->getLabel() }}</dd>
                                    </div>
                                @endif
                                @if ($jobPost->location)
                                    <div class="flex flex-wrap gap-x-3">
                                        <dt class="font-semibold text-gray-600">勤務地</dt>
                                        <dd>{{ $jobPost->location }}</dd>
                                    </div>
                                @endif
                                @if ($jobPost->salary_range)
                                    <div class="flex flex-wrap gap-x-3">
                                        <dt class="font-semibold text-gray-600">給与</dt>
                                        <dd>{{ $jobPost->salary_range }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <a class="link mt-auto text-sm" href="{{ route('recruit.jobs.show', $jobPost->slug) }}">
                                求人詳細を見る
                                <x-lucide-chevron-right class="size-4" aria-hidden="true" />
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-12 rounded-2xl bg-white p-8 text-center text-gray-600">現在公開中の求人はありません。</p>
            @endif
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/pages/recruit.js')
    @endpush
</x-layouts.app>


{{-- <p class="text-3xl mt-10">あなたの可能性を、次のステージへ。</p> --}}

{{-- <div class="arrow-image-composition arrow-image-composition-portrait w-full md:w-1/2">
                <img class="arrow-image-decoration arrow-image-decoration-before" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
                <div class="arrow-image-portrait">
                    <img class="h-full w-full object-cover" src="https://media.istockphoto.com/id/2182650232/photo/portrait-of-a-young-business-woman.jpg?s=2048x2048&w=is&k=20&c=GoF-0VXZ16LmfYOKRfAoBSQ9eIKJm8yGd7wyvX2OoRE=" alt="">
                </div>
                <img class="arrow-image-decoration arrow-image-decoration-after" src="{{ asset('images/arrow-2.svg') }}" alt="" aria-hidden="true">
            </div> --}}

{{-- <p class="max-w-lg text-xl mt-8">新しい仕事、新しい経験、新しい自分との出会い。ウィズウィルは、一人ひとりの想いや可能性を大切にし、自分らしく成長できる働き方をサポートします。</p>
                <a class="btn-primary mt-8" href="">
                    <span class="icon">
                        <x-lucide-chevron-right />
                    </span>
                    すべての求人を見る
                </a> --}}
