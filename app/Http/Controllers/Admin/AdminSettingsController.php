<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreChannelRequest;
use App\Http\Requests\Admin\StoreTopicRequest;
use App\Http\Requests\Admin\UpdateAdsSettingsRequest;
use App\Http\Requests\Admin\UpdateSeoSettingsRequest;
use App\Services\Admin\AdminSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminSettingsController extends Controller
{
    public function __construct(private readonly AdminSettingsService $settingsService)
    {
    }

    public function adsSettings(): View
    {
        return view('admin.settings.ads', ['settings' => $this->settingsService->adsSettings()]);
    }

    public function updateAdsSettings(UpdateAdsSettingsRequest $request): RedirectResponse
    {
        $this->settingsService->updateAdsSettings($request->validated());

        return back()->with('success', 'Pengaturan iklan berhasil disimpan.');
    }

    public function seoSettings(): View
    {
        return view('admin.settings.seo', ['settings' => $this->settingsService->seoSettings()]);
    }

    public function updateSeoSettings(UpdateSeoSettingsRequest $request): RedirectResponse
    {
        $this->settingsService->updateSeoSettings($request->validated());

        return back()->with('success', 'Pengaturan SEO berhasil disimpan.');
    }

    public function taxonomySettings(): View
    {
        return view('admin.settings.taxonomy', $this->settingsService->taxonomySettings());
    }

    public function storeChannel(StoreChannelRequest $request): RedirectResponse
    {
        $this->settingsService->storeChannel($request->validated());

        return back()->with('success', 'Channel baru berhasil ditambahkan.');
    }

    public function storeTopic(StoreTopicRequest $request): RedirectResponse
    {
        $this->settingsService->storeTopic($request->validated());

        return back()->with('success', 'Topik baru berhasil ditambahkan.');
    }
}
