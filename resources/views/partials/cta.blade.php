    <section class="relative py-16 bg-black overflow-hidden">
        <div class="absolute inset-0 reveal-opacity">
            <video id="ctaVideo" class="w-full h-full object-cover opacity-75" src="{{ $videoUrl ?? 'https://www.pexels.com/download/video/8115105/' }}" alt="" autoplay loop muted loading="lazy">
        </div>

        <div class="absolute inset-0 backdrop-blur-[2px]"></div>

        <div class="relative w-full max-w-5xl mx-auto text-white px-16 rounded-3xl flex flex-col justify-center text-center">
            <div class="backdrop-blur-sm border-2 py-3">
                <h3 class="letter-reveal h2 font-bold text-shadow-sm">企業様からの<br>お問い合わせはこちら</h3>
            </div>
            <a class="reveal-up btn-pill mt-12 mx-auto" href="{{ route('contact') }}">お問い合わせ</a>
        </div>

        <script>
            const video = document.getElementById("ctaVideo");
            video.playbackRate = 0.8;
        </script>
    </section>
