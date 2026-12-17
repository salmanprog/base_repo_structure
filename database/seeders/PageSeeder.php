<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'template' => 'default',
                'description' => 'Welcome to the home page.',
                'seo_title' => 'Home',
                'seo_description' => 'Home page description',
                'status' => Page::STATUS_PUBLISHED,
            ]
        )->syncCustomFields([
            ['key' => 'subtitle', 'value' => 'Welcome', 'type' => 'text'],
            ['key' => 'intro', 'value' => 'Build your pages from the admin panel.', 'type' => 'textarea'],
        ]);

        Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About',
                'template' => 'default',
                'description' => 'About us page content.',
                'seo_title' => 'About',
                'seo_description' => 'About page description',
                'status' => Page::STATUS_PUBLISHED,
            ]
        )->syncCustomFields([
            ['key' => 'subtitle', 'value' => 'Who we are', 'type' => 'text'],
            ['key' => 'intro', 'value' => 'A short intro for the about page.', 'type' => 'textarea'],
        ]);
    }
}
