{{-- CMS_SECTION: features | Editable: title, subtitle, steps --}}
@props(['cms' => null])

@php
    // Use CMS data if available, otherwise fall back to translations
    $featuresTitle = $cms?->title ?: __('site.features.title');
    $featuresIntro = $cms?->subtitle ?: __('site.features.intro');

    $steps = [
        [
            'number' => '01',
            'icon' => 'layers',
            'title' => __('site.features.step_1_title'),
            'description' => __('site.features.step_1_desc'),
            'chain' => __('site.features.step_1_chain'),
        ],
        [
            'number' => '02',
            'icon' => 'calendar-days',
            'title' => __('site.features.step_2_title'),
            'description' => __('site.features.step_2_desc'),
            'chain' => __('site.features.step_2_chain'),
        ],
        [
            'number' => '03',
            'icon' => 'clipboard-check',
            'title' => __('site.features.step_3_title'),
            'description' => __('site.features.step_3_desc'),
            'chain' => __('site.features.step_3_chain'),
        ],
    ];

    $stepIconPaths = [
        'layers' => 'm12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z|m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65|m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65',
        'calendar-days' => 'M8 2v4|M16 2v4|M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z|M3 10h18|M8 14h.01|M12 14h.01|M16 14h.01|M8 18h.01|M12 18h.01|M16 18h.01',
        'clipboard-check' => 'M9 2h6a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1Z|M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2|m9 14 2 2 4-4',
    ];

    $storedItems = data_get($cms?->content, 'items');
    $cmsSteps = collect(is_array($storedItems) ? $storedItems : [])
        ->filter(fn ($item) => is_array($item))
        ->map(fn ($item) => array_map(fn ($value) => is_string($value) ? trim($value) : '', $item))
        ->map(fn ($item) => [
            'icon' => isset($stepIconPaths[$item['icon'] ?? '']) ? $item['icon'] : 'layers',
            'title' => ($item['title_'.app()->getLocale()] ?? '') ?: ($item['title_en'] ?? ''),
            'description' => ($item['desc_'.app()->getLocale()] ?? '') ?: ($item['desc_en'] ?? ''),
            'chain' => ($item['chain_'.app()->getLocale()] ?? '') ?: ($item['chain_en'] ?? ''),
        ])
        ->filter(fn ($step) => $step['title'] !== '' || $step['description'] !== '' || $step['chain'] !== '')
        ->values()->map(fn ($step, $index) => ['number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)] + $step)->all();
    if ($cmsSteps) {
        $steps = $cmsSteps;
    }
@endphp

<section id="features" class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-10 lg:gap-[42px]">

            <!-- Section introduction -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="grid gap-10 lg:grid-cols-[650px_minmax(0,1fr)] lg:gap-20">
                <div class="flex flex-col gap-[18px]">
                    <div class="flex items-center gap-2.5">
                        <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                        <p class="text-[12px] font-semibold leading-normal text-school-600 ltr:tracking-[1.6px]">
                            {{ __('site.features.label') }}
                        </p>
                    </div>
                    <h2 class="font-display text-[34px] sm:text-[42px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                        {!! nl2br(e($featuresTitle)) !!}
                    </h2>
                </div>
                <p class="text-[16px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500 lg:pt-[40px]">
                    {{ $featuresIntro }}
                </p>
            </div>

            <!-- Workflow steps -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="grid gap-px sm:grid-cols-3 lg:gap-0">
                @foreach ($steps as $step)
                    <article
                        class="border-y border-school-200 p-[26px] flex flex-col gap-[19px] bg-school-50 sm:bg-transparent">
                        <div class="flex items-center justify-between">
                            <p class="text-[13px] font-semibold text-clay">{{ $step['number'] }}</p>
                            <svg class="size-[23px] text-school-600 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" aria-hidden="true">
                                @foreach (explode('|', $stepIconPaths[$step['icon']]) as $path)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="{{ $path }}"></path>
                                @endforeach
                            </svg>
                        </div>
                        <h3 class="text-[21px] ltr:font-medium rtl:font-semibold ltr:leading-[1.55] rtl:leading-[1.65] text-school-900">
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-[14px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">
                            {{ $step['description'] }}
                        </p>
                        <p class="text-[11px] font-medium text-school-600">{{ $step['chain'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
