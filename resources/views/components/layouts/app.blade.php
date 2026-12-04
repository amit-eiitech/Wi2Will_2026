@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    @unless (app()->environment('production'))
        <meta name="robots" content="noindex, nofollow">
    @endunless

    @stack('styles')
</head>

<body class="min-h-screen flex flex-col">
    @include('partials.header')

    <main class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')

    <button id="scroll-to-top" class="scroll-to-top-button" type="button" aria-label="ページ上部へ戻る" aria-hidden="true" tabindex="-1">
        <x-lucide-chevrons-up class="size-5" aria-hidden="true" />
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    @stack('scripts')
    @livewireScripts

    @env('local')
        {{-- <script>
            window.addEventListener('beforeunload', () => {
                sessionStorage.setItem('dev_scroll_y', String(window.scrollY));
            });

            window.addEventListener('load', () => {
                const scrollY = sessionStorage.getItem('dev_scroll_y');
                if (scrollY !== null) {
                    window.scrollTo({
                        top: parseInt(scrollY, 10),
                        behavior: 'instant',
                    });
                    sessionStorage.removeItem('dev_scroll_y');
                }
            });
        </script> --}}
    @endenv
</body>

</html>
