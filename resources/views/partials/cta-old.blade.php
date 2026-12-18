    <section class="relative py-16 bg-black overflow-hidden">
        <div class="absolute inset-0 reveal-opacity">
            <video id="ctaVideo" class="w-full h-full object-cover opacity-75" src="{{ $videoUrl ?? 'https://www.pexels.com/download/video/8115105/' }}" alt="" autoplay loop muted loading="lazy">
        </div>

        <div class="absolute inset-0 backdrop-blur-[2px]"></div>

        <div class="relative mx-auto w-full max-w-5xl rounded-3xl px-6 text-center sm:px-10 lg:px-16">
            <div class="backdrop-blur-sm border-2 py-3 text-white">
                <h3 class="letter-reveal h2 font-bold text-shadow-sm">企業様からの<br>お問い合わせはこちら</h3>
            </div>

            <a href="{{ route('contact') }}" class="btn-primary-white mt-16">
                <span>お問い合わせ</span>
                <span class="icon">
                    <x-lucide-arrow-right />
                </span>
            </a>
        </div>

        <script>
            const video = document.getElementById("ctaVideo");
            video.playbackRate = 0.8;
        </script>
    </section>
