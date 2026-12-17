<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('footer_copyright')->nullable()->after('footer_description');
            $table->string('footer_email')->nullable()->after('footer_copyright');
            $table->string('footer_phone', 30)->nullable()->after('footer_email');
            $table->json('footer_social_links')->nullable()->after('footer_phone');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_copyright',
                'footer_email',
                'footer_phone',
                'footer_social_links',
            ]);
        });
    }
};
