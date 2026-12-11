<?= '<'.'?'.'xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<?php
$escapeXml = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8', false);
};
?>
<rdf:RDF xmlns="http://rorweb.com/0.1/" xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#">
<Resource rdf:about="sitemap">
	<title><?= $escapeXml($channel['title']) ?></title>
	<url><?= $escapeXml($channel['link']) ?></url>
	<type>sitemap</type>
</Resource>
<?php foreach ($items as $item) : ?>
<Resource>
	<url><?= $escapeXml($item['loc']) ?></url>
	<title><?= $escapeXml($item['title']) ?></title>
	<updated><?= date('Y-m-d\TH:i:sP', strtotime($item['lastmod'])) ?></updated>
	<updatePeriod><?= $escapeXml($item['freq']) ?></updatePeriod>
	<sortOrder><?= $escapeXml($item['priority']) ?></sortOrder>
	<resourceOf rdf:resource="sitemap"/>
</Resource>
<?php endforeach; ?>
</rdf:RDF>