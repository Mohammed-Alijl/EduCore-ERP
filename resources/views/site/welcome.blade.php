{{-- School Landing Page - CMS Ready --}}
<x-landing.layout>
    {{-- Navigation --}}
    <x-landing.nav :visible-sections="$sectionOrder" />

    {{-- CMS-powered sections, rendered in database order --}}
    @foreach($sectionOrder as $key)
        @switch($key)
            @case('hero')
                <x-landing.hero :cms="$cmsSections['hero'] ?? null" :visible-sections="$sectionOrder" />
                @break
            @case('features')
                <x-landing.features :cms="$cmsSections['features'] ?? null" />
                @break
            @case('operations')
                <x-landing.operations :cms="$cmsSections['operations'] ?? null" />
                @break
            @case('programs')
                <x-landing.programs :cms="$cmsSections['programs'] ?? null" />
                @break
            @case('about')
                <x-landing.about :cms="$cmsSections['about'] ?? null" />
                @break
            @case('faq')
                <x-landing.faq :cms="$cmsSections['faq'] ?? null" :visible-sections="$sectionOrder" />
                @break
            @case('contact')
                <x-landing.contact :cms="$cmsSections['contact'] ?? null" />
                @break
            @case('footer')
                <x-landing.footer :cms="$cmsSections['footer'] ?? null" :visible-sections="$sectionOrder" />
                @break
        @endswitch
    @endforeach
</x-landing.layout>
