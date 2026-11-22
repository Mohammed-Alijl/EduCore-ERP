<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\CMS\CmsService;
use Illuminate\Contracts\View\View;

class LandingController extends Controller
{
    public function __construct(private readonly CmsService $cmsService) {}

    public function index(): View
    {
        $cmsPage = $this->cmsService->getLandingPage();
        $cmsSections = $cmsPage?->sections->keyBy('section_key')->all() ?? [];
        $sectionOrder = $cmsPage ? array_keys($cmsSections) : CmsService::LANDING_SECTIONS;

        return view('site.welcome', compact('cmsSections', 'sectionOrder'));
    }
}
