{{-- CMS_SECTION: footer | Editable: title, subtitle --}}
@props(['cms' => null, 'visibleSections' => \App\Services\CMS\CmsService::LANDING_SECTIONS])

@php
    $brand = $cms?->title ?: setting('school_name');
    $description = $cms?->subtitle ?: __('site.footer.madar.description');
    $landingUrl = request()->routeIs('privacy-policy', 'terms-of-service', 'cookie-policy') ? route('landing-page') : '';
    $groups = [
        'explore' => ['academic' => $landingUrl.'#operations', 'exams' => $landingUrl.'#operations', 'finance' => $landingUrl.'#operations', 'people' => $landingUrl.'#about'],
        'sign_in' => ['admin' => route('admin.login'), 'staff' => route('admin.login'), 'student' => route('login'), 'guardian' => route('guardian.login')],
        'talk' => ['demo' => $landingUrl.'#contact', 'contact' => $landingUrl.'#contact', 'faq' => $landingUrl.'#faq'],
    ];
    $groups = array_filter(array_map(fn ($links) => array_filter($links,
        fn ($url) => ! str_contains($url, '#') || in_array(explode('#', $url, 2)[1], $visibleSections, true)
    ), $groups));
    $groups = app()->getLocale() === 'ar' ? array_reverse($groups, true) : $groups;
    $year = date('Y');
    $year = app()->getLocale() === 'ar' ? strtr($year, ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩']) : $year;
@endphp

<footer id="footer" class="pt-16 pb-[30px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-11">
        <div class="grid sm:grid-cols-2 lg:grid-cols-[380px_repeat(3,minmax(0,1fr))] gap-10 lg:gap-16">
            <div class="flex flex-col items-start gap-5">
                <a href="{{ route('landing-page') }}" class="inline-flex items-center gap-2.5">
                    @if (setting()->logo_url)
                        <img src="{{ setting()->logo_url }}" alt="{{ $brand }}" class="size-8 object-contain">
                    @else
                        <span aria-hidden="true" class="size-8 bg-school-600 rounded-[5px] flex items-center justify-center gap-[3px] shrink-0">
                            <span class="w-1 h-4 bg-school-50"></span>
                            <span class="w-1 h-[21px] bg-school-50"></span>
                            <span class="w-1 h-[13px] bg-school-50"></span>
                        </span>
                    @endif
                    <span class="text-[25px] font-semibold text-school-900 ltr:tracking-tight">{{ $brand }}</span>
                </a>
                <p class="text-[14px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">{!! nl2br(e($description)) !!}</p>
                <a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale() === 'ar' ? 'en' : 'ar', route('landing-page'), [], true) }}"
                    class="text-[12px] font-medium text-school-600 hover:underline">{{ __('site.footer.madar.language_link') }}</a>
            </div>
            @foreach ($groups as $heading => $links)
                <div class="flex flex-col gap-[13px] text-[12px] ltr:leading-[1.55] rtl:leading-[1.65]">
                    <h3 class="font-semibold text-school-900">{{ __('site.footer.madar.'.$heading) }}</h3>
                    @foreach ($links as $label => $url)
                        <a href="{{ $url }}" class="text-school-500 hover:text-school-600 hover:underline">{{ __('site.footer.madar.'.$label) }}</a>
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="h-px bg-school-200" aria-hidden="true"></div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[11px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">
            <p>{{ __('site.footer.madar.copyright', ['year' => $year, 'name' => $brand]) }}</p>
            <div class="flex flex-wrap gap-6">
                @foreach (['privacy' => 'privacy-policy', 'terms' => 'terms-of-service', 'cookie' => 'cookie-policy'] as $label => $route)
                    <a href="{{ route($route) }}" class="hover:text-school-600 hover:underline">{{ __('site.footer.madar.'.$label) }}</a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
