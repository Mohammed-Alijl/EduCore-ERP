{{-- CMS_SECTION: programs | Editable: title, subtitle --}}
@props(['cms' => null])

@php
    $programsTitle = $cms?->title ?: __('site.programs.title');
    $programsIntro = $cms?->subtitle ?: __('site.programs.intro');

    $roles = [
        __('site.programs.role_1'),
        __('site.programs.role_2'),
        __('site.programs.role_3'),
        __('site.programs.role_4'),
    ];
    $roleRoutes = ['admin.login', 'admin.login', 'login', 'guardian.login'];

    $roleIconMarkup = [
        'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="4" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="10" rx="1"></rect><rect width="7" height="4" x="3" y="15" rx="1"></rect>',
        'presentation' => '<path d="M2 3h20"></path><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"></path><path d="m7 21 5-5 5 5"></path>',
        'book-open' => '<path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"></path>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M9 7a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
    ];
@endphp

<section id="programs" class="bg-school-100 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-[42px]">

            <!-- Section introduction -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="grid items-center gap-10 lg:grid-cols-[700px_minmax(0,1fr)] lg:gap-20">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-2.5">
                        <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                        <p class="text-[12px] font-semibold leading-normal text-school-600 ltr:tracking-[1.6px]">
                            {{ __('site.programs.label') }}
                        </p>
                    </div>
                    <h2 class="font-display text-[34px] sm:text-[42px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                        {{ $programsTitle }}
                    </h2>
                </div>
                <p class="text-[15px] leading-[1.55] text-school-500">
                    {{ $programsIntro }}
                </p>
            </div>

            <!-- Role portal cards -->
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($roles as $role)
                    <article class="border-t border-school-600 pt-6 pb-2 flex flex-col gap-[17px]">
                        <svg class="size-[26px] text-school-600 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"
                            aria-hidden="true">
                            {!! $roleIconMarkup[$role['icon']] !!}
                        </svg>
                        <div class="flex flex-col gap-2">
                            <h3 class="text-[21px] font-semibold text-school-900">{{ $role['name'] }}</h3>
                            <p class="text-[12px] font-medium text-school-600">{{ $role['subtitle'] }}</p>
                            <p class="text-[14px] leading-[1.55] text-school-500">{{ $role['description'] }}</p>
                        </div>
                        <a href="{{ route($roleRoutes[$loop->index]) }}" class="text-[13px] font-semibold leading-[1.55] text-school-600 hover:underline">{{ $role['link'] }}</a>
                    </article>
                @endforeach
            </div>

            <!-- Access footnote -->
            <p x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="text-[12px] leading-[1.55] text-school-500">
                {{ __('site.programs.footnote') }}
            </p>
        </div>
    </div>
</section>
