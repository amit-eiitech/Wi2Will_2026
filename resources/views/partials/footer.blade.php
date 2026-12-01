<footer class="relative overflow-hidden bg-linear-to-r from-gray-300 to-gray-200 pt-16 pb-12">
    {{-- <img class="absolute -left-10 -top-10 z-0 opacity-20 w-[25vw]" src="{{ asset('images/arrow-1-filled.svg') }}" alt=""> --}}
    <img class="absolute -right-10 -bottom-1/2 z-0 opacity-20 grayscale w-[55vw]" src="{{ asset('images/arrow-1-filled.svg') }}" alt="">

    <div class="relative w-full max-w-5xl mx-auto flex">
        <div class="w-1/3">
            <img class="h-16 mb-4" src="{{ asset('images/brand.png') }}" alt="">
            <div class="ms-4 space-y-8">
                <div class="text-xl font-semibold tracking-wider mb-4">株式会社ウィズウィル</div>
                <p class="tracking-wider leading-relaxed">
                    〒550-0005<br>大阪市西区西本町3-1-43<br>西本町ソーラービル701B号<br>TEL: 06-4256-5245
                </p>
            </div>
        </div>

        <div class="w-3/4 flex flex-col">
            <nav class="grow mt-6">
                <ul class="flex flex-row flex-wrap gap-2">
                    <li class="flex-1">
                        <a class="block px-4 tracking-widest" href="{{ route('philosophy') }}">
                            <span class="block">理念</span>
                            <span class="text-xs text-orange-600">- PHILOSOPHY</span>
                        </a>
                    </li>
                    <li class="flex-1">
                        <a class="block px-4 tracking-widest" href="{{ route('business') }}">
                            <span class="block">事業内容</span>
                            <span class="text-xs text-orange-600">- BUSINESS</span>
                        </a>
                    </li>
                    <li class="flex-1">
                        <a class="block px-4 tracking-widest" href="{{ route('company-profile') }}">
                            <span class="block">会社概要</span>
                            <span class="text-xs text-orange-600">- COMPANY</span>
                        </a>
                    </li>
                    <li class="flex-1">
                        <a class="block px-4 tracking-widest" href="{{ route('recruit') }}">
                            <span class="block">採用情報</span>
                            <span class="text-xs text-orange-600">- RECRUIT</span>
                        </a>
                    </li>
                    <li class="flex-1">
                        <a class="block px-4 tracking-widest" href="{{ route('contact') }}">
                            <span class="block">採用情報</span>
                            <span class="text-xs text-orange-600">- CONTACT</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <a href="{{ route('privacy-policy') }}" class="block py-1.5 px-2 text-sm">プライバシーポリシー</a>

            <div class="flex justify-between border-t border-gray-400/50 pt-3">
                <div class="text-xs tracking-[0.25em] text-gray-600 px-2">©WI2WILL</div>
                <div class="flex items-center gap-5">
                    <a href="https://www.instagram.com/wi2will?igsh=MWtwdDh2ZDB5NTBoag%3D%3D" class="size-10 p-1.5 bg-black rounded-full" target="_blank">
                        <img src="{{ asset('images/svgs/instagram.svg') }}" alt="">
                    </a>
                    <a href="https://x.com/wi2will?s=21" class="size-10 p-2 bg-black rounded-full" target="_blank">
                        <img src="{{ asset('images/svgs/x.svg') }}" alt="">
                    </a>
                    <a href="https://x.com/wi2will?s=21" class="size-10 p-2 bg-black rounded-full" target="_blank">
                        <img src="" alt="">
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
