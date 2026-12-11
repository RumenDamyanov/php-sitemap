<?= '<'.'?'.'xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<?php
$escapeXml = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8', false);
};
?>
<rss version="2.0" xmlns:ror="http://rorweb.com/0.1/" >
<channel>
	<title><?= $escapeXml($channel['title']) ?></title>
	<link><?= $escapeXml($channel['link']) ?></link>
<?php foreach ($items as $item) : ?>
	<item>
		<link><?= $escapeXml($item['loc']) ?></link>
		<title><?= $escapeXml($item['title']) ?></title>
		<ror:updated><?= date('Y-m-d\TH:i:sP', strtotime($item['lastmod'])) ?></ror:updated>
		<ror:updatePeriod><?= $escapeXml($item['freq']) ?></ror:updatePeriod>
		<ror:sortOrder><?= $escapeXml($item['priority']) ?></ror:sortOrder>
		<ror:resourceOf>sitemap</ror:resourceOf>
	</item>
<?php endforeach; ?>
</channel>
</rss>