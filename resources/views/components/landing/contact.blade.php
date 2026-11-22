{{-- CMS_SECTION: contact | Editable: title, subtitle --}}
@props(['cms' => null])

@php
    $contactTitle = $cms?->title ?: __('site.contact.demo.title');
    $contactIntro = $cms?->subtitle ?: __('site.contact.demo.intro');
    $fields = [
        'name' => ['label' => 'full_name', 'placeholder' => 'name_placeholder', 'type' => 'text', 'autocomplete' => 'name'],
        'email' => ['label' => 'work_email', 'placeholder' => 'email_placeholder', 'type' => 'email', 'autocomplete' => 'email'],
        'school_name' => ['label' => 'school_name', 'placeholder' => 'school_placeholder', 'type' => 'text', 'autocomplete' => 'organization'],
        'role' => ['label' => 'role'],
    ];
    $inputClasses = 'w-full h-12 bg-white border border-school-200 rounded p-[13px] text-[12px] text-school-900 placeholder:text-school-500 focus:border-school-600 focus:ring-2 focus:ring-school-600/20 outline-none';
@endphp

<section id="contact" class="bg-sage py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-[500px_minmax(0,692px)] lg:gap-[88px]">
            <div x-data="scrollReveal()" x-intersect.once="reveal()" :class="shown ? 'animate-fade-up' : 'opacity-0'"
                class="min-w-0 flex flex-col gap-[26px]">
                <div class="flex items-center gap-2.5">
                    <span aria-hidden="true" class="w-[18px] h-0.5 bg-clay"></span>
                    <p class="text-[12px] font-semibold text-school-600 ltr:tracking-[1.6px]">{{ __('site.contact.demo.label') }}</p>
                </div>
                <h2 class="font-display text-[36px] sm:text-[48px] ltr:leading-[1.16] rtl:leading-[1.45] text-school-900">
                    {!! nl2br(e($contactTitle)) !!}
                </h2>
                <p class="text-[16px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">{{ $contactIntro }}</p>
                <ul class="flex flex-col gap-[14px]">
                    @foreach (__('site.contact.demo.benefits') as $benefit)
                        <li class="flex items-center gap-3">
                            <svg class="size-[17px] shrink-0 text-school-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span class="text-[14px] ltr:leading-[1.55] rtl:leading-[1.65]">{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="text-[12px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">{{ __('site.contact.demo.account_note') }}</p>
            </div>

            <form method="POST" action="{{ route('contact-inquiries.store') }}"
                x-data="{ type: @js(old('inquiry_type', 'demo')), sending: false }" @submit="sending = true" @pageshow.window="sending = false"
                class="min-w-0 bg-school-50 border border-school-200 rounded-lg p-5 sm:p-8 flex flex-col gap-[23px]">
                @csrf
                <fieldset class="flex">
                    <legend class="sr-only">{{ __('site.contact.demo.inquiry_type') }}</legend>
                    @foreach (['demo' => 'demo_tab', 'general' => 'general_tab'] as $type => $label)
                        <label class="flex-1 min-w-0 cursor-pointer">
                            <input type="radio" name="inquiry_type" value="{{ $type }}" x-model="type" @checked(old('inquiry_type', 'demo') === $type) class="peer sr-only" required>
                            <span class="h-12 px-4 flex items-center justify-center text-center text-[13px] text-school-500 border-b border-school-200 peer-checked:bg-school-100 peer-checked:border-b-2 peer-checked:border-school-600 peer-checked:text-school-600 peer-checked:font-semibold peer-focus-visible:outline-2 peer-focus-visible:outline-school-600">
                                {{ __('site.contact.demo.'.$label) }}
                            </span>
                        </label>
                    @endforeach
                </fieldset>

                @if (session('inquiry_sent'))
                    <p role="status" class="text-[13px] text-school-600">{{ session('inquiry_sent') }}</p>
                @endif
                @if ($errors->any())
                    <ul role="alert" class="text-[12px] text-clay list-disc ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="grid sm:grid-cols-2 gap-x-[18px] gap-y-[23px]">
                    @foreach ($fields as $name => $field)
                        <div class="min-w-0 flex flex-col gap-[9px]">
                            <label for="contact-{{ $name }}" class="text-[12px] font-medium ltr:leading-[1.55] rtl:leading-[1.65]">
                                {{ __('site.contact.demo.'.$field['label']) }} *
                            </label>
                            @if ($name === 'role')
                                <select id="contact-role" name="role" required aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
                                    aria-describedby="contact-role-error" class="{{ $inputClasses }}">
                                    <option value="">{{ __('site.contact.demo.role_placeholder') }}</option>
                                    @foreach (__('site.contact.demo.roles') as $value => $label)
                                        <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input id="contact-{{ $name }}" name="{{ $name }}" type="{{ $field['type'] }}"
                                    autocomplete="{{ $field['autocomplete'] }}" value="{{ is_string(old($name)) ? old($name) : '' }}" required maxlength="255"
                                    placeholder="{{ __('site.contact.demo.'.$field['placeholder']) }}" class="{{ $inputClasses }}"
                                    aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" aria-describedby="contact-{{ $name }}-error">
                            @endif
                            <p id="contact-{{ $name }}-error" class="text-[12px] text-clay">@error($name) {{ $message }} @enderror</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex flex-col gap-[9px]">
                    <label for="contact-message" class="text-[12px] font-medium">{{ __('site.contact.demo.message') }}</label>
                    <textarea id="contact-message" name="message" maxlength="5000" rows="3"
                        class="w-full min-h-[94px] bg-white border border-school-200 rounded p-[13px] text-[12px] placeholder:text-school-500 focus:border-school-600 focus:ring-2 focus:ring-school-600/20 outline-none"
                        placeholder="{{ __('site.contact.demo.message_placeholder') }}">{{ is_string(old('message')) ? old('message') : '' }}</textarea>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <a href="{{ route('privacy-policy') }}" class="sm:max-w-[220px] text-[10px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500 hover:underline">
                        {{ __('site.contact.demo.privacy_note') }}
                    </a>
                    <button type="submit" :disabled="sending" class="h-[52px] px-[22px] rounded bg-school-600 text-school-50 hover:bg-school-700 disabled:opacity-60 inline-flex items-center justify-center gap-[18px] shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-school-600">
                        <span class="text-[14px] font-semibold" x-text="sending ? @js(__('site.contact.demo.sending')) : (type === 'demo' ? @js(__('site.contact.demo.send_demo')) : @js(__('site.contact.demo.send_general')))">{{ __('site.contact.demo.'.(old('inquiry_type', 'demo') === 'demo' ? 'send_demo' : 'send_general')) }}</span>
                        <svg class="size-[17px] rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14m-6-6 6 6-6 6"></path>
                        </svg>
                    </button>
                </div>
                <p class="text-[10px] ltr:leading-[1.55] rtl:leading-[1.65] text-school-500">{{ __('site.contact.demo.required_note') }}</p>
            </form>
        </div>
    </div>
</section>
