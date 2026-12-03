<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->boolean('is_current')->default(false)->index()->after('is_open');
        });

        $current = DB::table('matches')
            ->where('is_open', true)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->first();

        $current ??= DB::table('matches')->orderByDesc('starts_at')->first();

        if ($current) {
            DB::table('matches')->where('id', $current->id)->update(['is_current' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn('is_current');
        });
    }
};
