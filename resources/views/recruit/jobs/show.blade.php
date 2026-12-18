<x-layouts.app title="{{ $jobPost->title }} | 採用情報">
    @push('styles')
        @vite('resources/css/pages/recruit.css')
    @endpush

    <section class="relative py-32">
        <div class="mx-auto w-full max-w-5xl px-6">
            <a class="link" href="{{ route('recruit') }}">
                <x-lucide-chevron-left class="size-4" />
                求人一覧へ戻る
            </a>

            @if ($jobPost->department)
                <p class="eyebrow mt-12">{{ $jobPost->department }}</p>
            @endif
            <h1 class="job-page-title mt-6">{{ $jobPost->title }}</h1>
        </div>
    </section>

    <section class="relative py-16 md:py-24 bg-orange-300">
        <div class="w-full max-w-5xl mx-auto grid gap-12 bg-white p-12 rounded-4xl lg:grid-cols-[minmax(0,1fr)_20rem]">
            <article class="space-y-12">
                @if ($jobPost->description)
                    <section>
                        <h2 class="text-2xl font-semibold">仕事内容</h2>
                        <div class="job-description mt-6 ">
                            {!! str($jobPost->description)->sanitizeHtml() !!}
                        </div>
                    </section>
                @endif

                @if ($jobPost->requirements)
                    <section>
                        <h2 class="text-2xl font-semibold">応募条件</h2>
                        <ul class="mt-6 list-disc space-y-3 pl-6 leading-loose">
                            @foreach ($jobPost->requirements as $requirement)
                                <li>{{ $requirement }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if ($applicationUrl)
                    <x-button-primary-orange href="{{ $applicationUrl }}" icon="arrow-right" label="この求人に応募する" class="mt-12" />
                @endif
            </article>

            <aside class="h-full rounded-xl bg-amber-50 p-8">
                <h2 class="text-xl font-semibold">募集要項</h2>
                <dl class="mt-6 grid gap-6">
                    @if ($jobPost->employment_type)
                        <div class="flex items-start gap-3">
                            <x-lucide-briefcase-business class="mt-0.5 size-5 shrink-0 text-orange-500" aria-hidden="true" />
                            <div>
                                <dt class="text-sm text-orange-500">雇用形態</dt>
                                <dd class="mt-1">{{ $jobPost->employment_type->getLabel() }}</dd>
                            </div>
                        </div>
                    @endif
                    @if ($jobPost->location)
                        <div class="flex items-start gap-3">
                            <x-lucide-map-pin class="mt-0.5 size-5 shrink-0 text-orange-500" aria-hidden="true" />
                            <div>
                                <dt class="text-sm text-orange-500">勤務地</dt>
                                <dd class="mt-1">{{ $jobPost->location }}</dd>
                            </div>
                        </div>
                    @endif
                    @if ($jobPost->salary_range)
                        <div class="flex items-start gap-3">
                            <x-lucide-banknote class="mt-0.5 size-5 shrink-0 text-orange-500" aria-hidden="true" />
                            <div>
                                <dt class="text-sm text-orange-500">給与</dt>
                                <dd class="mt-1">{{ $jobPost->salary_range }}</dd>
                            </div>
                        </div>
                    @endif
                    @if ($jobPost->application_closes_at)
                        <div class="flex items-start gap-3">
                            <x-lucide-calendar-days class="mt-0.5 size-5 shrink-0 text-orange-500" aria-hidden="true" />
                            <div>
                                <dt class="text-sm text-orange-500">応募締切</dt>
                                <dd class="mt-1">{{ $jobPost->application_closes_at->format('Y年m月d日') }}</dd>
                            </div>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </section>
</x-layouts.app>
