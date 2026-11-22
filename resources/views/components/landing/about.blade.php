{{-- CMS_SECTION: about | Editable: title, subtitle --}}
@props(['cms' => null])

@php
    $aboutTitle = $cms?->title ?: __('site.about.control.title');
    $aboutIntro = $cms?->subtitle ?: __('site.about.control.intro');

    $safeguards = __('site.about.control.safeguards');
    $records = __('site.about.control.preview.records');

    $historyIconPaths = 'M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8|M3 3v5h5|M12 7v5l4 2';
@endphp

<section id="about" class="bg-school-600 py-16 lg:py-[88px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-data="scrollReveal()" x-intersect.once="reveal()"
            :class="shown ? 'animate-fade-up' : 'opacity-0'"
            class="grid items-center gap-10 lg:grid-cols-[520px_minmax(0,672px)] lg:gap-[88px]">

            <!-- Section story -->
            <div class="min-w-0 flex flex-col gap-[25px]">
                <div class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                    <p class="text-[12px] font-semibold leading-normal text-school-200 ltr:tracking-[1.6px]">
                        {{ __('site.about.control.label') }}
                    </p>
                </div>

                <h2 class="font-display text-[34px] sm:text-[42px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-50">
                    {!! nl2br(e($aboutTitle)) !!}
                </h2>

                <p class="text-[15px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-200">
                    {{ $aboutIntro }}
                </p>

                <div class="flex flex-col gap-5">
                    @foreach ($safeguards as $safeguard)
                        <div class="flex flex-col gap-[5px]">
                            <p class="text-[15px] font-semibold ltr:leading-[1.55] rtl:leading-[1.65] text-school-50">
                                {{ $safeguard['title'] }}
                            </p>
                            <p class="text-[13px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-200">
                                {{ $safeguard['desc'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Activity history preview -->
            <div class="min-w-0 bg-school-50 rounded-lg p-[26px] flex flex-col gap-6">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[18px] font-semibold ltr:leading-[1.55] rtl:leading-[1.65] text-school-900">
                        {{ __('site.about.control.preview.header') }}
                    </p>
                    <p class="bg-clay-soft text-clay text-[11px] font-medium px-2 py-1 rounded whitespace-nowrap">
                        {{ __('site.hero.sample_data') }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <p class="bg-school-100 text-school-600 text-[11px] font-medium px-[9px] py-1 rounded whitespace-nowrap">
                        {{ __('site.about.control.preview.filter_role') }}
                    </p>
                    <p class="bg-school-100 text-school-600 text-[11px] font-medium px-[9px] py-1 rounded whitespace-nowrap">
                        {{ __('site.about.control.preview.filter_date') }}
                    </p>
                </div>

                <div class="flex flex-col">
                    @foreach ($records as $record)
                        <div class="border-t border-school-200 flex items-center gap-[14px] py-5">
                            <span aria-hidden="true"
                                class="size-[34px] rounded-[5px] bg-school-100 grid place-items-center shrink-0">
                                <svg class="size-[17px] text-school-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    @foreach (explode('|', $historyIconPaths) as $path)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="{{ $path }}"></path>
                                    @endforeach
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1 flex flex-col gap-1">
                                <p class="text-[13px] font-medium leading-[1.55] text-school-900">{{ $record['action'] }}</p>
                                <p class="text-[11px] leading-[1.55] text-school-500">{{ $record['actor'] }}</p>
                            </div>
                            <p class="text-[11px] leading-[1.55] text-school-500 whitespace-nowrap">{{ $record['time'] }}</p>
                        </div>
                    @endforeach
                </div>

                <p class="text-[11px] leading-[1.55] text-school-500">
                    {{ __('site.about.control.preview.caption') }}
                </p>
            </div>
        </div>
    </div>
</section>
