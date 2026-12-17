<?php

namespace Database\Seeders;

use App\Models\CmsModule;
use Illuminate\Database\Seeder;

class CmsModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Uses updateOrCreate (not only firstOrCreate) so re-seeding repairs wrong parent_id
     * from old data where child route_names were left as top-level rows.
     *
     * Sidebar: only index / "all" listing routes — never create routes; add buttons live on those pages.
     */
    public function run(): void
    {
        CmsModule::updateOrCreate(
            ['route_name' => 'admin.dashboard'],
            [
                'name' => 'Dashboard',
                'icon' => 'fa-solid fa-gauge-high',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.media.index'],
            [
                'name' => 'Media',
                'icon' => 'fa-solid fa-photo-film',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.pages.index'],
            [
                'name' => 'Pages',
                'icon' => 'fa-solid fa-file-lines',
                'sort_order' => 3,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        $blog = CmsModule::updateOrCreate(
            ['route_name' => 'admin.blog.index'],
            [
                'name' => 'Blog Management',
                'icon' => 'fa-solid fa-blog',
                'sort_order' => 4,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.blog.categories.index'],
            [
                'name' => 'Category',
                'icon' => 'fa-solid fa-folder-open',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $blog->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.blog.posts.index'],
            [
                'name' => 'Post',
                'icon' => 'fa-solid fa-pen-nib',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $blog->id,
            ]
        );

        $ecommerce = CmsModule::updateOrCreate(
            ['route_name' => 'admin.ecommerce.index'],
            [
                'name' => 'E-Commerce Management',
                'icon' => 'fa-solid fa-cart-shopping',
                'sort_order' => 5,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.ecommerce.categories.index'],
            [
                'name' => 'Product Category',
                'icon' => 'fa-solid fa-tags',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $ecommerce->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.ecommerce.products.index'],
            [
                'name' => 'Product',
                'icon' => 'fa-solid fa-box-open',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $ecommerce->id,
            ]
        );

        $orders = CmsModule::updateOrCreate(
            ['route_name' => 'admin.orders.index'],
            [
                'name' => 'Order Management',
                'icon' => 'fa-solid fa-clipboard-list',
                'sort_order' => 6,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.orders.orders.index'],
            [
                'name' => 'Order',
                'icon' => 'fa-solid fa-bag-shopping',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $orders->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.orders.transactions.index'],
            [
                'name' => 'Transaction',
                'icon' => 'fa-solid fa-money-bill-transfer',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $orders->id,
            ]
        );

        $settings = CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.index'],
            [
                'name' => 'Settings',
                'icon' => 'fa-solid fa-gear',
                'sort_order' => 7,
                'status' => 'active',
                'parent_id' => 0,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.header'],
            [
                'name' => 'Header',
                'icon' => 'fa-solid fa-heading',
                'sort_order' => 1,
                'status' => 'active',
                'parent_id' => $settings->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.footer'],
            [
                'name' => 'Footer',
                'icon' => 'fa-solid fa-grip-lines',
                'sort_order' => 2,
                'status' => 'active',
                'parent_id' => $settings->id,
            ]
        );

        CmsModule::updateOrCreate(
            ['route_name' => 'admin.settings.menu'],
            [
                'name' => 'Menu',
                'icon' => 'fa-solid fa-bars',
                'sort_order' => 3,
                'status' => 'active',
                'parent_id' => $settings->id,
            ]
        );

        $allowed = [
            'admin.dashboard',
            'admin.media.index',
            'admin.pages.index',
            'admin.blog.index',
            'admin.blog.categories.index',
            'admin.blog.posts.index',
            'admin.ecommerce.index',
            'admin.ecommerce.categories.index',
            'admin.ecommerce.products.index',
            'admin.orders.index',
            'admin.orders.orders.index',
            'admin.orders.transactions.index',
            'admin.settings.index',
            'admin.settings.header',
            'admin.settings.footer',
            'admin.settings.menu',
        ];

        CmsModule::query()
            ->where(function ($q) use ($allowed) {
                $q->whereNotIn('route_name', $allowed)
                    ->orWhereNull('route_name');
            })
            ->delete();
    }
}
