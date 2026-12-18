<?php
// 検索対策（SEO）：正式URL・SNS用の情報・構造化データ・サイトマップ
// 書き出しの最後に https://hototo.jp に置きかえる（途中のURL書きかえに巻き込まれないため）
const SITE = '__SITE__';
const SITE_REAL = 'https://hototo.jp';
const SITE_NAME = 'hototo（ホトト）';
const HQ = ['@type' => 'PostalAddress', 'streetAddress' => '牧丘町杣口1010', 'addressLocality' => '山梨市', 'addressRegion' => '山梨県', 'postalCode' => '404-0002', 'addressCountry' => 'JP'];
const DEFAULT_IMG = '/wp-content/uploads/2022/07/DSC8333-1024x683.jpg';

// 日本語のURLを、検索エンジンに渡せる形（%エンコード）にする
function seo_url($path) {
    $parts = array_map('rawurlencode', explode('/', $path));
    return SITE . implode('/', $parts);
}
function seo_img($u) {
    if (!$u) $u = DEFAULT_IMG;
    $u = preg_replace('#^https?://(www\.)?hototo\.jp#', '', $u);
    return str_starts_with($u, 'http') ? $u : seo_url($u);
}

function seo_org() {
    return [
        '@type' => 'Organization', '@id' => SITE . '/#org',
        'name' => '株式会社hototo', 'alternateName' => ['ホトト', 'hototo', '農業生産法人 株式会社ホトト'],
        'url' => SITE . '/', 'logo' => SITE . '/assets/theme/assets/images/logo_horizontal.png',
        'description' => '山梨県山梨市牧丘町の農業生産法人。ぶどう園「ツチと実」、ほうとうの店「完熟屋」、加工場、古民家再生・ものづくり、教育。',
        'address' => HQ, 'telephone' => '+81-553-37-1265', 'faxNumber' => '+81-55-213-0067', 'email' => 'info@hototo.jp', 'foundingDate' => '2010-02-12', 'location' => [['@type' => 'Place', 'name' => '東京事務所', 'address' => ['@type' => 'PostalAddress', 'streetAddress' => '菊川1丁目13-8 五月女ビル 6F', 'addressLocality' => '墨田区', 'addressRegion' => '東京都', 'postalCode' => '130-0024', 'addressCountry' => 'JP']]], 'areaServed' => '山梨県',
        'founder' => seo_person(),
        'sameAs' => ['https://note.com/hototomizukami', 'https://budou-nashi.com/', 'https://kanjyukuya.jp/'],
    ];
}
function seo_person() {
    return [
        '@type' => 'Person', '@id' => SITE . '/#mizukami', 'name' => '水上篤', 'url' => SITE . '/mizukami/', 'image' => SITE . '/wp-content/uploads/2022/07/DSC8333-1024x683.jpg', 'alternateName' => 'みずかみ あつし',
        'jobTitle' => '株式会社hototo 代表取締役',
        'knowsAbout' => ['中山間地域', '農業', '6次産業', '教育', '子育て', '古民家再生', '地域づくり'],
        'affiliation' => ['@type' => 'CollegeOrUniversity', 'name' => '山梨県立大学', 'url' => 'https://makers.yamanashi-ken.ac.jp/'],
        'description' => '山梨県山梨市出身。C+A、Rafael Viñoly Architects（ニューヨーク）を経て帰郷。山梨県立大学 メイカーズ学科 客員教授。著書『資金300万円で農FIRE』（かんき出版）。',
        'sameAs' => ['https://note.com/hototomizukami', 'https://www.instagram.com/atsushi_mizukami_hototo/', 'https://makers.yamanashi-ken.ac.jp/'],
    ];
}

// パンくず（トップ > ページ）
function seo_breadcrumb($path, $title) {
    $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'トップ', 'item' => SITE . '/']];
    $segs = array_values(array_filter(explode('/', $path)));
    if (count($segs) > 1 && $segs[0] !== 'menu') $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $segs[0], 'item' => seo_url('/' . $segs[0] . '/')];
    $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $title, 'item' => seo_url($path)];
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

// 求人（Google しごと検索に載せるための情報）
function seo_jobs() {
    $org = ['@type' => 'Organization', 'name' => '株式会社hototo', 'sameAs' => SITE . '/', 'logo' => SITE . '/assets/theme/assets/images/logo_horizontal.png'];
    $loc = fn($city, $street = '', $zip = '') => ['@type' => 'Place', 'address' => array_filter(['@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => $city, 'addressRegion' => '山梨県', 'postalCode' => $zip, 'addressCountry' => 'JP'])];
    $hq = ['@type' => 'Place', 'address' => HQ];
    // 完熟屋 本店・百間店・河口湖店（kanjyukuya.jp の店舗一覧より）
    $stores = [$loc('甲州市', '塩山赤尾671', '404-0033'), $loc('笛吹市', '春日居町小松1169-2', '406-0004'), $loc('南都留郡富士河口湖町', '河口2866', '401-0304')];
    $pay = fn($min, $unit, $max = null) => ['@type' => 'MonetaryAmount', 'currency' => 'JPY', 'value' => array_filter(['@type' => 'QuantitativeValue', 'minValue' => $min, 'maxValue' => $max, 'unitText' => $unit])];
    $base = ['@context' => 'https://schema.org', '@type' => 'JobPosting', 'datePosted' => '2026-12-05', 'validThrough' => '2027-12-31T23:59', 'hiringOrganization' => $org, 'directApply' => false];
    $jobs = [
        ['正社員（店舗・加工場・農園の仕組みをつくる仕事）', 'FULL_TIME', [$hq], $pay(300000, 'MONTH'), '山梨のぶどう園・ほうとう店・加工場で、現場を回す仕組みをつくる正社員を募集します。月給30万円から。水上篤の考え方に共感できる方を歓迎します。'],
        ['業務委託（お店・加工場の運営を任せる個人事業主）', 'CONTRACTOR', $stores, $pay(350000, 'MONTH', 1000000), 'ほうとう店「完熟屋」や加工場の運営を、個人事業主として任せます。月35万円〜100万円（経験・実績により待遇に差があります）。'],
        ['職人・元大工（業務委託・古民家再生や建築）', 'CONTRACTOR', [$hq], $pay(420000, 'MONTH'), '古民家の改修や店舗・倉庫づくりを担う職人さんを募集します。元大工・元職人の方歓迎。業務委託で月42万円〜（経験・技術により待遇に差があります）。'],
        ['アルバイト（ほうとう店「完熟屋」）', 'PART_TIME', $stores, $pay(1200, 'HOUR'), 'ほうとう店「完熟屋」（甲州・百間・河口湖）のアルバイト。時給1,200円〜。仕込みは加工場で済ませてあるので、店では温めて出すのが中心です。'],
        ['アルバイト（まっさと加工場）', 'PART_TIME', [$loc('甲州市', '小屋敷')], $pay(1300, 'HOUR'), 'ほうとうの具材や味噌などをつくる加工場のアルバイト。時給1,300円〜。'],
        ['季節アルバイト（ぶどう園「ツチと実」）', ['PART_TIME', 'TEMPORARY'], [$hq], $pay(1500, 'HOUR'), '山梨市牧丘町のぶどう園「ツチと実」の季節アルバイト。時給1,500円〜。'],
    ];
    $out = [];
    foreach ($jobs as [$t, $type, $locs, $salary, $d]) {
        $out[] = $base + ['title' => $t, 'employmentType' => $type, 'jobLocation' => count($locs) === 1 ? $locs[0] : $locs, 'baseSalary' => $salary,
            'description' => '<p>' . $d . '</p><p>応募はメール（info@hototo.jp）で。株式会社hototo（山梨県山梨市牧丘町）。</p>'];
    }
    return $out;
}
function seo_intern() {
    return ['@context' => 'https://schema.org', '@type' => 'JobPosting', 'title' => '農業研修生・インターン（寮費無料・15日〜1年）',
        'employmentType' => 'INTERN', 'datePosted' => '2026-12-05', 'validThrough' => '2027-12-31T23:59', 'directApply' => false,
        'hiringOrganization' => ['@type' => 'Organization', 'name' => '株式会社hototo', 'sameAs' => SITE . '/'],
        'jobLocation' => ['@type' => 'Place', 'address' => HQ],
        'baseSalary' => ['@type' => 'MonetaryAmount', 'currency' => 'JPY', 'value' => ['@type' => 'QuantitativeValue', 'minValue' => 30000, 'maxValue' => 70000, 'unitText' => 'MONTH']],
        'description' => '<p>山梨のぶどう園・加工場・お店で、農業を現場で学ぶ研修生・インターンを募集。期間は15日から1年。寮は無料。研修手当は月3万〜7万円。1年後に正社員登用あり。農業未経験の方がほとんどです。</p>'];
}

// <head> に出すもの
function seo_head() {
    $path = $GLOBALS['OUT_PATH'] ?? '/';
    $url = seo_url($path);
    $t = $GLOBALS['PAGE_TITLE']; $d = $GLOBALS['PAGE_DESC'];
    $img = seo_img($GLOBALS['OG_IMAGE'] ?? '');
    $h = '';
    if (!empty($GLOBALS['NOINDEX'])) $h .= "<meta name=\"robots\" content=\"noindex\">\n";
    else $h .= '<link rel="canonical" href="' . esc_attr($url) . "\">\n";
    foreach (['og:site_name' => SITE_NAME, 'og:type' => $path === '/' ? 'website' : (($GLOBALS['BODY_CLASS'] ?? '') === 'single' ? 'article' : 'website'),
              'og:title' => $t, 'og:description' => $d, 'og:url' => $url, 'og:image' => $img, 'og:locale' => (($GLOBALS['LANG'] ?? 'ja') === 'en' ? 'en_US' : 'ja_JP')] as $k => $v)
        $h .= '<meta property="' . $k . '" content="' . esc_attr($v) . "\">\n";
    $h .= "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    $ld = $GLOBALS['JSONLD'] ?? [];
    if ($path !== '/' && empty($GLOBALS['NOINDEX'])) $ld[] = seo_breadcrumb($path, preg_replace('/\s*｜.*$/u', '', $t));
    foreach ($ld as $j) {
        if (!isset($j['@context'])) $j = ['@context' => 'https://schema.org'] + $j;
        $h .= '<script type="application/ld+json">' . json_encode($j, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
    return $h;
}

// サイトマップと robots.txt
function seo_sitemap($root, $paths) {
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    // 更新日：ページ本文（<main>）が前回から変わったときだけ、今日の日付にする
    $dbf = "$root/data/lastmod.json"; $db = is_file($dbf) ? json_decode(file_get_contents($dbf), true) : [];
    $new = [];
    foreach ($paths as $p => $pri) {
        $f = trim($p, '/') === '' ? "$root/index.html" : "$root/" . trim($p, '/') . '/index.html';
        $h = is_file($f) ? file_get_contents($f) : '';
        $h = preg_match('#<main\b.*</main>#s', $h, $m) ? $m[0] : $h;
        $hash = md5($h);
        $date = (isset($db[$p]) && $db[$p][0] === $hash) ? $db[$p][1] : date('Y-m-d');
        $new[$p] = [$hash, $date];
        $x .= '  <url><loc>' . htmlspecialchars(seo_url($p)) . '</loc><lastmod>' . $date . "</lastmod><priority>$pri</priority></url>\n";
    }
    file_put_contents($dbf, json_encode($new, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
    file_put_contents("$root/sitemap.xml", str_replace(SITE, SITE_REAL, $x . "</urlset>\n"));
    file_put_contents("$root/robots.txt", "User-agent: *\nAllow: /\nDisallow: /src/\nDisallow: /build/\nDisallow: /tools/\nDisallow: /data/\n\nSitemap: " . SITE_REAL . "/sitemap.xml\n");
}


// 中核メンバー3職種の求人
function seo_core_jobs() {
    $org = ['@type' => 'Organization', 'name' => '株式会社hototo', 'sameAs' => SITE . '/', 'logo' => SITE . '/assets/theme/assets/images/logo_horizontal.png'];
    $base = ['@context' => 'https://schema.org', '@type' => 'JobPosting', 'datePosted' => '2026-12-17', 'validThrough' => '2027-12-31T23:59', 'hiringOrganization' => $org, 'directApply' => false,
        'employmentType' => ['FULL_TIME', 'CONTRACTOR'], 'jobLocation' => ['@type' => 'Place', 'address' => HQ]];
    $jobs = [
        ['事業統括マネージャー（COO候補）', 520000, '完熟屋3店舗、加工場・倉庫、ぶどう園の運営を統括する、会社の要となるポジション。月額52万円＋インセンティブ（全社の営業利益が前年を超えた分の5%）。'],
        ['現場監督（施設・設備管理責任者）', 450000, '店舗・加工場・古民家の改修工事を段取りし、職人を動かすポジション。月額45万円＋インセンティブ（工事を予算内・期日内で完了したら1件5〜20万円）。'],
        ['社長補佐（仕組み化推進担当）', 400000, '代表の構想をタスク・期日・担当に分け、マニュアルや仕組みにして現場に定着させるポジション。月額40万円＋インセンティブ。'],
    ];
    $out = [];
    foreach ($jobs as [$t, $p, $d]) {
        $out[] = $base + ['title' => $t, 'baseSalary' => ['@type' => 'MonetaryAmount', 'currency' => 'JPY', 'value' => ['@type' => 'QuantitativeValue', 'value' => $p, 'unitText' => 'MONTH']],
            'description' => '<p>' . $d . '</p><p>株式会社hototo（山梨県山梨市）。ぶどう園「ツチと実」、ほうとう店「完熟屋」3店舗、加工場・倉庫「まっさと」を運営。応募はメール（info@hototo.jp）で。</p>'];
    }
    return $out;
}
