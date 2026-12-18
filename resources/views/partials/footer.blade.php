<footer class="relative pt-16 lg:pt-20 pb-6 overflow-hidden">

    {{-- Background wave --}}
    {{-- <img class="absolute bottom-0 left-0 right-0 w-full" src="{{ asset('images/wave-1.svg') }}" alt="" aria-hidden="true"> --}}

    {{-- <div class="absolute inset-0">
        <img class="w-full h-full object-bottom object-cover opacity-50" src="https://media.istockphoto.com/id/841883638/photo/panoramic-modern-cityscape-in-tokyo-japan-mix-hand-drawn-sketch-illustration.jpg?s=2048x2048&w=is&k=20&c=151ECEl4jdqLccgH9zCVKmwZEx0x6nknfZkkdMLbzc4=" alt="">
    </div>
    <div class="absolute inset-0 bg-orange-dark/50"></div> --}}

    <div class="relative w-full max-w-7xl mx-auto">
        <div class="flex flex-col gap-12 px-6 md:px-12 lg:flex-row lg:gap-16">
            <div>
                <img class="mb-6 h-18 drop-shadow-lg" src="{{ asset('images/brand-logo.png') }}" alt="株式会社wi2 will">
                <div class="space-y-6 sm:ms-4">
                    <div class="mb-4 text-lg font-semibold tracking-wider">株式会社ウィズウィル</div>
                    <p class="leading-loose text-sm">
                        〒550-0005<br>大阪市西区西本町3-1-43<br>西本町ソーラービル701B号<br>TEL: 06-4256-5245
                    </p>
                </div>
            </div>

            <div class="grow">
                <nav class="mb-12">
                    <ul class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-4 sm:gap-y-8 lg:grid-cols-3">
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('philosophy') }}">
                                <span class="block">理念</span>
                                <span class="font-display text-xs text-orange-600">- PHILOSOPHY</span>
                            </a>
                        </li>
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('business') }}">
                                <span class="block">事業内容</span>
                                <span class="font-display text-xs text-orange-600">- BUSINESS</span>
                            </a>
                        </li>
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('company-profile') }}">
                                <span class="block">会社概要</span>
                                <span class="font-display text-xs text-orange-600">- COMPANY</span>
                            </a>
                        </li>
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('recruit') }}">
                                <span class="block">採用情報</span>
                                <span class="font-display text-xs text-orange-600">- RECRUIT</span>
                            </a>
                        </li>
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('contact') }}">
                                <span class="block">お問い合わせ</span>
                                <span class="font-display text-xs text-orange-600">- CONTACT</span>
                            </a>
                        </li>
                        <li>
                            <a class="block px-4 tracking-widest" href="{{ route('privacy-policy') }}">
                                <span class="block">プライバシーポリシー</span>
                                <span class="font-display text-xs text-orange-600">- PRIVACY POLICY</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="flex justify-between px-4">
                    <div class="flex items-center gap-5">
                        <a href="https://www.instagram.com/wi2will?igsh=MWtwdDh2ZDB5NTBoag%3D%3D" class="size-10 p-1.5 bg-black rounded-full opacity-80 transition-opacity duration-300 hover:opacity-100" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <img src="{{ asset('images/svgs/instagram.svg') }}" alt="Instagram">
                        </a>
                        <a href="https://x.com/wi2will?s=21" class="size-10 p-2 bg-black rounded-full opacity-80 transition-opacity duration-300 hover:opacity-100" target="_blank" rel="noopener noreferrer" aria-label="X">
                            <img src="{{ asset('images/svgs/x.svg') }}" alt="Twitter-X">
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="font-display text-xs tracking-[0.25em] text-center mt-6">©WI2WILL</div>
    </div>
</footer>
