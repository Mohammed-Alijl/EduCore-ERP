{{-- CMS_SECTION: operations | Editable: title, subtitle --}}
@props(['cms' => null])

@php
    $operationsTitle = $cms?->title ?: __('site.operations.title');

    $modules = [
        [
            'kicker' => __('site.operations.module_1.kicker'),
            'title' => __('site.operations.module_1.title'),
            'description' => __('site.operations.module_1.description'),
            'details' => [
                __('site.operations.module_1.detail_1'),
                __('site.operations.module_1.detail_2'),
                __('site.operations.module_1.detail_3'),
            ],
            'preview' => 'timetable',
        ],
        [
            'kicker' => __('site.operations.module_2.kicker'),
            'title' => __('site.operations.module_2.title'),
            'description' => __('site.operations.module_2.description'),
            'details' => [
                __('site.operations.module_2.detail_1'),
                __('site.operations.module_2.detail_2'),
                __('site.operations.module_2.detail_3'),
            ],
            'preview' => 'exam',
        ],
        [
            'kicker' => __('site.operations.module_3.kicker'),
            'title' => __('site.operations.module_3.title'),
            'description' => __('site.operations.module_3.description'),
            'details' => [
                __('site.operations.module_3.detail_1'),
                __('site.operations.module_3.detail_2'),
                __('site.operations.module_3.detail_3'),
            ],
            'preview' => 'account',
        ],
    ];

    $timetable = [
        'section' => __('site.operations.module_1.preview.section'),
        'view' => __('site.operations.module_1.preview.view'),
        'days' => __('site.operations.module_1.preview.days'),
        'resources' => __('site.operations.module_1.preview.resources'),
    ];

    $exam = [
        'assess_label' => __('site.operations.module_2.preview.assess_label'),
        'assess_chip' => __('site.operations.module_2.preview.assess_chip'),
        'breadcrumb' => __('site.operations.module_2.preview.breadcrumb'),
        'question' => __('site.operations.module_2.preview.question'),
        'options' => __('site.operations.module_2.preview.options'),
        'result_name' => __('site.operations.module_2.preview.result_name'),
        'result_sub' => __('site.operations.module_2.preview.result_sub'),
        'result_score' => __('site.operations.module_2.preview.result_score'),
    ];

    $account = [
        'student_name' => __('site.operations.module_3.preview.student_name'),
        'student_sub' => __('site.operations.module_3.preview.student_sub'),
        'status' => __('site.operations.module_3.preview.status'),
        'lines' => __('site.operations.module_3.preview.lines'),
        'balance_label' => __('site.operations.module_3.preview.balance_label'),
        'balance_amount' => __('site.operations.module_3.preview.balance_amount'),
        'receipt' => __('site.operations.module_3.preview.receipt'),
    ];

    $iconPaths = [
        'check' => 'M20 6 9 17l-5-5',
        'video' => 'm22 8-6 4 6 4V8Z|M2 8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2Z',
        'receipt' => 'M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z',
    ];
@endphp

<section id="operations" class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-16">

            <!-- Section heading -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="flex flex-col gap-4">
                <div class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                    <p class="text-[12px] font-semibold leading-normal text-school-600 ltr:tracking-[1.6px]">
                        {{ __('site.operations.label') }}
                    </p>
                </div>
                <h2 class="font-display text-[34px] sm:text-[42px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                    {!! nl2br(e($operationsTitle)) !!}
                </h2>
            </div>

            @foreach ($modules as $module)
                @php($flip = $loop->iteration % 2 === 0)
                @php($previewOrder = $flip ? 'lg:order-first ' : '')

                <div x-data="scrollReveal()" x-intersect.once="reveal()"
                    :class="shown ? 'animate-fade-up' : 'opacity-0'"
                    class="grid items-center gap-10 {{ $flip ? 'lg:grid-cols-[minmax(0,692px)_500px]' : 'lg:grid-cols-[500px_minmax(0,692px)]' }} lg:gap-[88px]">

                    <!-- Module story -->
                    <div class="min-w-0">
                        <div class="flex flex-col gap-[21px]">
                            <p class="text-[13px] font-semibold text-clay">{{ $module['kicker'] }}</p>
                            <h3
                                class="font-display text-[28px] sm:text-[36px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                                {!! nl2br(e($module['title'])) !!}
                            </h3>
                            <p class="text-[16px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">
                                {{ $module['description'] }}
                            </p>
                            <ul class="flex flex-col gap-[13px]">
                                @foreach ($module['details'] as $detail)
                                    <li class="flex items-start gap-[11px]">
                                        <svg class="size-4 mt-[2px] text-school-600 shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="{{ $iconPaths['check'] }}"></path>
                                        </svg>
                                        <span
                                            class="text-[13px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-900">{{ $detail }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    @if ($module['preview'] === 'timetable')
                        <!-- Timetable preview -->
                        <div class="{{ $previewOrder }}min-w-0 bg-sage rounded-lg p-[26px]">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[14px] font-semibold text-school-900">
                                    {{ __('site.operations.module_1.preview.header') }}
                                </p>
                                <p
                                    class="bg-clay-soft text-clay text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap">
                                    {{ __('site.hero.sample_data') }}
                                </p>
                            </div>

                            <div
                                class="bg-white border border-school-200 rounded p-5 mt-[18px] flex flex-col gap-[19px]">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[12px] font-semibold text-school-900">{{ $timetable['section'] }}</p>
                                    <p class="text-[12px] text-school-500">{{ $timetable['view'] }}</p>
                                </div>

                                <div class="grid grid-cols-3 gap-2">
                                    @foreach ($timetable['days'] as $day)
                                        <div class="flex flex-col gap-2">
                                            <p class="text-center text-[12px] font-medium text-school-500">
                                                {{ $day['name'] }}
                                            </p>
                                            @foreach ($day['periods'] as $i => $period)
                                                <div
                                                    class="rounded-[3px] p-[10px] flex flex-col gap-1 {{ $i === 0 ? 'bg-school-100' : 'bg-school-50' }}">
                                                    <p class="text-[11px] leading-[1.55] text-school-500">
                                                        {{ $period['time'] }}</p>
                                                    <p class="text-[12px] font-semibold text-school-900">
                                                        {{ $period['subject'] }}</p>
                                                    <p class="text-[11px] leading-[1.55] text-school-500">
                                                        {{ $period['teacher'] }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="size-4 text-school-600 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        @foreach (explode('|', $iconPaths['video']) as $path)
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="{{ $path }}"></path>
                                        @endforeach
                                    </svg>
                                    <p class="text-[13px] text-school-600">{{ $timetable['resources'] }}</p>
                                </div>
                            </div>
                        </div>
                    @elseif ($module['preview'] === 'exam')
                        <!-- Exam preview -->
                        <div class="{{ $previewOrder }}min-w-0 bg-sage rounded-lg p-[26px]">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[14px] font-semibold text-school-900">
                                    {{ __('site.operations.module_2.preview.header') }}
                                </p>
                                <p
                                    class="bg-clay-soft text-clay text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap">
                                    {{ __('site.hero.sample_data') }}
                                </p>
                            </div>

                            <div
                                class="bg-white border border-school-200 rounded p-[22px] mt-[18px] flex flex-col gap-[19px]">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[14px] font-semibold text-school-900">{{ $exam['assess_label'] }}</p>
                                    <p
                                        class="bg-school-100 text-school-600 text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap">
                                        {{ $exam['assess_chip'] }}
                                    </p>
                                </div>

                                <p class="text-[12px] leading-[1.55] text-school-500">{{ $exam['breadcrumb'] }}</p>

                                <p class="text-[16px] font-semibold text-school-900">{{ $exam['question'] }}</p>

                                <div class="flex flex-col gap-2.5">
                                    @foreach ($exam['options'] as $option)
                                        <div
                                            class="flex items-center gap-2.5 rounded px-3 py-2.5 {{ $option['selected'] ? 'bg-school-100' : 'bg-school-50' }}">
                                            @if ($option['selected'])
                                                <span
                                                    class="size-[17px] rounded-full bg-school-600 grid place-items-center shrink-0">
                                                    <svg class="size-[10px] text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="3.5" d="{{ $iconPaths['check'] }}"></path>
                                                    </svg>
                                                </span>
                                            @else
                                                <span class="size-[17px] rounded-full border border-school-200 shrink-0"></span>
                                            @endif
                                            <p class="text-[13px] text-school-900">{{ $option['label'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex items-end justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-[14px] font-semibold text-school-900">
                                            {{ $exam['result_name'] }}
                                        </p>
                                        <p class="text-[12px] leading-[1.55] text-school-500 mt-1">
                                            {{ $exam['result_sub'] }}
                                        </p>
                                    </div>
                                    <p class="text-[30px] font-semibold text-school-600 whitespace-nowrap">
                                        {{ $exam['result_score'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Student account preview -->
                        <div class="{{ $previewOrder }}min-w-0 bg-sage rounded-lg p-[26px]">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[14px] font-semibold text-school-900">
                                    {{ __('site.operations.module_3.preview.header') }}
                                </p>
                                <p
                                    class="bg-clay-soft text-clay text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap">
                                    {{ __('site.hero.sample_data') }}
                                </p>
                            </div>

                            <div
                                class="bg-white border border-school-200 rounded p-[22px] mt-[18px] flex flex-col gap-[17px]">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-[18px] font-semibold text-school-900">
                                            {{ $account['student_name'] }}
                                        </p>
                                        <p class="text-[12px] leading-[1.55] text-school-500 mt-0.5">
                                            {{ $account['student_sub'] }}
                                        </p>
                                    </div>
                                    <p
                                        class="bg-school-100 text-school-600 text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap shrink-0">
                                        {{ $account['status'] }}
                                    </p>
                                </div>

                                <div class="h-px bg-school-200"></div>

                                <div class="flex flex-col gap-2.5">
                                    @foreach ($account['lines'] as $line)
                                        <div class="flex items-center justify-between gap-3 text-[12px] leading-[1.55]">
                                            <p class="text-school-500">{{ $line['label'] }}</p>
                                            <p class="text-school-900">{{ $line['amount'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div
                                    class="bg-school-100 rounded p-[14px] flex items-center justify-between gap-3">
                                    <p class="text-[14px] font-semibold text-school-900">
                                        {{ $account['balance_label'] }}
                                    </p>
                                    <p class="text-[28px] font-semibold text-school-600 whitespace-nowrap">
                                        {{ $account['balance_amount'] }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <svg class="size-4 text-school-600 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="{{ $iconPaths['receipt'] }}"></path>
                                    </svg>
                                    <p class="text-[13px] text-school-600">{{ $account['receipt'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                @if (! $loop->last)
                    <div class="border-t border-school-200" aria-hidden="true"></div>
                @endif
            @endforeach
        </div>
    </div>
</section>
