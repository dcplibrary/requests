<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Hide "Date needed by" on the ILL application.
 *
 * The field stays in place so existing request values remain readable.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('fields')) {
            return;
        }

        $fieldId = DB::table('fields')->where('key', 'date_needed_by')->value('id');
        if (! $fieldId) {
            return;
        }

        DB::table('fields')->where('id', $fieldId)->update([
            'active' => false,
            'updated_at' => now(),
        ]);

        if (! Schema::hasTable('form_field_config')) {
            return;
        }

        DB::table('form_field_config')->where('field_id', $fieldId)->update([
            'visible' => false,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('fields')) {
            return;
        }

        $fieldId = DB::table('fields')->where('key', 'date_needed_by')->value('id');
        if (! $fieldId) {
            return;
        }

        DB::table('fields')->where('id', $fieldId)->update([
            'active' => true,
            'updated_at' => now(),
        ]);

        if (! Schema::hasTable('form_field_config')) {
            return;
        }

        DB::table('form_field_config')->where('field_id', $fieldId)->update([
            'visible' => true,
            'updated_at' => now(),
        ]);
    }
};
