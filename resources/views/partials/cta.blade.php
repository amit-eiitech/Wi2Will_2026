    <section class="relative py-24 bg-black overflow-hidden">
        <div class="absolute inset-0 reveal-opacity">
            {{-- <img class="w-full h-full object-cover opacity-60 blur-[2px]" src="https://images.pexels.com/photos/8171182/pexels-photo-8171182.jpeg" alt=""> --}}
            <video class="w-full h-full object-cover opacity-70" src="https://www.pexels.com/download/video/8115105/" alt="" autoplay loop muted loading="lazy">
        </div>
        <div class="relative w-full max-w-5xl mx-auto text-white p-16 rounded-3xl flex flex-col justify-center text-center">
            <h3 class="text-6xl font-semibold text-shadow-md letter-reveal">さあ、手を取り合いましょう</h3>
            <div>
                <p class="text-2xl mt-8">
                    <span class="inline-block reveal-up">力を合わせれば、</span>
                    <span class="inline-block reveal-opacity highlight" data-reveal-delay="0.5">より良い未来を築くことができます。</span>
                </p>
                <a class="reveal-up btn-pill mt-12 mx-auto" href="{{ route('contact') }}">お問い合わせ</a>
            </div>
        </div>
    </section>
