<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Replaces the placeholder Citizen's Charter page with the charter content.
 * A page an administrator has already edited is left untouched.
 */
return new class extends Migration
{
    private const PLACEHOLDER = '<p>The Citizen’s Charter lists the frontline services of CHED Regional Office XII, their requirements, processing steps, fees, and processing times. An updated copy will be published here.</p>';

    public function up(): void
    {
        DB::table('pages')
            ->where('slug', 'citizens-charter')
            ->where(fn ($query) => $query->whereNull('body')->orWhere('body', self::PLACEHOLDER))
            ->update([
                'body' => $this->charter(),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('pages')
            ->where('slug', 'citizens-charter')
            ->where('body', $this->charter())
            ->update(['body' => self::PLACEHOLDER]);
    }

    private function charter(): string
    {
        return (string) file_get_contents(database_path('seeders/content/citizens-charter.html'));
    }
};
