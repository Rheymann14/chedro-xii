<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Removes the link to the Word copy of the Citizen's Charter, which is no
 * longer published, while keeping the rest of the page as it is.
 */
return new class extends Migration
{
    private const DOWNLOAD_LINK = '#<p>\s*<a href="/CHED%20Citizens%20Charter\.docx".*?</a\s*>\s*</p>\s*#s';

    public function up(): void
    {
        $body = DB::table('pages')->where('slug', 'citizens-charter')->value('body');

        if (! is_string($body) || ! preg_match(self::DOWNLOAD_LINK, $body)) {
            return;
        }

        DB::table('pages')
            ->where('slug', 'citizens-charter')
            ->update([
                'body' => preg_replace(self::DOWNLOAD_LINK, '', $body),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        //
    }
};
