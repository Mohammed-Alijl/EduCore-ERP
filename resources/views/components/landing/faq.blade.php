{{-- CMS_SECTION: faq | Editable: title, subtitle, items[] --}}
@props(['cms' => null, 'visibleSections' => \App\Services\CMS\CmsService::LANDING_SECTIONS])

@php
    $faqTitle = $cms?->title ?: __('site.faq.lead');
    $faqIntro = $cms?->subtitle ?: __('site.faq.intro');

    $storedItems = data_get($cms?->content, 'items');
    $cmsItems = collect(is_array($storedItems) ? $storedItems : [])
        ->filter(fn ($item) => is_array($item))
        ->map(fn ($item) => array_map(fn ($value) => is_string($value) ? trim($value) : '', $item))
        ->map(fn ($item) => [
            'question' => ($item['question_'.app()->getLocale()] ?? '') ?: ($item['question_en'] ?? ''),
            'answer' => ($item['answer_'.app()->getLocale()] ?? '') ?: ($item['answer_en'] ?? ''),
        ])->filter(fn ($item) => $item['question'] !== '' || $item['answer'] !== '')->values()->all();
    $items = $cmsItems ?: __('site.faq.items');
@endphp

<section id="faq" class="py-16 lg:py-[88px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-data="scrollReveal()" x-intersect.once="reveal()"
            :class="shown ? 'animate-fade-up' : 'opacity-0'"
            class="flex flex-col gap-10 lg:flex-row lg:gap-20 items-start">

            <!-- FAQ introduction -->
            <div class="w-full lg:w-[360px] shrink-0 flex flex-col gap-[22px] items-start">
                <div class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                    <p class="text-[12px] font-semibold leading-normal text-school-600 ltr:tracking-[1.6px]">
                        {{ __('site.faq.label') }}
                    </p>
                </div>

                <h2 class="font-display text-[34px] sm:text-[42px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                    {!! nl2br(e($faqTitle)) !!}
                </h2>

                <p class="text-[15px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">
                    {{ $faqIntro }}
                </p>

                @if (in_array('contact', $visibleSections, true))
                <a href="#contact"
                    class="text-[13px] font-semibold ltr:leading-[1.55] rtl:leading-[1.65] text-school-600 hover:underline">
                    {{ __('site.faq.contact_link') }}
                </a>
                @endif
            </div>

            <!-- Questions and answers -->
            <div class="min-w-0 flex-1 flex flex-col">
                @foreach ($items as $item)
                    <div class="border-t border-school-200 py-[21px] flex flex-col gap-[13px]">
                        <div class="flex items-center gap-5">
                            <p
                                class="flex-1 min-w-0 text-[17px] font-medium ltr:leading-[1.55] rtl:leading-[1.65] text-school-900">
                                {{ $item['question'] }}
                            </p>
                            <svg class="size-[17px] shrink-0 text-school-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M5 12h14"></path>
                            </svg>
                        </div>
                        <p class="text-[14px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">
                            {{ $item['answer'] }}
                        </p>
                    </div>
                @endforeach
                <div class="h-px bg-school-200" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</section>
