<?php
/**
 * Template Name: 会社情報 (Company)
 */
get_header();
$img = home_url( '/wp-content/uploads' );
$map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( '山梨県山梨市牧丘町杣口1010' );
?>

<main class="company">

<section class="co-hero">
  <div class="rc">
    <div class="rc-eyebrow"><span class="dot"></span>COMPANY · 会社情報</div>
    <h1 class="co-h1">農業生産法人<br><span class="shu">株式会社 hototo</span></h1>
    <p class="co-lead">山梨県山梨市牧丘町に本社を置き、農業・食・建築・教育をまたいで、地域で動く仕組みをつくっています。</p>
  </div>
</section>

<section class="rc-sec co-info">
  <div class="rc co-grid">
    <div>
      <div class="rc-label"><b>01</b> &nbsp; PROFILE</div>
      <h2 class="rc-h2">会社概要</h2>
    </div>
    <dl class="co-dl">
      <div><dt>社名</dt><dd>農業生産法人 株式会社hototo（ホトト）</dd></div>
      <div><dt>本社</dt><dd>〒404-0002<br>山梨県山梨市牧丘町杣口1010<br><a href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener" class="co-map">Googleマップで見る ↗</a></dd></div>
      <div><dt>代表</dt><dd>代表取締役　水上 篤</dd></div>
      <div><dt>設立</dt><dd>2010年（平成22年）2月12日</dd></div>
      <div><dt>資本金</dt><dd>300万円</dd></div>
      <div><dt>電話</dt><dd><a href="tel:0553371265">0553-37-1265</a></dd></div>
      <div><dt>FAX</dt><dd>0552-13-0067</dd></div>
      <div><dt>メール</dt><dd><a href="mailto:info@hototo.jp">info@hototo.jp</a></dd></div>
      <div><dt>適格請求書<br>発行事業者登録番号</dt><dd class="co-mono">T9090001009412</dd></div>
      <div><dt>事業内容</dt><dd>ぶどうの栽培・販売（ツチと実）／ほうとう店の運営（完熟屋）／農産物の加工／古民家再生・建築／教育・講演</dd></div>
    </dl>
  </div>
</section>

<section class="rc-sec rc-dark">
  <div class="rc">
    <div class="rc-label"><b>02</b> &nbsp; LOCATIONS</div>
    <h2 class="rc-h2">拠点</h2>
    <div class="co-places">
      <div><span class="rc-tag">HEAD OFFICE · FARM</span><h3>本社・ぶどう園「ツチと実」</h3><p>〒404-0002<br>山梨県山梨市牧丘町杣口1010</p></div>
      <div><span class="rc-tag">SHOP</span><h3>完熟屋 本店</h3><p>〒404-0033<br>山梨県甲州市塩山赤尾671</p></div>
      <div><span class="rc-tag">OFFICE</span><h3>東京事務所</h3><p>〒130-0024<br>東京都墨田区菊川1丁目13-8<br>五月女ビル 6F</p></div>
      <div><span class="rc-tag">SHOP</span><h3>完熟屋 百間店</h3><p>〒406-0004<br>山梨県笛吹市春日居町小松1169-2</p></div>
      <div><span class="rc-tag">SHOP</span><h3>完熟屋 河口湖店</h3><p>〒401-0304<br>山梨県南都留郡富士河口湖町河口2866</p></div>
      <div><span class="rc-tag">KITCHEN</span><h3>まっさと加工場</h3><p>山梨県甲州市小屋敷</p></div>
    </div>
  </div>
</section>

<section class="rc-sec">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">03</div>
    <div class="rc-label"><b>03</b> &nbsp; REPRESENTATIVE</div>
    <h2 class="rc-h2">代表プロフィール</h2>
    <p class="co-note">メディアの方向けのプロフィール（コピーして使えます）は、<a href="<?php echo esc_url( home_url( '/mizukami/' ) ); ?>">水上篤のページ</a>にあります。</p>
    <div class="co-rep">
      <figure><img src="<?php echo esc_url( $img . '/2022/07/DSC8333-1024x683.jpg' ); ?>" alt="代表 水上篤" loading="lazy"></figure>
      <div class="co-rep-body">
        <div class="co-name">水上 篤<small>みずかみ あつし ／ 1978年生まれ</small></div>
        <ul class="co-roles">
          <li>株式会社hototo 代表取締役</li>
          <li>山梨県立大学 メイカーズ学科 客員教授</li>
          <li>著書『農FIRE』（かんき出版）</li>
        </ul>
        <p>山梨県山梨市出身。葡萄農家であり、飲食店経営者であり、古民家再生の設計者であり、ロボット加工の研究者であり、大学教員でもある。異なる領域をつなぎ、「地方に未来のものづくりを生み出す」をテーマに、ハイテクと地域資源を組み合わせた独自のローカル産業モデルを描いている。</p>
        <p>大学卒業後、C+A（Coelacanth and Associates）で建築を学び、26歳で渡米。ニューヨークの Rafael Viñoly Architects で世界的な建築の現場に触れ、2007年にはニューヨークで働きながら起業。都市での暮らしの中で「答えは、生まれ育った風土にこそある」と気づき、山梨へ戻る。</p>
        <p>現在は農業・飲食・古民家・ロボット・教育を組み合わせ、「風土をデザインする事業家」として、次の時代のローカルのあり方を山梨から提案している。</p>
      </div>
    </div>

    <div class="co-fields">
      <div><b>農業</b><span>巨峰・シャインマスカットの栽培、農産加工、食の体験教育</span></div>
      <div><b>建築・場づくり</b><span>古民家再生、地域資源を活かした建築と空間デザイン</span></div>
      <div><b>ロボット・AI</b><span>6軸ロボットアームによる木材加工・食品の自動化、移動型加工場の開発</span></div>
      <div><b>飲食店経営</b><span>ほうとう『完熟屋』、インバウンド向けの飲食</span></div>
      <div><b>教育・研究</b><span>大学講義、地域教育プロジェクト、ボードゲーム教材の開発</span></div>
      <div><b>著作</b><span>『農FIRE』（かんき出版）ほか</span></div>
    </div>

    <blockquote class="co-vision">
      <p>「風土をデザインし、<br><span class="shu">地域の未来を再構築する。</span>」</p>
      <footer>AIとロボットを取り入れ、農・食・建築・教育を横断する「次世代ローカル産業」の形を山梨からつくり、子どもも大人も「自分の生き方をつくれる地域」を広げていくことを目指しています。</footer>
    </blockquote>
  </div>
</section>

<section class="rc-cta">
  <div class="rc">
    <div class="rc-label" style="color: rgba(244,238,224,.6)"><b>04</b> &nbsp; CONTACT</div>
    <h2 class="rc-h2">お問い合わせは、<span class="shu">フォーム</span>から。</h2>
    <p>取材・講演のご依頼、お取引のご相談などは、フォームからお送りください。</p>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( home_url( '/お問い合わせ・アクセス/' ) ); ?>">お問い合わせ →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>">講演のご依頼 →</a>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>
