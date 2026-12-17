<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')
            ->where('template', 'landing')
            ->update(['template' => 'default']);
    }

    public function down(): void
    {
        // Landing template removed permanently; no rollback mapping.
    }
};
