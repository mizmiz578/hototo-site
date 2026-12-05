# hototo-site

hototo.jp のホームページ（静的サイト）。Claude から更新して、GitHub Pages で公開する。

## 中身
- `src/hototo-theme/` … 元の WordPress テーマ（v2.5.1）。デザインと文章はここを直す
- `build/build.php` … テーマから `index.html` などを書き出す。`php build/build.php`
- `lab/` … 牧丘再生ラボ
- `data/note.json` … note.com の記事一覧（あればトップの WORDS に出る）
- `build/seo.php` … 検索対策（正式URL・SNS用情報・構造化データ・サイトマップ）。主要ページのタイトルと説明は `build/build.php` の `$SEO`
