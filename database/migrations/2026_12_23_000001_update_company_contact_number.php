<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('website_settings')) {
            return;
        }

        DB::table('website_settings')
            ->where('key', 'contact_phone')
            ->where('value', '+62 813-4278-9071')
            ->update(['value' => '+62 821-4898-6990']);

        DB::table('website_settings')
            ->where('key', 'contact_whatsapp_raw')
            ->where('value', '6281342789071')
            ->update(['value' => '6282148986990']);
    }

    public function down(): void
    {
        // Contact details should not revert on rollback.
    }
};
