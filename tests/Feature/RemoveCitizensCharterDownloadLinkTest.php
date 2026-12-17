<?php

use App\Models\Page;

test('the download link is removed from the citizens charter page and the rest is kept', function () {
    $page = Page::factory()->create([
        'slug' => 'citizens-charter',
        'body' => <<<'HTML'
            <p>Intro.</p>
            <p>
                <a href="/CHED%20Citizens%20Charter.docx"
                    >Download the Citizen’s Charter (DOCX)</a
                >
            </p>
            <h2>Application for Issuance of Special Orders (SOs)</h2>
            HTML,
    ]);

    (require database_path('migrations/2026_12_17_173208_remove_citizens_charter_download_link.php'))->up();

    expect($page->refresh()->body)
        ->not->toContain('Citizens%20Charter.docx')
        ->toContain('<p>Intro.</p>')
        ->toContain('<h2>Application for Issuance of Special Orders (SOs)</h2>');
});
