// Preview builder for the Zaitouna block theme.
// Renders templates/front-page.html into a standalone static page by:
//  - inlining template parts (parts/*.html)
//  - inlining patterns (patterns/*.php) with the PHP template tags resolved
//  - stripping block comments (the inner HTML is already real markup)
//  - linking the theme's main.css and fonts
// Output: preview/index.html (open locally or screenshot with headless Chrome).

import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const theme = join(root, 'wp-content/themes/zaitouna');
const THEME_URI_PLACEHOLDER = '__THEME_URI__';

const read = (p) => readFileSync(p, 'utf8');

function resolvePhp(source) {
	let out = source;
	// get_template_directory_uri() echo -> placeholder path
	out = out.replace(
		/<\?php\s*echo\s+esc_url\(\s*get_template_directory_uri\(\)\s*\);\s*\?>/g,
		THEME_URI_PLACEHOLDER
	);
	// Static form branch of the reservation pattern: drop the PHP, keep the
	// fallback markup (strip the do_shortcode line and the else-block braces).
	out = out.replace(/<\?php[\s\S]*?\?>/g, (m) => {
		if (m.includes('do_shortcode') || m.includes('get_option') || m.includes('esc_url')) return '';
		return ''; // all remaining php tags are logic only
	});
	// Pattern file header (Title:/Slug: doc block) already removed above.
	return out;
}

function stripBlockComments(html) {
	return html
		.replace(/<!--\s*\/?wp:[^>]*-->/g, '')
		.replace(/<!--\s*wp:[\s\S]*?-->/g, '');
}

function inlineTemplateParts(html) {
	return html.replace(
		/<!--\s*wp:template-part\s+\{"slug":"([^"]+)"[^}]*\}\s*\/-->/g,
		(_, slug) => resolvePhp(read(join(theme, 'parts', `${slug}.html`)))
	);
}

function inlinePatterns(html) {
	return html.replace(
		/<!--\s*wp:pattern\s+\{"slug":"zaitouna\/([^"]+)"\}\s*\/-->/g,
		(_, slug) => resolvePhp(read(join(theme, 'patterns', `${slug}.php`)))
	);
}

let page = read(join(theme, 'templates/front-page.html'));
page = inlineTemplateParts(page);
page = inlinePatterns(page);
page = inlineTemplateParts(page); // in case a pattern referenced a part
page = stripBlockComments(page);
// The preview exists for screenshots: drop the entrance-animation classes so
// captures never race the animation (the live site keeps them).
page = page.replace(/\s?zt-anim(--d\d)?/g, '');

const doc = `<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>زيتونة | مشويات وأكل مصري أصيل</title>
<link rel="stylesheet" href="${THEME_URI_PLACEHOLDER}/assets/css/main.css" />
</head>
<body>
${page}
</body>
</html>
`;

mkdirSync(join(root, 'preview'), { recursive: true });
writeFileSync(
	join(root, 'preview/index.html'),
	doc.replaceAll(THEME_URI_PLACEHOLDER, '../wp-content/themes/zaitouna')
);
console.log('preview/index.html written');
