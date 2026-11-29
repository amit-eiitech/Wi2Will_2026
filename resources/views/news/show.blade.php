<x-layouts.app title="{{ $news->title }}">
    {{-- @push('styles')
        @vite('resources/css/pages/philosophy.css')
    @endpush --}}
    <section class="py-32">
        <div class="w-full max-w-7xl mx-auto">
            <h1>{{ $news->title }}</h1>
        </div>
    </section>
    {{-- @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush --}}
</x-layouts.app>
