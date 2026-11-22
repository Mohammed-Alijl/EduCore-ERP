@extends('admin.layouts.master')

@section('title', __('admin.CMS.cms.edit_section') . ' - ' . __('admin.CMS.cms.sections.' . $section->section_key))

@section('css')
    <link href="{{ URL::asset('assets/admin/plugins/sweet-alert/sweetalert.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/admin/css/CMS/cms.css') }}" rel="stylesheet">
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto d-flex">
            <h4 class="content-title mb-0 my-auto">{{ __('admin.sidebar.website') }}</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ <a href="{{ route('admin.CMS.cms.index') }}">{{ __('admin.CMS.cms.sections_title') }}</a></span>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{ __('admin.CMS.cms.sections.' . $section->section_key) }}</span>
        </div>
    </div>
@endsection

@section('content')
    @php
        $storedItems = data_get($section->content, 'items');
        $items = collect(is_array($storedItems) ? $storedItems : [])
            ->filter(fn ($item, $index) => is_array($item) && (is_int($index) || ctype_digit((string) $index)))->all();
        $itemFields = match ($section->section_key) {
            'features' => ['title_en', 'title_ar', 'desc_en', 'desc_ar', 'chain_en', 'chain_ar', 'icon'],
            'faq' => ['question_en', 'question_ar', 'answer_en', 'answer_ar'],
            default => [],
        };
    @endphp
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card cms-glass-card">
                <div class="cms-header">
                    <div class="cms-header-content">
                        <h2 class="cms-header-title"><i class="las la-edit"></i> {{ __('admin.CMS.cms.edit_section') }}: {{ __('admin.CMS.cms.sections.' . $section->section_key) }}</h2>
                        <p class="cms-header-subtitle">{{ __('admin.CMS.cms.section_descriptions.' . $section->section_key) }}</p>
                    </div>
                    <a href="{{ route('admin.CMS.cms.index') }}" class="btn btn-outline-secondary btn-sm"><i class="las la-arrow-left"></i> {{ __('admin.CMS.cms.back_to_sections') }}</a>
                </div>
                <form id="section-form" method="POST" action="{{ route('admin.CMS.cms.sections.update', $section) }}">
                    @csrf
                    @method('PUT')
                    <div class="cms-body">
                        <p class="text-muted">{{ __('admin.CMS.cms.landing_content_hint') }}</p>
                        <div class="form-section">
                            <div class="row">
                                @foreach (['title', 'subtitle'] as $field)
                                    @foreach (['en', 'ar'] as $locale)
                                        <div class="col-md-6 form-group">
                                            <label class="form-label" for="{{ $field }}-{{ $locale }}">{{ __('admin.CMS.cms.fields.'.$field.'_'.$locale) }}</label>
                                            <textarea id="{{ $field }}-{{ $locale }}" name="{{ $field }}[{{ $locale }}]" class="form-control" rows="3"
                                                maxlength="{{ $field === 'title' ? 255 : 500 }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">{{ $section->getTranslation($field, $locale, false) }}</textarea>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>
                        @if ($itemFields)
                            <div class="form-section">
                                <h3 class="section-title"><i class="las la-list"></i> {{ __('admin.CMS.cms.content') }}</h3>
                                <input type="hidden" name="content[items]" value="">
                                <div id="repeater-container">
                                    @foreach ($items as $index => $item)
                                        @include('admin.CMS.sections.item-fields', ['itemFields' => $itemFields, 'index' => $index, 'item' => $item])
                                    @endforeach
                                </div>
                                <template id="item-template">
                                    @include('admin.CMS.sections.item-fields', ['itemFields' => $itemFields, 'index' => '__INDEX__', 'item' => []])
                                </template>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-item"><i class="las la-plus"></i> {{ __('admin.global.add') }}</button>
                            </div>
                        @endif
                        <div class="form-section">
                            <h3 class="section-title"><i class="las la-cog"></i> {{ __('admin.CMS.cms.section_settings') }}</h3>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="form-label" for="is-visible">{{ __('admin.CMS.cms.fields.is_visible') }}</label>
                                    <select id="is-visible" name="is_visible" class="form-control">
                                        <option value="1" @selected($section->is_visible)>{{ __('admin.CMS.cms.visible') }}</option>
                                        <option value="0" @selected(! $section->is_visible)>{{ __('admin.CMS.cms.hidden') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @can('edit_cms')
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-save-settings"><i class="las la-save"></i> {{ __('admin.global.save') }}</button>
                            </div>
                        @endcan
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ URL::asset('assets/admin/plugins/sweet-alert/sweetalert.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            let itemIndex = {{ count($items) ? max(array_keys($items)) + 1 : 0 }};
            $('#add-item').on('click', function() {
                $('#repeater-container').append(document.getElementById('item-template').innerHTML.replaceAll('__INDEX__', itemIndex++));
            });
            $(document).on('click', '.remove-item', function() {
                $(this).closest('.repeater-item').remove();
            });
            $('#section-form').on('submit', function(e) {
                e.preventDefault();
                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');
                $submitBtn.prop('disabled', true).text(@js(__('admin.global.saving')));
                $.ajax({
                    url: $form.attr('action'), method: 'POST', data: new FormData(this),
                    processData: false, contentType: false,
                    success: function(response) {
                        if (response.status === 'success') {
                            swal({title: @js(__('admin.global.success')), text: response.message, type: 'success', confirmButtonText: @js(__('admin.global.ok'))}, function() {
                                window.location.reload();
                            });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.status === 422
                            ? Object.values(xhr.responseJSON.errors).map(errors => errors[0]).join('\n')
                            : xhr.responseJSON?.message || @js(__('admin.global.error'));
                        swal(@js(__('admin.global.error')), message, 'error');
                    },
                    complete: function() {
                        $submitBtn.prop('disabled', false).text(@js(__('admin.global.save')));
                    }
                });
            });
        });
    </script>
@endsection
