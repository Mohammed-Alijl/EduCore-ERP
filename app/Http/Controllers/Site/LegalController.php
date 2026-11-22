<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\CMS\CmsService;
use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    public function __construct(private readonly CmsService $cmsService) {}

    public function privacy(): View
    {
        $page = $this->cmsService->getLegalPage('privacy-policy');
        $sectionOrder = $this->cmsService->getLandingPage()?->sections->pluck('section_key')->all() ?? CmsService::LANDING_SECTIONS;

        return view('site.legal.privacy', compact('page', 'sectionOrder'));
    }

    public function terms(): View
    {
        $page = $this->cmsService->getLegalPage('terms-of-service');
        $sectionOrder = $this->cmsService->getLandingPage()?->sections->pluck('section_key')->all() ?? CmsService::LANDING_SECTIONS;

        return view('site.legal.terms', compact('page', 'sectionOrder'));
    }

    public function cookie(): View
    {
        $page = $this->cmsService->getLegalPage('cookie-policy');
        $sectionOrder = $this->cmsService->getLandingPage()?->sections->pluck('section_key')->all() ?? CmsService::LANDING_SECTIONS;

        return view('site.legal.cookie', compact('page', 'sectionOrder'));
    }
}
