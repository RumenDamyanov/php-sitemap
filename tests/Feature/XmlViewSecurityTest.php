<?php

/**
 * Views must encode every value they write, including fields add() does not escape
 * and output produced while model escaping is off.
 */

test('ror rss encodes freq and priority and stays well formed', function () {
    $sitemap = new \Rumenx\Sitemap\Sitemap();
    $sitemap->add(
        'https://a.example/p',
        '2026-12-01',
        '0.5</ror:sortOrder><x>',
        'daily</ror:updatePeriod><link>https://evil.example/</link><ror:updatePeriod>'
    );

    $xml = $sitemap->render('ror-rss');

    expect($xml)->not->toContain('<link>https://evil.example/</link>');
    expect($xml)->toContain('<ror:updatePeriod>daily&lt;/ror:updatePeriod&gt;&lt;link&gt;https://evil.example/&lt;/link&gt;&lt;ror:updatePeriod&gt;</ror:updatePeriod>');
    expect($xml)->toContain('<ror:sortOrder>0.5&lt;/ror:sortOrder&gt;&lt;x&gt;</ror:sortOrder>');

    $document = new DOMDocument();
    expect($document->loadXML($xml))->toBeTrue();
    expect($document->getElementsByTagName('item')->item(0)->getElementsByTagName('link')->length)->toBe(1);
});

test('ror rdf encodes freq and priority when escaping is disabled', function () {
    $sitemap = new \Rumenx\Sitemap\Sitemap(['escaping' => false]);
    $sitemap->add(
        'https://a.example/p?a=1&b=2',
        '2026-12-01',
        '0.5',
        'daily</updatePeriod><url>https://evil.example/</url><updatePeriod>',
        [],
        'Title & more'
    );

    $xml = $sitemap->render('ror-rdf');

    expect($xml)->not->toContain('<url>https://evil.example/</url>');
    expect($xml)->toContain('<updatePeriod>daily&lt;/updatePeriod&gt;&lt;url&gt;https://evil.example/&lt;/url&gt;&lt;updatePeriod&gt;</updatePeriod>');
    expect($xml)->toContain('<url>https://a.example/p?a=1&amp;b=2</url>');
    expect($xml)->toContain('<title>Title &amp; more</title>');
    expect($xml)->not->toContain('&amp;amp;');

    $document = new DOMDocument();
    expect($document->loadXML($xml))->toBeTrue();
});

test('xml view encodes video uploader markup and a raw ampersand in other video fields', function () {
    $sitemap = new \Rumenx\Sitemap\Sitemap(['escaping' => false]);
    $sitemap->add('https://example.com/v/1', null, '0.5</priority><x>', 'weekly</changefreq><x>', [], 'Video', [], [[
        'title' => 't',
        'description' => 'd',
        'thumbnail_loc' => 'https://example.com/thumb.jpg?a=1&b=2',
        'uploader' => [
            'uploader' => '</video:uploader></video:video></url><url><loc>https://evil.example/</loc></url><x:script xmlns:x="http://www.w3.org/1999/xhtml">alert(document.domain)</x:script><url><video:video><video:uploader>',
            'info' => 'https://example.com/u/1" onclick="alert(1)',
        ],
    ]]);

    $items = $sitemap->getModel()->getItems();
    $style = null;
    ob_start();
    include __DIR__ . '/../../src/views/xml.php';
    $xml = ob_get_clean();

    expect($xml)->not->toContain('<loc>https://evil.example/</loc>');
    expect($xml)->not->toContain('<x:script');
    expect($xml)->toContain('alert(document.domain)&lt;/x:script&gt;');
    expect($xml)->toContain('info="https://example.com/u/1&quot; onclick=&quot;alert(1)"');
    expect($xml)->toContain('<video:thumbnail_loc>https://example.com/thumb.jpg?a=1&amp;b=2</video:thumbnail_loc>');
    expect($xml)->not->toContain('&amp;amp;');
    expect($xml)->toContain('<priority>0.5&lt;/priority&gt;&lt;x&gt;</priority>');
    expect($xml)->toContain('<changefreq>weekly&lt;/changefreq&gt;&lt;x&gt;</changefreq>');

    $document = new DOMDocument();
    expect($document->loadXML($xml))->toBeTrue();
    expect($document->getElementsByTagName('url')->length)->toBe(1);
});

test('xml view keeps an already escaped video uploader single encoded', function () {
    $style = null;
    $items = [[
        'loc' => 'https://example.com/v/1',
        'priority' => null,
        'lastmod' => null,
        'freq' => null,
        'videos' => [[
            'uploader' => [
                'uploader' => 'Alice &amp; Bob',
                'info' => 'https://example.com/u/1',
            ],
        ]],
    ]];
    ob_start();
    include __DIR__ . '/../../src/views/xml.php';
    $xml = ob_get_clean();

    expect($xml)->toContain('>Alice &amp; Bob</video:uploader>');
    expect($xml)->not->toContain('&amp;amp;');
});
