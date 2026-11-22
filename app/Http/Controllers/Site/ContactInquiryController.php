<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreContactInquiryRequest;
use App\Services\CMS\CmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactInquiryController extends Controller
{
    public function __construct(private readonly CmsService $cmsService) {}

    public function store(StoreContactInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $this->cmsService->storeContactInquiry($request->validated());

        return $request->expectsJson()
            ? response()->json(['message' => __('site.contact.demo.success')], 201)
            : redirect(route('landing-page').'#contact')->with('inquiry_sent', __('site.contact.demo.success'));
    }
}
