<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateFooterSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FooterSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::current();

        $socialLinks = collect($setting->footer_social_links ?? [])
            ->map(fn ($row) => [
                'url' => (string) ($row['url'] ?? ''),
                'icon' => (string) ($row['icon'] ?? ''),
                'icon_url' => $setting->mediaUrl($row['icon'] ?? null),
            ])
            ->values()
            ->all();

        return view('screens.admin.settings.footer', [
            'setting' => $setting,
            'socialLinks' => $socialLinks,
            'pageTitle' => 'Footer Settings',
            'breadcrumbs' => ['Settings', 'Footer'],
        ]);
    }

    public function update(UpdateFooterSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::current();
        $data = $request->safe()->only([
            'footer_description',
            'footer_copyright',
            'footer_email',
            'footer_phone',
        ]);

        if ($request->boolean('remove_footer_logo')) {
            $this->deleteStored($setting->footer_logo);
            $data['footer_logo'] = null;
        }

        if ($request->hasFile('footer_logo')) {
            $this->deleteStored($setting->footer_logo);
            $data['footer_logo'] = $this->storeUpload($request->file('footer_logo'), 'settings/footer-logo');
        }

        $previousIcons = collect($setting->footer_social_links ?? [])
            ->pluck('icon')
            ->filter()
            ->values()
            ->all();

        $keptIcons = [];
        $socialRows = $request->input('footer_social_links', []);
        $socialFiles = $request->file('footer_social_links', []);

        $data['footer_social_links'] = collect($socialRows)
            ->values()
            ->map(function ($row, $index) use ($socialFiles, &$keptIcons) {
                $url = trim((string) ($row['url'] ?? ''));
                $existing = trim((string) ($row['existing_icon'] ?? ''));
                $remove = filter_var($row['remove_icon'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $icon = $existing !== '' ? $existing : null;

                if ($remove) {
                    $icon = null;
                }

                $file = $socialFiles[$index]['icon'] ?? null;
                if ($file instanceof UploadedFile) {
                    if ($icon) {
                        $this->deleteStored($icon);
                    }
                    $icon = $this->storeUpload($file, 'settings/footer-social');
                }

                if ($icon) {
                    $keptIcons[] = $icon;
                }

                return [
                    'url' => $url,
                    'icon' => $icon,
                ];
            })
            ->filter(fn ($row) => $row['url'] !== '' || filled($row['icon']))
            ->values()
            ->all();

        foreach (array_diff($previousIcons, $keptIcons) as $orphan) {
            $this->deleteStored($orphan);
        }

        $setting->update($data);

        return redirect()
            ->route('admin.settings.footer')
            ->with('success', 'Footer settings updated.');
    }

    private function storeUpload(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, 'public');
    }

    private function deleteStored(?string $path): void
    {
        if (! filled($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
