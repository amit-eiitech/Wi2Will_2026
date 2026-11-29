<x-layouts.app title="Company Profile">
    @push('styles')
        @vite('resources/css/pages/company.css')
    @endpush

    <section class="relative pt-32 pb-12">
        <div class="relative w-full max-w-7xl mx-auto flex items-center gap-12">
            <img class="max-h-80" src="{{ asset('images/character.jpg') }}" alt="">
            <h1 class="text-6xl font-bold">会社概要</h1>
        </div>
    </section>

    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
