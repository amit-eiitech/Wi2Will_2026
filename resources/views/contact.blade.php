<x-layouts.app title="Contact">
    @push('styles')
        @vite('resources/css/pages/contact.css')
    @endpush
    <section class="relative pt-32 pb-12">
        <div class="w-full max-w-6xl mx-auto">
            <h1 class="text-6xl font-bold mb-12">お問い合わせ</h1>
        </div>
    </section>

    <section class="relative py-20 bg-brand-cream">
        <div class="w-full max-w-6xl mx-auto flex gap-12">
            <div class="w-2/5 tracking-wider space-y-6">
                <div class="bg-amber-500 p-8 rounded-2xl">
                    <x-lucide-smartphone class="size-10 stroke-[1.25] inline" />
                    <span>お電話ください</span>
                    <span class="block text-3xl font-bold mt-3 ml-2 font-display">06-4256-5245</span>
                </div>

                <div class="bg-yellow-400 p-8 rounded-2xl">
                    <x-lucide-mail class="size-10 stroke-[1.25] inline" />
                    <span>メールでお問い合わせください</span>
                    <span class="block text-3xl font-bold mt-3 ml-2 font-display">info@wi2will.com</span>
                </div>
            </div>

            <!-- contact form -->
            <div class="w-3/5">
                <div class="max-w-xl mx-auto">
                    <livewire:contact-form />
                </div>
            </div>
        </div>
    </section>

    <!-- ACCESS -->
    <section class="py-24 bg-gray-900 text-brand-cream">
        <div class="w-full max-w-6xl mx-auto px-6">
            <div class="flex gap-12">
                <div>
                    <div class="mb-12">
                        <span class="text-sm tracking-[0.2em] text-orange-600">ACCESS</span>
                        <h2 class="mt-3 text-3xl md:text-4xl font-bold">アクセス</h2>
                        <p class="mt-4">株式会社ウィズウィルへのアクセス情報です。 </p>
                    </div>

                    <h3 class="text-2xl font-bold">株式会社ウィズウィル</h3>
                    <p class="mt-4 leading-loose">
                        〒550-0005<br>
                        大阪市西区西本町3-1-43<br>
                        西本町ソーラービル701号B
                    </p>
                    <p class="mt-4">
                        TEL: 06-4256-5245
                    </p>
                    <a href="https://www.google.com/maps/search/?api=1&query=大阪市西区西本町3-1-43" target="_blank" rel="noopener noreferrer" class="link mt-8">
                        Google Mapsで見る
                        <x-lucide-external-link class="size-4" />
                    </a>
                </div>

                <div class="grow rounded-2xl overflow-hidden bg-white">
                    <iframe src="https://www.google.com/maps?q=大阪市西区西本町3-1-43&output=embed" width="100%" height="100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="bg-amber-400 py-12">
        <div class="w-full max-w-6xl mx-auto">
            <div class="w-full aspect-video rounded-2xl overflow-hidden">
                <iframe width="100%" height="100%" loading="lazy" src="https://maps.google.com/maps?q=%E5%A4%A7%E9%98%AA%E5%B8%82%E8%A5%BF%E5%8C%BA%E8%A5%BF%E6%9C%AC%E7%94%BA3-1-43%20%E8%A5%BF%E6%9C%AC%E7%94%BA%E3%82%BD%E3%83%BC%E3%83%A9%E3%83%BC%E3%83%93%E3%83%AB701B%E5%8F%B7&amp;t=m&amp;z=17&amp;output=embed&amp;iwloc=near" title="大阪市西区西本町3-1-43 西本町ソーラービル701B号" aria-label="大阪市西区西本町3-1-43 西本町ソーラービル701B号"></iframe>
            </div>
        </div>
    </section> --}}


    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
