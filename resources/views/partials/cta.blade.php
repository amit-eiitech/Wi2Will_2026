<section class="relative bg-orange-50">
    <div class="mx-6 mb-24 rounded-[2.5rem] bg-orange-dark text-white sm:mx-10 lg:mx-20">
        <div class="mx-auto grid min-h-[60vh] w-full max-w-7xl grid-cols-1 gap-10 px-6 py-6 sm:px-12 sm:py-12 lg:grid-cols-2 lg:gap-16">
            <div class="flex flex-col justify-center">
                <h3 class="h3 leading-snug">企業様からの<br>お問い合わせはこちら</h3>
                <p class="mt-6 text-xl leading-loose">人材に関するご相談も、お仕事探しについてのお問い合わせも、お気軽にご連絡ください。</p>
                <a href="{{ route('contact') }}" class="btn-primary-white mt-8 w-fit">
                    <span>お問い合わせはこちら</span>
                    <span class="icon">
                        <x-lucide-arrow-right />
                    </span>
                </a>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl bg-white p-8 text-brand-indigo sm:p-10">
                    <p class="mb-2 text-sm font-medium uppercase tracking-[0.2em] text-orange-dark">For companies</p>
                    <h4 class="text-2xl font-bold">企業のご担当者様へ</h4>
                    <p class="mt-4 leading-loose">人材派遣や各種サービスについてのご相談・ご依頼はこちらからお問い合わせください。</p>
                    <a href="{{ route('contact') }}" class="btn-primary-orange mt-6 w-full">
                        <span>企業様のお問い合わせ</span>
                        <span class="icon">
                            <x-lucide-arrow-right />
                        </span>
                    </a>
                </div>

                <div class="rounded-3xl bg-white p-8 text-brand-indigo sm:p-10">
                    <p class="mb-2 text-sm font-medium uppercase tracking-[0.2em] text-orange-dark">For job seekers</p>
                    <h4 class="text-2xl font-bold">お仕事をお探しの方へ</h4>
                    <p class="mt-4 leading-loose">お仕事や応募についてのご質問・ご相談はこちらからお気軽にお問い合わせください。</p>
                    <a href="{{ route('contact') }}" class="btn-primary-orange mt-6 w-full">
                        <span>お仕事のご相談はこちら</span>
                        <span class="icon">
                            <x-lucide-arrow-right />
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
