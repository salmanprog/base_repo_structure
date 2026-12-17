<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHeaderSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeaderSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::current();

        $socialLinks = collect($setting->social_links ?? [])
            ->map(fn ($row) => [
                'url' => (string) ($row['url'] ?? ''),
                'icon' => (string) ($row['icon'] ?? ''),
                'icon_url' => $setting->mediaUrl($row['icon'] ?? null),
            ])
            ->values()
            ->all();

        return view('screens.admin.settings.header', [
            'setting' => $setting,
            'socialLinks' => $socialLinks,
            'pageTitle' => 'Header Settings',
            'breadcrumbs' => ['Settings', 'Header'],
        ]);
    }

    public function update(UpdateHeaderSettingRequest $request): RedirectResponse
    {
        $setting = SiteSetting::current();
        $data = $request->safe()->only(['email', 'phone', 'address']);

        if ($request->boolean('remove_logo')) {
            $this->deleteStored($setting->logo);
            $data['logo'] = null;
        }

        if ($request->boolean('remove_favicon')) {
            $this->deleteStored($setting->favicon);
            $data['favicon'] = null;
        }

        if ($request->hasFile('logo')) {
            $this->deleteStored($setting->logo);
            $data['logo'] = $this->storeUpload($request->file('logo'), 'settings/logo');
        }

        if ($request->hasFile('favicon')) {
            $this->deleteStored($setting->favicon);
            $data['favicon'] = $this->storeUpload($request->file('favicon'), 'settings/favicon');
        }

        $previousIcons = collect($setting->social_links ?? [])
            ->pluck('icon')
            ->filter()
            ->values()
            ->all();

        $keptIcons = [];
        $socialRows = $request->input('social_links', []);
        $socialFiles = $request->file('social_links', []);

        $data['social_links'] = collect($socialRows)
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
                    $icon = $this->storeUpload($file, 'settings/social');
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
            ->route('admin.settings.header')
            ->with('success', 'Header settings updated.');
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
