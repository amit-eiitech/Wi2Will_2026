<x-layouts.app title="Contact">
    @push('styles')
        @vite('resources/css/pages/contact.css')
    @endpush

    <section class="relative pt-32">
        <div class="w-full max-w-5xl mx-auto">
            <h1 class="h1 letter-reveal mb-12 text-center">お問い合わせ</h1>
        </div>
    </section>

    <section class="relative pb-20">
        <div class="w-full max-w-5xl mx-auto">
            <div class="flex rounded-2xl overflow-hidden">
                <!-- Left Panel - Contact Info -->
                <div class="w-1/3 flex flex-col">
                    <div class="flex-[40%] px-8 py-12 bg-orange-400">
                        <h3 class="text-4xl font-medium leading-snug tracking-tighter border-b pb-6">株式会社<br>ウィズウィル</h3>
                        <p class="text-lg leading-loose tracking-wider font-medium mt-6">
                            〒550-0005<br>
                            大阪市西区西本町3-1-43<br>
                            西本町ソーラービル701号B<br>
                            TEL: 06-4256-5245
                        </p>
                        {{-- <a class="link text-sm mt-8" href="https://www.google.com/maps/search/?api=1&query=大阪市西区西本町3-1-43" target="_blank" rel="noopener noreferrer">
                            Google Mapsで見る
                            <x-lucide-external-link class="size-4" />
                        </a> --}}
                    </div>

                    {{-- <div class="relative h-12 bg-orange-400">
                        <svg class="pointer-events-none absolute inset-x-0 top-0 z-0 h-full w-full" viewBox="0 0 1000 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                            <path class="fill-amber-400" d="M0 0 Q500 200 1000 0 L1000 100 L0 100 Z" />
                        </svg>
                    </div> --}}

                    {{-- <div class="flex-1 tracking-wider mt-auto bg-amber-400 px-8 py-12 space-y-6 flex flex-col justify-end">
                        <div class="flex gap-2 items-center">
                            <x-lucide-phone class="size-8 stroke-[1.25] inline" />
                            <span class="block text-2xl font-bold font-display">06-4256-5245</span>
                        </div>

                        <div class="flex gap-2 items-center">
                            <x-lucide-mail class="size-8 stroke-[1.25] inline" />
                            <span class="block text-2xl font-bold font-display">info@wi2will.com</span>
                        </div>
                    </div> --}}
                </div>

                <!-- Right-Panel - Contact form -->
                <div class="w-2/3 p-12 bg-brand-cream">
                    <livewire:contact-form />
                </div>
            </div>

            <div class="grow rounded-2xl overflow-hidden bg-black border border-olive-200 mt-12 h-120">
                <iframe src="https://www.google.com/maps?q=大阪市西区西本町3-1-43&output=embed" width="100%" height="100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </section>
</x-layouts.app>
