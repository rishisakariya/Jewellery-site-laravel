<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Http\Requests\Banner\StoreBannerRequest;
use App\Http\Requests\Banner\UpdateBannerRequest;
use App\Services\BannerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminBannerController extends Controller
{
    protected BannerService $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }
    public function index(): View
    {
        $filters = [
            'search' => request('search'),
            'position' => request('position')
        ];

        $banners = $this->bannerService->getFilteredBanners($filters, 15);
        
        return view('admin.banners.index', compact('banners'));
    }

    public function trashed(): View
    {
        $banners = $this->bannerService->getTrashedBanners(15);
        return view('admin.banners.trashed', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.create');
    }

    public function store(StoreBannerRequest $request): RedirectResponse
    {
        $this->bannerService->createBanner(
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.banners.index')->with('status', 'Banner created');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $this->bannerService->updateBanner(
            $banner,
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.banners.index')->with('status', 'Banner updated');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->bannerService->deleteBanner($banner);
        return redirect()->route('admin.banners.index')->with('success', 'Banner moved to trash');
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $restored = $this->bannerService->restoreBanner($id);
            
            if ($restored) {
                return redirect()
                    ->route('admin.banners.trashed')
                    ->with('success', 'Banner restored successfully!');
            }
            
            return redirect()
                ->back()
                ->with('error', 'Banner not found.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error restoring banner: ' . $e->getMessage());
        }
    }
}


