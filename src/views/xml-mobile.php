<?= '<'.'?'.'xml version="1.0" encoding="UTF-8"?>'."\n" ?>
<?php
$escapeXml = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8', false);
};
if (null != $style) {
    echo '<'.'?'.'xml-stylesheet href="'.$escapeXml($style).'" type="text/xsl"?>'."\n";
}
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:mobile="http://www.google.com/schemas/sitemap-mobile/1.0">
<?php foreach ($items as $item) : ?>
	<url>
		<loc><?= isset($item['loc']) ? $escapeXml($item['loc']) : '' ?></loc>
		<mobile:mobile/>
	</url>
<?php endforeach; ?>
</urlset>
