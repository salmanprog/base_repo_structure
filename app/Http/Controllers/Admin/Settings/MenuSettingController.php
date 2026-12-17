<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\MenuLocation;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MenuSettingController extends Controller
{
    public function edit(): View
    {
        MenuLocation::ensureDefaults();

        $menus = Menu::query()->orderBy('name')->get();
        $menuId = (int) request('menu', $menus->first()?->id ?? 0);
        $menu = $menus->firstWhere('id', $menuId) ?? $menus->first();

        if ($menu) {
            $menu->load(['items.page']);
        }

        $assignedLocations = MenuLocation::query()
            ->whereNotNull('menu_id')
            ->pluck('menu_id', 'location')
            ->all();

        $selectedLocations = $menu
            ? MenuLocation::query()->where('menu_id', $menu->id)->pluck('location')->all()
            : [];

        $pages = Page::query()
            ->orderBy('title')
            ->get(['id', 'title', 'slug', 'status']);

        return view('screens.admin.settings.menu', [
            'menus' => $menus,
            'menu' => $menu,
            'menuTree' => $menu ? $menu->tree() : [],
            'pages' => $pages,
            'locationLabels' => MenuLocation::labels(),
            'assignedLocations' => $assignedLocations,
            'selectedLocations' => $selectedLocations,
            'pageTitle' => 'Menu Settings',
            'breadcrumbs' => ['Settings', 'Menu'],
        ]);
    }

    public function store(StoreMenuRequest $request): RedirectResponse|JsonResponse
    {
        $menu = Menu::query()->create([
            'name' => $request->validated('new_name'),
        ]);

        $redirect = route('admin.settings.menu', ['menu' => $menu->id]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Menu created.',
                'redirect' => $redirect,
            ]);
        }

        return redirect($redirect)->with('success', 'Menu created.');
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->validated();
        $items = json_decode($data['items_json'] ?? '[]', true);
        if (! is_array($items)) {
            $items = [];
        }

        DB::transaction(function () use ($menu, $data, $items, $request) {
            $menu->update([
                'name' => $data['name'],
                'slug' => Menu::uniqueSlugFrom($data['name'], $menu->id),
            ]);

            $menu->items()->update(['parent_id' => null]);
            $menu->items()->delete();
            $this->persistItems($menu, $items, null);

            $selected = $request->input('locations', []);
            MenuLocation::ensureDefaults();

            MenuLocation::query()
                ->where('menu_id', $menu->id)
                ->whereNotIn('location', $selected)
                ->update(['menu_id' => null]);

            foreach ($selected as $location) {
                MenuLocation::query()->updateOrCreate(
                    ['location' => $location],
                    ['menu_id' => $menu->id],
                );
            }
        });

        return redirect()
            ->route('admin.settings.menu', ['menu' => $menu->id])
            ->with('success', 'Menu saved.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        MenuLocation::query()->where('menu_id', $menu->id)->update(['menu_id' => null]);
        $menu->delete();

        return redirect()
            ->route('admin.settings.menu')
            ->with('success', 'Menu deleted.');
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function persistItems(Menu $menu, array $items, ?int $parentId): void
    {
        foreach (array_values($items) as $index => $row) {
            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $type = ($row['type'] ?? MenuItem::TYPE_CUSTOM) === MenuItem::TYPE_PAGE
                ? MenuItem::TYPE_PAGE
                : MenuItem::TYPE_CUSTOM;

            $pageId = isset($row['page_id']) && $row['page_id'] !== '' && $row['page_id'] !== null
                ? (int) $row['page_id']
                : null;

            $item = $menu->items()->create([
                'parent_id' => $parentId,
                'title' => $title,
                'url' => $type === MenuItem::TYPE_CUSTOM
                    ? (trim((string) ($row['url'] ?? '')) ?: '#')
                    : null,
                'type' => $type,
                'page_id' => $type === MenuItem::TYPE_PAGE ? $pageId : null,
                'target' => (($row['target'] ?? '_self') === '_blank') ? '_blank' : '_self',
                'sort_order' => $index,
            ]);

            $children = $row['children'] ?? [];
            if (is_array($children) && $children !== []) {
                $this->persistItems($menu, $children, $item->id);
            }
        }
    }
}
