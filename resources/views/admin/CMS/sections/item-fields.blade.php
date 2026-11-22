<div class="repeater-item card p-3 mb-3">
    <div class="d-flex justify-content-between mb-2">
        <strong>{{ __('admin.CMS.cms.content') }}</strong>
        <button type="button" class="btn btn-sm btn-danger remove-item" aria-label="{{ __('admin.global.delete') }}"><i class="las la-trash"></i></button>
    </div>
    <div class="row">
        @foreach ($itemFields as $field)
            <div class="col-md-6 form-group">
                <label for="item-{{ $index }}-{{ $field }}" class="form-label">{{ __('admin.CMS.cms.fields.'.($field === 'icon' ? 'workflow_icon' : $field)) }}</label>
                <textarea id="item-{{ $index }}-{{ $field }}" name="content[items][{{ $index }}][{{ $field }}]" class="form-control"
                    rows="{{ str_starts_with($field, 'desc_') || str_starts_with($field, 'answer_') ? 2 : 1 }}"
                    dir="{{ str_ends_with($field, '_ar') ? 'rtl' : 'ltr' }}">{{ is_string($item[$field] ?? null) ? $item[$field] : '' }}</textarea>
            </div>
        @endforeach
    </div>
</div>
