<?php
/**
 * Template Name: 取材・メディアの方へ (Press)
 */
get_header();
$img  = home_url( '/wp-content/uploads' );
$form = 'https://docs.google.com/forms/d/e/1FAIpQLSelZURBNqEjUpeC2rEVk9EZcH2DMYqiTGZFu5hr68k0C4zdHg/viewform';
$stories = array(
	array( '捨てられたものから、事業をつくる農業法人', '4万円で手に入れた壊れたスチームコンベクションオーブンを直して加工場で毎日使う。1kg 47円の廃材の鉄をランプシェードに、約300年前の古民家の柱を椅子に。「まだ使えるのに捨てられたもの」から始める、修理と再生の会社です。', array( '修理', '再生', 'もったいない', 'サーキュラーエコノミー' ), home_url( '/lab/' ) ),
	array( 'ニューヨークの建築設計から、山梨のぶどう畑へ', '東京のC+A、ニューヨークのRafael Viñoly Architectsで建築の設計に携わり、2010年に故郷の山梨へ。ぶどう園から始めて、ほうとうの店、加工場、古民家再生まで広げてきました。', array( 'Uターン', '移住', '建築家', '人物' ), home_url( '/mizukami/' ) ),
	array( '資金300万円で「農FIRE」', '著書『資金300万円で農FIRE』で書いた、小さく稼いで自由に生きる働き方。大きな資本がなくても、土地と技術と仕組みで暮らしを立てる方法を、自分の会社で実践しています。', array( '農FIRE', '働き方', '地方で稼ぐ', '著者インタビュー' ), home_url( '/nofire/' ) ),
	array( '人が減る中山間地域を、仕組みとAIで回す', '作業指示書、自作の予約やレジの仕組み、AI。一人の頑張りに頼らず、少ない人数でも回る現場をつくっています。人口減少の最前線にある山あいの村の、具体的な処方箋です。', array( '中山間地域', '人手不足', 'AI活用', '地方創生' ), home_url( '/経営方針-2/' ) ),
	array( '世界の最先端を、日本式に山梨で実証する', '修理する権利、ローカルなものづくり（Fab City）、里山、FIRE、ポリワーク。いま世界で注目される5つの流れを、山梨の現場で実際に動かして確かめています。', array( '修理する権利', 'SATOYAMA', 'サステナビリティ', '海外比較' ), home_url( '/trends/' ) ),
	array( '20代が「現代の百姓」になる会社', '畑に出て、木を削り、店に立ち、AIで仕組みを書く。一人が何役もこなす働き方を、研修生（寮費無料）から学べます。これまでに大学・スクール・現場で育てた人材は約800人です。', array( '若者', 'キャリア', '農業の担い手', '教育' ), home_url( '/career/' ) ),
);
$seasons = array(
	array( '夏〜秋', 'ぶどう園「ツチと実」のぶどう狩り。年間約2万人が訪れる畑のにぎわい。' ),
	array( '秋〜冬', '加工場でのかぼちゃや味噌の仕込み。ほうとうの店「完熟屋」がいちばん混む季節。' ),
	array( '11月〜5月', '見学・再生ラボ。捨てられた機械や古民家を直す現場を見学できます。' ),
	array( '通年', '古民家・店舗の改修、機械の修理、代表インタビュー、講演の様子。' ),
);
$faq = include __DIR__ . '/inc/press-faq.php';
?>

<main class="press">

<section class="co-hero pr-hero">
  <div class="rc">
    <div class="rc-eyebrow"><span class="dot"></span>PRESS · 取材・メディアの方へ</div>
    <h1 class="co-h1">取材・メディアの<br><span class="shu">みなさまへ</span>。</h1>
    <p class="co-lead">山梨の農業生産法人 株式会社hototo（ホトト）と代表 水上篤への取材を受け付けています。テレビ、新聞、雑誌、WEB、ラジオ、ポッドキャスト、書籍の企画まで。農業・食・建築・教育・地方創生をまたぐ現場なので、いろいろな切り口で取材していただけます。</p>
    <div class="pol-links pr-top">
      <a class="mail" href="<?php echo esc_url( $form ); ?>" target="_blank" rel="noopener">取材を申し込む →</a>
      <a class="mail" href="#stories">お話しできること ↓</a>
      <a class="mail" href="#facts">基本情報 ↓</a>
    </div>
  </div>
</section>

<section class="rc-sec rc-dark" id="stories">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">01</div>
    <div class="rc-label"><b>01</b> &nbsp; TOPICS</div>
    <h2 class="rc-h2">こんなお話が、<span class="shu">できます</span>。</h2>
    <p class="pr-sub">ご取材の切り口の参考になればうれしいです。</p>
    <div class="pr-stories">
      <?php foreach ( $stories as $i => $s ) : ?>
      <article class="rc-vcard">
        <div class="no"><?php echo sprintf( '%02d', $i + 1 ); ?></div>
        <h3><?php echo esc_html( $s[0] ); ?></h3>
        <p><?php echo esc_html( $s[1] ); ?></p>
        <ul class="pr-tags"><?php foreach ( $s[2] as $t ) : ?><li><?php echo esc_html( $t ); ?></li><?php endforeach; ?></ul>
        <a class="pr-more" href="<?php echo esc_url( $s[3] ); ?>">くわしく →</a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="rc-sec" id="facts">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">02</div>
    <div class="rc-label"><b>02</b> &nbsp; FACT SHEET</div>
    <h2 class="rc-h2">記事に使える<span class="shu">基本情報</span>。</h2>
    <dl class="pr-facts">
      <div><dt>会社名</dt><dd>株式会社hototo（ホトト）／農業生産法人</dd></div>
      <div><dt>本社</dt><dd>山梨県山梨市牧丘町杣口1010</dd></div>
      <div><dt>代表</dt><dd>水上篤（みずかみ あつし）代表取締役。1978年 山梨県山梨市生まれ</dd></div>
      <div><dt>事業</dt><dd>ぶどう園「ツチと実」（年間約2万人が来園）／ほうとう「完熟屋」3店舗（甲州・百間・河口湖）／まっさと加工場／古民家・店舗の再生／教育・講演／見学・再生ラボ</dd></div>
      <div><dt>代表の経歴</dt><dd>C+A（東京）、Rafael Viñoly Architects（ニューヨーク）で建築設計に携わり、2010年に山梨へ戻る</dd></div>
      <div><dt>大学</dt><dd>山梨県立大学 特任教授・メイカーズ学科 客員教授</dd></div>
      <div><dt>著書</dt><dd>『資金300万円で農FIRE』（かんき出版、2024年）</dd></div>
      <div><dt>講演</dt><dd>奈良県庁、山梨県庁、茨城県庁、全国中山間地域協議会 ほか</dd></div>
      <div><dt>写真・動画</dt><dd>お貸しします（畑・加工場・お店・古民家再生や修理の現場）。お問い合わせください</dd></div>
      <div><dt>掲載・出演</dt><dd>いなかスイッチ、AERA with Kids、週刊ダイヤモンド、Daytona、NHK「ゆうどき」ほか（<a href="<?php echo esc_url( home_url( '/mizukami/#media' ) ); ?>">一覧</a>）</dd></div>
    </dl>
  </div>
</section>

<section class="rc-sec rc-dark">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">03</div>
    <div class="rc-label"><b>03</b> &nbsp; WHEN TO SHOOT</div>
    <h2 class="rc-h2">季節ごとの、<span class="shu">撮れる絵</span>。</h2>
    <ul class="rc-points">
      <?php foreach ( $seasons as $s ) : ?><li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="rc-sec">
  <div class="rc">
    <div class="rc-label"><b>Q&amp;A</b> &nbsp; FOR THE PRESS</div>
    <h2 class="rc-h2">取材の<span class="shu">よくある質問</span>。</h2>
    <div class="fq-list">
      <?php foreach ( $faq as $qa ) : ?>
      <details>
        <summary><span class="q">Q</span><?php echo esc_html( $qa[0] ); ?><i aria-hidden="true"></i></summary>
        <p><span class="a">A</span><?php echo esc_html( $qa[1] ); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
    <p class="pr-en">For international media: please see our <a href="<?php echo esc_url( home_url( '/en/' ) ); ?>">English page</a> or write to <a href="mailto:info@hototo.jp">info@hototo.jp</a>.</p>
  </div>
</section>

<section class="rc-cta">
  <div class="rc">
    <div class="rc-label" style="color: rgba(244,238,224,.6)"><b>04</b> &nbsp; CONTACT</div>
    <h2 class="rc-h2">取材のご依頼は、<span class="shu">こちら</span>へ。</h2>
    <p>お問い合わせフォームで「取材・講演のご依頼」を選び、媒体名・企画の内容・希望の日程をお書きください。写真・動画の貸し出しもご相談ください。メール（info@hototo.jp）、電話（0553-37-1265）でも受け付けています。</p>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( $form ); ?>" target="_blank" rel="noopener">取材を申し込む →</a>
      <a class="mail" href="mailto:info@hototo.jp">info@hototo.jp →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/mizukami/' ) ); ?>">代表 水上篤のプロフィール →</a>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>
