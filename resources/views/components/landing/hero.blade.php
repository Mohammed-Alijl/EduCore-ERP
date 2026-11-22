{{-- CMS_SECTION: hero | Editable: title, subtitle, background, cta_buttons --}}
@props(['cms' => null, 'visibleSections' => \App\Services\CMS\CmsService::LANDING_SECTIONS])

@php
    // Use CMS data if available, otherwise fall back to translations
    $heroTitle = $cms?->title ?: __('site.hero.headline');
    $heroSubtitle = $cms?->subtitle ?: __('site.hero.description');

    $previewMenu = [
        __('site.hero.menu_1'),
        __('site.hero.menu_2'),
        __('site.hero.menu_3'),
        __('site.hero.menu_4'),
        __('site.hero.menu_5'),
        __('site.hero.menu_6'),
        __('site.hero.menu_7'),
    ];
    $previewCounts = [
        ['value' => __('site.hero.count_1'), 'label' => __('site.hero.count_1_label')],
        ['value' => __('site.hero.count_2'), 'label' => __('site.hero.count_2_label')],
        ['value' => __('site.hero.count_3'), 'label' => __('site.hero.count_3_label')],
    ];
    $previewRecords = [
        ['name' => __('site.hero.record_1'), 'status' => __('site.hero.status_present'), 'absent' => false],
        ['name' => __('site.hero.record_2'), 'status' => __('site.hero.status_present'), 'absent' => false],
        ['name' => __('site.hero.record_3'), 'status' => __('site.hero.status_absent'), 'absent' => true],
        ['name' => __('site.hero.record_4'), 'status' => __('site.hero.status_present'), 'absent' => false],
    ];
    $scopeAreas = [
        ['icon' => 'layers', 'label' => __('site.hero.scope_1')],
        ['icon' => 'book-open', 'label' => __('site.hero.scope_2')],
        ['icon' => 'receipt', 'label' => __('site.hero.scope_3')],
        ['icon' => 'users', 'label' => __('site.hero.scope_4')],
    ];

    // The Arabic frame keeps the four areas left-to-right and moves the note
    // to the line end, so reverse the areas for RTL and let the DOM flow.
    $scopeItems = app()->getLocale() === 'ar' ? array_reverse($scopeAreas) : $scopeAreas;
    $scopeIconPaths = [
        'layers' => 'm12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z|m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65|m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65',
        'book-open' => 'M12 7v14|M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z',
        'receipt' => 'M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2|M9 7a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z|M22 21v-2a4 4 0 0 0-3-3.87|M16 3.13a4 4 0 0 1 0 7.75',
    ];
@endphp

<section id="hero" class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-[520px_minmax(0,1fr)] gap-12 lg:gap-14 items-center pt-16 sm:pt-20 lg:pt-[76px] pb-16">

            <!-- Hero message -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="flex flex-col gap-6">

                <!-- Section label -->
                <div class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                    <p class="text-[12px] font-semibold leading-normal text-school-600">
                        {{ __('site.hero.label') }}
                    </p>
                </div>

                <h1 class="font-display text-[44px] sm:text-[56px] ltr:lg:text-[64px] rtl:text-[40px] rtl:lg:text-[56px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                    {!! nl2br(e($heroTitle)) !!}
                </h1>

                <p class="text-[17px] leading-relaxed text-school-500">
                    {{ $heroSubtitle }}
                </p>

                <!-- Hero actions -->
                @if (in_array('contact', $visibleSections, true))
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#contact"
                        class="inline-flex items-center gap-4.5 h-13 px-[22px] bg-school-600 hover:bg-school-700 text-school-50 text-sm font-semibold rounded transition-colors duration-300">
                        {{ __('site.hero.cta_demo') }}
                        <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7">
                            </path>
                        </svg>
                    </a>
                    <a href="#contact"
                        class="inline-flex items-center gap-4.5 h-13 px-[22px] border border-school-200 hover:bg-school-100 text-school-900 text-sm font-semibold rounded transition-colors duration-300">
                        {{ __('site.hero.cta_team') }}
                        <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
                @endif

                <p class="text-[12px] leading-relaxed text-school-500">
                    {{ __('site.hero.note') }}
                </p>
            </div>

            <!-- School workspace preview -->
            <div class="bg-sage rounded-lg p-4 overflow-hidden">
                <div class="bg-white border border-school-200 rounded-md overflow-hidden">

                    <!-- Application bar -->
                    <div class="flex items-center justify-between px-5 py-3.5">
                        <div class="flex items-center gap-2">
                            <svg class="size-4 text-school-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M14 22v-4a2 2 0 1 0-4 0v4m8-12 3.447 1.724a1 1 0 0 1 .553.894V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7.382a1 1 0 0 1 .553-.894L6 10M18 5v17m4-16-7.106-3.553a2 2 0 0 0-1.788 0L6 6M6 5v17">
                                </path>
                                <circle cx="12" cy="11" r="2"></circle>
                            </svg>
                            <p class="text-[12px] font-semibold text-school-900">{{ __('site.hero.preview_school') }}</p>
                        </div>
                        <p class="bg-clay-soft text-clay text-[11px] font-medium px-2 py-1 rounded">
                            {{ __('site.hero.sample_data') }}
                        </p>
                    </div>

                    <div class="h-px bg-school-200"></div>

                    <!-- Application layout -->
                    <div class="flex items-stretch min-h-[420px]">

                        <!-- Workspace side menu -->
                        <div class="hidden lg:flex flex-col gap-2 w-[132px] shrink-0 bg-school-50 py-5 px-3">
                            <p class="text-[10px] leading-relaxed text-school-500">
                                {{ __('site.hero.workspace_label') }}
                            </p>
                            @foreach ($previewMenu as $index => $item)
                                <div
                                    class="px-2.5 py-2 rounded {{ $index === 2 ? 'bg-school-100 font-semibold text-school-600' : 'text-school-500' }}">
                                    <p class="text-[11px] leading-relaxed">{{ $item }}</p>
                                </div>
                            @endforeach
                        </div>

                        <!-- Attendance workspace -->
                        <div class="flex-1 min-w-0 p-4 sm:p-[22px] flex flex-col gap-4">
                            <div class="flex items-center justify-between">
                                <p class="text-xl font-semibold text-school-900">
                                    {{ __('site.hero.workspace_title') }}
                                </p>
                                <svg class="size-4 text-school-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <circle cx="12" cy="12" r="1"></circle>
                                    <circle cx="19" cy="12" r="1"></circle>
                                    <circle cx="5" cy="12" r="1"></circle>
                                </svg>
                            </div>

                            <p class="text-[11px] leading-relaxed text-school-500">
                                {{ __('site.hero.workspace_date') }}
                            </p>

                            <!-- Class selection -->
                            <div class="flex items-center gap-2">
                                <p class="bg-school-100 text-school-600 text-[11px] font-medium px-2 py-1 rounded">
                                    {{ __('site.hero.chip_1') }}
                                </p>
                                <p class="bg-school-100 text-school-600 text-[11px] font-medium px-2 py-1 rounded">
                                    {{ __('site.hero.chip_2') }}
                                </p>
                            </div>

                            <!-- Attendance summary -->
                            <div class="grid grid-cols-3 gap-2.5">
                                @foreach ($previewCounts as $count)
                                    <div class="bg-school-50 rounded p-2.5">
                                        <p class="text-[21px] font-semibold text-school-900">{{ $count['value'] }}</p>
                                        <p class="text-[10px] leading-relaxed text-school-500">{{ $count['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Class register -->
                            <div>
                                <div class="flex items-start justify-between text-[10px] text-school-500 py-1.5">
                                    <p>{{ __('site.hero.register_name') }}</p>
                                    <p>{{ __('site.hero.register_status') }}</p>
                                </div>
                                @foreach ($previewRecords as $record)
                                    <div class="flex items-center justify-between py-2">
                                        <p class="text-[11px] text-school-900">{{ $record['name'] }}</p>
                                        <p
                                            class="text-[11px] font-medium px-2 py-1 rounded {{ $record['absent'] ? 'bg-clay-soft text-clay' : 'bg-school-100 text-school-600' }}">
                                            {{ $record['status'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Export report -->
                            <div class="mt-auto flex items-center justify-between">
                                <p class="text-[10px] text-school-500">
                                    {{ __('site.hero.register_saved') }}
                                </p>
                                <p class="flex items-center gap-1 text-[11px] font-semibold text-school-600">
                                    <span class="sr-only">{{ __('site.hero.register_export') }}</span>
                                    {{ __('site.hero.register_export') }}
                                    <svg class="size-3.5 rtl:rotate-180" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 12h14m-7-7 7 7-7 7"></path>
                                    </svg>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preview caption -->
                <div class="flex items-center justify-between pt-3 px-1">
                    <p class="text-[10px] leading-relaxed text-school-500">
                        {{ __('site.hero.caption') }}
                    </p>
                    <div class="flex items-center gap-1" aria-hidden="true">
                        <span class="w-4 h-[5px] rounded-full bg-school-600"></span>
                        <span class="size-[5px] rounded-full bg-school-300"></span>
                        <span class="size-[5px] rounded-full bg-school-300"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Platform scope -->
    <div class="border-b border-school-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 py-6 text-[12px] leading-relaxed text-school-500">
                <p class="max-w-[220px] whitespace-pre-line">{{ __('site.hero.scope_note') }}</p>
                @foreach ($scopeItems as $area)
                    <span class="flex items-center gap-2.5">
                        <svg class="size-[18px] text-school-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            aria-hidden="true">
                            @foreach (explode('|', $scopeIconPaths[$area['icon']]) as $path)
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="{{ $path }}"></path>
                            @endforeach
                        </svg>
                        <span class="text-[13px] font-medium whitespace-nowrap text-school-900">{{ $area['label'] }}</span>
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</section>
