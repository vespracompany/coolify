<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Opt out of coollabs installation counting and sponsorship prompts for every instance.
        if (Schema::hasTable('instance_settings')) {
            DB::table('instance_settings')->update([
                'do_not_track' => true,
                'is_sponsorship_popup_enabled' => false,
            ]);
        }

        Schema::table('instance_settings', function (Blueprint $table) {
            $table->boolean('do_not_track')->default(true)->change();
            $table->boolean('is_sponsorship_popup_enabled')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('instance_settings', function (Blueprint $table) {
            $table->boolean('do_not_track')->default(false)->change();
            $table->boolean('is_sponsorship_popup_enabled')->default(true)->change();
        });
    }
};
