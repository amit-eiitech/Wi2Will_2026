@props(['title' => config('app.name')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">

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
        <x-lucide-arrow-up class="size-7" aria-hidden="true" />
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Google Fonts -->
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Zen+Kaku+Gothic+New&display=swap" rel="stylesheet"> --}}


    <script>
        (function(d) {
            var config = {
                    kitId: 'tbt4jun',
                    scriptTimeout: 3000,
                    async: true
                },
                h = d.documentElement,
                t = setTimeout(function() {
                    h.className = h.className.replace(/\bwf-loading\b/g, "") + " wf-inactive";
                }, config.scriptTimeout),
                tk = d.createElement("script"),
                f = false,
                s = d.getElementsByTagName("script")[0],
                a;
            h.className += " wf-loading";
            tk.src = 'https://use.typekit.net/' + config.kitId + '.js';
            tk.async = true;
            tk.onload = tk.onreadystatechange = function() {
                a = this.readyState;
                if (f || a && a != "complete" && a != "loaded") return;
                f = true;
                clearTimeout(t);
                try {
                    Typekit.load(config)
                } catch (e) {}
            };
            s.parentNode.insertBefore(tk, s)
        })(document);
    </script>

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
