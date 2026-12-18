@if ($jobDepartments->isNotEmpty())
    <div class="mt-12 grid md:grid-cols-[16rem_minmax(0,1fr)] rounded-2xl overflow-hidden bg-gray-100" data-job-tabs>
        <div class="flex overflow-x-auto md:flex-col md:overflow-visible" role="tablist" aria-label="部署で求人を絞り込む">
            @foreach ($jobDepartments as $department => $departmentJobs)
                @php
                    $panelId = 'job-department-' . $loop->index;
                    $tabId = 'job-tab-' . $loop->index;
                @endphp
                <button type="button" class="job-department-tab shrink-0 px-8 py-6 text-left transition-colors" id="{{ $tabId }}" role="tab" aria-controls="{{ $panelId }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-job-tab>
                    <span class="block">{{ $department }}</span>
                    {{-- <span class="mt-1 block text-sm font-normal text-orange-warm">{{ $departmentJobs->count() }}件</span> --}}
                </button>
            @endforeach
        </div>

        <div class="min-w-0 p-8">
            @foreach ($jobDepartments as $department => $departmentJobs)
                @php
                    $panelId = 'job-department-' . $loop->index;
                    $tabId = 'job-tab-' . $loop->index;
                @endphp
                <div id="{{ $panelId }}" role="tabpanel" aria-labelledby="{{ $tabId }}" tabindex="0" data-job-panel @unless ($loop->first) hidden @endunless>
                    <div class="flex flex-wrap gap-4">
                        @foreach ($departmentJobs as $jobPost)
                            <article class="flex w-full min-w-64 items-center justify-between gap-6 overflow-hidden rounded-full bg-white pl-8 pr-4 py-4 sm:w-[calc(50%-0.5rem)]">
                                <div class="min-w-0">
                                    <h3 class="text-lg font-semibold leading-snug">{{ $jobPost->title }}</h3>
                                    @if ($jobPost->employment_type)
                                        <p class="mt-2 text-sm text-gray-600">{{ $jobPost->employment_type->getLabel() }}</p>
                                    @endif
                                </div>

                                <a class="btn-icon-orange" href="{{ route('recruit.jobs.show', $jobPost->slug) }}" aria-label="{{ $jobPost->title }}の詳細を見る">
                                    <x-lucide-arrow-right aria-hidden="true" />
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <p class="mt-12 rounded-2xl bg-white p-8 text-center text-gray-600">現在公開中の求人はありません。</p>
@endif
