<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

function publishCitizensCharterMigration(): Migration
{
    return require database_path('migrations/2026_12_17_171542_publish_citizens_charter_page_content.php');
}

test('the placeholder citizens charter page is replaced with the charter', function () {
    $page = Page::factory()->create([
        'slug' => 'citizens-charter',
        'body' => '<p>The Citizen’s Charter lists the frontline services of CHED Regional Office XII, their requirements, processing steps, fees, and processing times. An updated copy will be published here.</p>',
    ]);

    publishCitizensCharterMigration()->up();

    expect($page->refresh()->body)
        ->toContain('<h2>Application for Issuance of Special Orders (SOs)</h2>')
        ->toContain('<h2>Application for Certification, Authentication and Verification (C.A.V.) of Academic Records</h2>')
        ->toContain('<h2>Issuance of Permit/Recognition/Certificate of Program Compliance</h2>');
});

test('a citizens charter page edited by an administrator is left untouched', function () {
    $page = Page::factory()->create([
        'slug' => 'citizens-charter',
        'body' => '<p>Edited by an administrator.</p>',
    ]);

    publishCitizensCharterMigration()->up();

    expect($page->refresh()->body)->toBe('<p>Edited by an administrator.</p>');
});
