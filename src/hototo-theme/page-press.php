<?php
/**
 * Template Name: 取材・メディアの方へ (Press)
 */
get_header();
$img  = home_url( '/wp-content/uploads' );
$form = 'https://docs.google.com/forms/d/e/1FAIpQLSelZURBNqEjUpeC2rEVk9EZcH2DMYqiTGZFu5hr68k0C4zdHg/viewform';
$fixed = array(
	array( '4万円', '壊れたスチームコンベクションオーブン', '排水ポンプをばらして直し、加工場で毎日使う調理器具に。' ),
	array( '無料', '約300年前の古民家の柱', '削って傷みを直し、椅子として生まれ変わらせた。' ),
	array( '無料', '捨てられたiPhone', '修理して、携帯電話として現役で使っている。' ),
	array( '1kg 47円', '廃材になった鉄の部品', 'きれいに組み合わせて、ランプシェードに。' ),
);
$photos = array(
	array( '/2019/05/60175543_2241906415888978_3746383346758844416_o-1024x768.jpg', '解体した古材を運び出す' ),
	array( '/2022/06/W1024Q75_DSC_0051-2.jpg', '古い建物を直したほうとうの店' ),
	array( '/2019/05/B009.jpg', 'ぶどう園「ツチと実」' ),
	array( '/2019/05/hototo001-752.jpg', '講演する水上篤' ),
);
$topics = array(
	array( '人手不足', '少ない人数でも回る現場', '作業指示書と動画、自作の予約・レジの仕組み、AI。一人の頑張りに頼らない店と加工場の回し方。' ),
	array( '物価高・食の値段', '安く手に入れて、直して使う', '中古の厨房機械を直して使い、余った作物を加工して商品に。設備と原料のコストを下げる工夫。' ),
	array( '空き家・古民家', '古い建物を、自分たちで直して使う', 'ほうとうの店や加工場は、古い建物を自分たちで改修したもの。直した建物で、実際に営業しています。' ),
	array( '農業の担い手不足', '畑と加工と店を、ひとつの会社で', 'ぶどう園から加工、飲食店まで。農業を「一次産業」で終わらせず、若い人が食べていける形に。' ),
	array( '若者の地方移住', '20代が、地方で何でもできる人になる', '研修生（寮費無料）から始めて、畑・加工・店・建築を覚える。一人が何役もこなす「現代の百姓」。' ),
	array( 'AIと仕事', '手を動かす人が、AIで仕組みを書く', '現場の人が自分でAIを使い、手順書や予約の仕組みをつくる。地方の小さな会社のAI活用。' ),
	array( 'インバウンド', '富士山のふもとで、郷土料理を', '河口湖の店には海外からのお客さんも多く訪れます。ほうとうという郷土料理を、世界の人に。' ),
	array( '修理する権利・循環型経済', '「買い替える」から「直して使う」へ', '世界で広がる修理と循環の流れを、山梨の現場で日本式に実証しています。' ),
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
    <h1 class="co-h1">捨てられたものを、<br><span class="shu">直して、事業にする</span>。</h1>
    <p class="co-lead">山梨の農業生産法人 株式会社hototo（ホトト）は、まだ使えるのに捨てられた機械や建物、売りものにならない作物を直して、ぶどう園・ほうとうの店・加工場を営んでいます。代表 水上篤への取材を受け付けています。</p>
    <a class="pr-news" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>">
      <span class="pr-news-tag">NEWS · 2026.12</span>
      <span class="pr-news-body">捨てられた機械や古民家を直す現場を、一般に公開する「見学・再生ラボ」を始めました。</span>
      <span class="pr-news-arr">→</span>
    </a>
    <div class="pol-links pr-top">
      <a class="mail" href="<?php echo esc_url( $form ); ?>" target="_blank" rel="noopener">取材を申し込む →</a>
      <a class="mail" href="#topics">話題のテーマとホトト ↓</a>
      <a class="mail" href="#facts">基本情報 ↓</a>
    </div>
  </div>
</section>

<section class="pr-photos" aria-label="現場の写真">
  <?php foreach ( $photos as $ph ) : ?>
  <figure><img src="<?php echo esc_url( $img . $ph[0] ); ?>" alt="<?php echo esc_attr( $ph[1] ); ?>" loading="lazy"><figcaption><?php echo esc_html( $ph[1] ); ?></figcaption></figure>
  <?php endforeach; ?>
</section>

<section class="rc-sec rc-dark" id="fixed">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">01</div>
    <div class="rc-label"><b>01</b> &nbsp; BEFORE → AFTER</div>
    <h2 class="rc-h2">いくらで手に入れて、<br><span class="shu">どう直したか</span>。</h2>
    <div class="pr-fixed">
      <?php foreach ( $fixed as $f ) : ?>
      <article>
        <div class="pr-price"><?php echo esc_html( $f[0] ); ?></div>
        <h3><?php echo esc_html( $f[1] ); ?></h3>
        <p><?php echo esc_html( $f[2] ); ?></p>
      </article>
      <?php endforeach; ?>
    </div>
    <blockquote class="pr-quote">
      <p>「まだ使えるのに捨てられたもの、みんながゴミだとあきらめたもの。<br>ホトトの事業は、いつもそこから始まります。」</p>
      <cite>— 水上篤（株式会社hototo 代表）</cite>
    </blockquote>
  </div>
</section>

<section class="rc-sec" id="topics">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">02</div>
    <div class="rc-label"><b>02</b> &nbsp; TOPICS</div>
    <h2 class="rc-h2">いま話題のテーマと、<br><span class="shu">ホトトでお見せできること</span>。</h2>
    <p class="cr-intro">ニュースや特集のテーマに合わせて、現場とお話を用意できます。</p>
    <div class="pr-topics">
      <?php foreach ( $topics as $t ) : ?>
      <article>
        <div class="pr-theme"><?php echo esc_html( $t[0] ); ?></div>
        <h3><?php echo esc_html( $t[1] ); ?></h3>
        <p><?php echo esc_html( $t[2] ); ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="rc-sec rc-dark" id="stories">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">03</div>
    <div class="rc-label"><b>03</b> &nbsp; PEOPLE</div>
    <h2 class="rc-h2">話を聞くなら、<span class="shu">この人</span>。</h2>
    <div class="pr-person">
      <img src="<?php echo esc_url( $img . '/2019/05/hototo001-752.jpg' ); ?>" alt="水上篤" loading="lazy">
      <div>
        <h3>水上篤（みずかみ あつし）</h3>
        <p>1978年、山梨県山梨市生まれ。東京のC+A、ニューヨークのRafael Viñoly Architectsで建築の設計に携わり、2010年に山梨へ戻る。ぶどう園から始めて、ほうとうの店、加工場、古民家再生へ。著書『資金300万円で農FIRE』（かんき出版）。山梨県立大学 メイカーズ学科 客員教授。</p>
        <ul class="pr-tags"><li>中山間地域</li><li>古民家再生</li><li>修理と再生</li><li>農FIRE</li><li>20代の地方キャリア</li><li>AIと地方の仕事</li></ul>
        <a class="pr-more" href="<?php echo esc_url( home_url( '/mizukami/' ) ); ?>">プロフィールと掲載歴 →</a>
      </div>
    </div>
  </div>
</section>

<section class="rc-sec" id="facts">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">04</div>
    <div class="rc-label"><b>04</b> &nbsp; FACT SHEET</div>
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
    <div class="rc-big" aria-hidden="true">05</div>
    <div class="rc-label"><b>05</b> &nbsp; WHEN TO SHOOT</div>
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
    <div class="rc-label" style="color: rgba(244,238,224,.6)"><b>06</b> &nbsp; CONTACT</div>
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
