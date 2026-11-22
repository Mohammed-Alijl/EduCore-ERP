{{-- CMS_SECTION: navigation | Editable: logo, links, buttons --}}
<nav x-data="navbar"
    :class="{
        '-translate-y-full': hidden,
        'bg-school-50/95 backdrop-blur-md border-school-200 shadow-sm': scrolled,
        'bg-transparent border-transparent': !scrolled
    }"
    class="fixed top-0 start-0 end-0 z-50 transition-all duration-500">

    <!-- Main navigation row -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 lg:h-24">
            <!-- Monogram & wordmark -->
            <a href="{{ route('landing-page') }}" class="flex items-center gap-2.5 group">
                @if (setting()->logo_url)
                    <img src="{{ setting()->logo_url }}" alt="{{ setting('school_name') }}"
                        class="h-9 w-9 object-contain transition-transform duration-300 group-hover:scale-105">
                @else
                    <span aria-hidden="true"
                        class="size-8 bg-school-600 rounded flex items-center justify-center gap-[3px] shrink-0">
                        <span class="w-1 h-4 bg-school-50 rounded-full"></span>
                        <span class="w-1 h-[21px] bg-school-50 rounded-full"></span>
                        <span class="w-1 h-[13px] bg-school-50 rounded-full"></span>
                    </span>
                @endif
                <span class="text-[25px] leading-none font-semibold text-school-900 ltr:tracking-tight whitespace-nowrap">
                    {{ setting('school_name') }}
                </span>
            </a>

            <!-- Desktop links -->
            <div class="hidden lg:flex items-center gap-7 text-[13px] text-school-900">
                <a href="#features" class="hover:text-school-600 transition-colors duration-300">
                    {{ __('site.nav.platform') }}
                </a>
                <a href="#programs" class="hover:text-school-600 transition-colors duration-300">
                    {{ __('site.nav.portals') }}
                </a>
                <a href="#faq" class="hover:text-school-600 transition-colors duration-300">
                    {{ __('site.nav.faqs') }}
                </a>
                <a href="#contact" class="hover:text-school-600 transition-colors duration-300">
                    {{ __('site.nav.contact') }}
                </a>
            </div>

            <!-- Language switch & demo CTA -->
            <div class="hidden lg:flex items-center gap-6">
                <div class="flex items-center gap-4 text-[13px] text-school-900">
                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        @unless ($localeCode === app()->getLocale())
                            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                class="hover:text-school-600 transition-colors duration-300">
                                {{ $properties['native'] }}
                            </a>
                        @endunless
                    @endforeach
                </div>
                <a href="#contact"
                    class="flex items-center gap-4 h-13 px-6 bg-school-600 hover:bg-school-700 text-school-50 text-sm font-semibold rounded transition-colors duration-300">
                    {{ __('site.nav.request_demo') }}
                    <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7">
                        </path>
                    </svg>
                </a>
            </div>

            <!-- Mobile menu button -->
            <button @click="toggleMobileMenu" class="lg:hidden p-2 text-school-900 rounded-lg transition-colors duration-300"
                aria-label="Toggle menu">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Portal access strip -->
    <div :class="{ 'h-0 overflow-hidden opacity-0': scrolled }"
        class="hidden lg:block overflow-hidden transition-all duration-500">
        <div class="bg-sage border-t border-school-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between text-[12px] h-10">
                    <p class="text-school-500">{{ __('site.nav.portal') }}</p>
                    <div class="flex items-center gap-7 font-semibold text-school-600">
                        <a href="{{ route('admin.login') }}" class="hover:text-school-700 transition-colors duration-300">
                            {{ __('site.nav.sign_in_admin') }}
                            <svg class="inline size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 17 17 7m0 0H7m10 0v10"></path>
                            </svg>
                        </a>
                        <a href="{{ route('admin.login') }}" class="hover:text-school-700 transition-colors duration-300">
                            {{ __('site.nav.sign_in_staff') }}
                            <svg class="inline size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 17 17 7m0 0H7m10 0v10"></path>
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="hover:text-school-700 transition-colors duration-300">
                            {{ __('site.nav.sign_in_student') }}
                            <svg class="inline size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 17 17 7m0 0H7m10 0v10"></path>
                            </svg>
                        </a>
                        <a href="{{ route('guardian.login') }}" class="hover:text-school-700 transition-colors duration-300">
                            {{ __('site.nav.sign_in_guardian') }}
                            <svg class="inline size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 17 17 7m0 0H7m10 0v10"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4" @click.outside="closeMobileMenu"
        class="lg:hidden bg-school-50/95 backdrop-blur-md border-t border-school-200">
        <div class="px-4 py-6 space-y-4 text-school-900">
            <a href="#features" @click="closeMobileMenu"
                class="block px-4 py-3 text-[13px] hover:text-school-600 hover:bg-school-100 rounded-lg transition-colors">
                {{ __('site.nav.platform') }}
            </a>
            <a href="#programs" @click="closeMobileMenu"
                class="block px-4 py-3 text-[13px] hover:text-school-600 hover:bg-school-100 rounded-lg transition-colors">
                {{ __('site.nav.portals') }}
            </a>
            <a href="#faq" @click="closeMobileMenu"
                class="block px-4 py-3 text-[13px] hover:text-school-600 hover:bg-school-100 rounded-lg transition-colors">
                {{ __('site.nav.faqs') }}
            </a>
            <a href="#contact" @click="closeMobileMenu"
                class="block px-4 py-3 text-[13px] hover:text-school-600 hover:bg-school-100 rounded-lg transition-colors">
                {{ __('site.nav.contact') }}
            </a>

            <hr class="border-school-200">

            <!-- Language switcher -->
            <div class="flex items-center gap-4 px-4 py-2 text-[13px]">
                <span class="text-school-500">{{ __('site.nav.language') }}</span>
                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    @unless ($localeCode === app()->getLocale())
                        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                            class="font-semibold hover:text-school-600 transition-colors">
                            {{ $properties['native'] }}
                        </a>
                    @endunless
                @endforeach
            </div>

            <hr class="border-school-200">

            <!-- Portal sign-in links -->
            <div class="flex flex-col gap-1 px-4 py-2 text-[13px] font-semibold text-school-600">
                <a href="{{ route('admin.login') }}" @click="closeMobileMenu" class="py-1.5 hover:text-school-700">
                    {{ __('site.nav.sign_in_admin') }}
                </a>
                <a href="{{ route('admin.login') }}" @click="closeMobileMenu" class="py-1.5 hover:text-school-700">
                    {{ __('site.nav.sign_in_staff') }}
                </a>
                <a href="{{ route('login') }}" @click="closeMobileMenu" class="py-1.5 hover:text-school-700">
                    {{ __('site.nav.sign_in_student') }}
                </a>
                <a href="{{ route('guardian.login') }}" @click="closeMobileMenu" class="py-1.5 hover:text-school-700">
                    {{ __('site.nav.sign_in_guardian') }}
                </a>
            </div>

            <hr class="border-school-200">

            <a href="#contact" @click="closeMobileMenu"
                class="flex items-center justify-center gap-4 h-12 bg-school-600 text-school-50 text-sm font-semibold rounded transition-colors hover:bg-school-700">
                {{ __('site.nav.request_demo') }}
                <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</nav>
<div class="h-20 lg:h-[137px]" aria-hidden="true"></div>
