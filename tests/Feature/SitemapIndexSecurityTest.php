<?php

/**
 * The sitemap index view used to echo loc with no escaping.
 * addSitemap() stores the URL as given, and strict mode still accepts a query string.
 */

test('sitemap index escapes markup, a raw ampersand, and an already escaped value', function () {
    $sitemap = new \Rumenx\Sitemap\Sitemap();
    $sitemap->addSitemap(
        'https://example.com/sitemap-a.xml</loc><bh:marker xmlns:bh="urn:bughunt:marker">b3f7d915</bh:marker><loc>https://example.com/x.xml',
        '2026-12-01'
    );
    $sitemap->addSitemap('https://example.com/sitemap.xml?type=posts&page=2');
    $sitemap->addSitemap('https://example.com/already.xml?a=1&amp;b=2');
    $sitemap->addSitemap('https://example.com/plain.xml');

    $xml = $sitemap->render('sitemapindex');

    expect($xml)->toContain('<loc>https://example.com/sitemap-a.xml&lt;/loc&gt;&lt;bh:marker xmlns:bh=&quot;urn:bughunt:marker&quot;&gt;b3f7d915&lt;/bh:marker&gt;&lt;loc&gt;https://example.com/x.xml</loc>');
    expect($xml)->not->toContain('<bh:marker');
    expect($xml)->toContain('<loc>https://example.com/sitemap.xml?type=posts&amp;page=2</loc>');
    expect($xml)->toContain('<loc>https://example.com/already.xml?a=1&amp;b=2</loc>');
    expect($xml)->not->toContain('&amp;amp;');
    expect($xml)->toContain('<loc>https://example.com/plain.xml</loc>');

    $document = new DOMDocument();
    expect($document->loadXML($xml))->toBeTrue();
});

test('sitemap index still escapes loc when escaping is disabled and after resetSitemaps', function () {
    $sitemap = new \Rumenx\Sitemap\Sitemap(['escaping' => false]);
    $sitemap->addSitemap('https://example.com/ignored.xml');
    $sitemap->resetSitemaps([
        ['loc' => 'https://example.com/<script>', 'lastmod' => null],
        ['loc' => 'https://example.com/?a=1&b=2', 'lastmod' => '2026-12-01'],
    ]);

    $xml = $sitemap->render('sitemapindex');

    expect($xml)->toContain('<loc>https://example.com/&lt;script&gt;</loc>');
    expect($xml)->not->toContain('<script>');
    expect($xml)->toContain('<loc>https://example.com/?a=1&amp;b=2</loc>');
    expect($xml)->not->toContain('ignored.xml');

    $strict = new \Rumenx\Sitemap\Sitemap(new \Rumenx\Sitemap\Config\SitemapConfig(strictMode: true));
    $strict->addSitemap('https://example.com/sitemap.xml?type=posts&page=2', '2026-12-01');
    $strictXml = $strict->render('sitemapindex');
    expect($strictXml)->toContain('<loc>https://example.com/sitemap.xml?type=posts&amp;page=2</loc>');

    $document = new DOMDocument();
    expect($document->loadXML($strictXml))->toBeTrue();
});
