<?php
/**
 * Template Name: 水上篤 (Profile)
 */
get_header();
$img  = home_url( '/wp-content/uploads' );
$notes = function_exists( 'hototo_fetch_note_rss' ) ? hototo_fetch_note_rss( '', 3 ) : array();
$short = '水上篤（みずかみ・あつし）1978年、山梨県山梨市生まれ。株式会社hototo代表取締役。山梨県立大学 メイカーズ学科 客員教授。C+A、Rafael Viñoly Architects（ニューヨーク）で建築に携わったのち、2010年に山梨へ戻りhototoを設立。著書『農FIRE』（かんき出版）。';
$long  = $short . 'ぶどう園「ツチと実」、ほうとうの「完熟屋」、加工場、古民家再生、ロボットアームによる木材加工まで、農業・食・建築・教育・テクノロジーを横断し、捨てられたものを直して地域で動く仕組みに変える「風土をデザインする事業家」。奈良県・山梨県・茨城県の県庁、全国中山間地域協議会などで講演。';
?>

<main class="mizukami">

<section class="mz-hero">
  <div class="rc mz-hero-grid">
    <div>
      <div class="rc-eyebrow"><span class="dot"></span>ATSUSHI MIZUKAMI · 代表 水上篤</div>
      <h1 class="mz-name">水上 篤</h1>
      <p class="mz-tag">風土を、<span class="shu">デザインする</span>事業家。</p>
      <ul class="co-roles mz-roles">
        <li>株式会社hototo 代表取締役</li>
        <li>山梨県立大学 メイカーズ学科 客員教授</li>
        <li>著書『農FIRE』</li>
      </ul>
      <p class="mz-lead">葡萄農家であり、飲食店経営者であり、古民家再生の設計者であり、ロボット加工の研究者であり、大学教員でもある。ばらばらに見える仕事をつないで、「地方に、未来のものづくりを生み出す」ことをテーマにしています。</p>
      <div class="mz-sns">
        <a href="https://note.com/hototomizukami" target="_blank" rel="noopener">note ↗</a>
        <a href="https://www.instagram.com/atsushi_mizukami_hototo/" target="_blank" rel="noopener">Instagram ↗</a>
        <a href="https://amzn.asia/d/8S5gcBj" target="_blank" rel="noopener">『農FIRE』↗</a>
        <a href="#media">掲載・出演 ↓</a>
        <a href="#speaking">講演 ↓</a>
      </div>
    </div>
    <figure class="mz-photo"><img src="<?php echo esc_url( $img . '/2022/07/DSC8333-1024x683.jpg' ); ?>" alt="水上篤"></figure>
  </div>
  <div class="rc">
    <div class="rc-pay mz-nums">
      <div><small>SINCE · 帰郷・創業</small><strong>2010<span>年</span></strong></div>
      <div><small>FARM · ツチと実</small><strong>2万<span>人 / 年が訪れる</span></strong></div>
      <div><small>FOOD · 完熟屋</small><strong>3<span>店舗</span></strong></div>
    </div>
  </div>
</section>

<section class="rc-sec">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">01</div>
    <div class="rc-label"><b>01</b> &nbsp; STORY</div>
    <h2 class="rc-h2">東京、ニューヨーク、<br>そして<span class="shu">山梨へ</span>。</h2>
    <ol class="mz-time">
      <li><b>1978</b><div><h3>山梨県山梨市に生まれる</h3><p>ぶどう畑の広がる土地で育つ。</p></div></li>
      <li><b>東京</b><div><h3>C+A（Coelacanth and Associates）で建築を学ぶ</h3><p>大学卒業後、建築設計の現場へ。</p></div></li>
      <li><b>26歳</b><div><h3>ニューヨークへ</h3><p>Rafael Viñoly Architects で、世界的な建築の現場に携わる。2007年には現地で働きながら起業。</p></div></li>
      <li><b>2010</b><div><h3>山梨へ戻り、hototoを設立</h3><p>「答えは、生まれ育った風土にこそある」。ぶどう畑から始め、加工場、お店、古民家の再生へと広げていく。</p></div></li>
      <li><b>2024</b><div><h3>『農FIRE』を出版</h3><p>小さく稼いで、自由に生きる。地方で暮らしを立てる考え方をまとめた一冊（かんき出版）。</p></div></li>
      <li><b>いま</b><div><h3>教え、研究し、つくり続ける</h3><p>山梨県立大学 メイカーズ学科の客員教授として学生と向き合いながら、山梨大学大学院で小さな水インフラの「直しやすさ」を研究。ロボットアームと地域の木材で、伝統の建築をつくる構想も進めています。</p></div></li>
    </ol>
  </div>
</section>

<section class="rc-sec rc-dark">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">02</div>
    <div class="rc-label"><b>02</b> &nbsp; THINKING</div>
    <h2 class="rc-h2">水上篤の、<span class="shu">考え方</span>。</h2>
    <div class="mz-quotes">
      <figure><blockquote>「ローカルに、正解はない。<br>その土地にアジャストするしかない。」</blockquote><figcaption>土地ごとに条件はちがう。だから、よそで成功したやり方を持ち込むのではなく、その場所に合わせて自分たちの手でつくる。</figcaption></figure>
      <figure><blockquote>「ホワイトでもブルーでもない、<br>現代の百姓へ。」</blockquote><figcaption>畑に出て、木を削り、店に立ち、AIで仕組みを書く。いくつもの仕事を組み合わせて生きる働き方が、これからの地方を強くする。</figcaption></figure>
      <figure><blockquote>「10点を目指せば、十分です。」</blockquote><figcaption>完璧を待たずに、不完全なまま表現し、動き出す。人に「外注」できない人生を生きるための、いちばんの近道。</figcaption></figure>
    </div>
    <a class="mz-trend" href="<?php echo esc_url( home_url( '/trends/' ) ); ?>"><div><b>世界の最先端を、日本式に実証する</b><small>修理する権利、ローカルなものづくり、里山、小さく自由に生きる、現代の百姓。世界で起きている5つの流れを、山梨で実際に動かして確かめています。</small></div><span class="go">読む →</span></a>
    </div>
</section>

<section class="rc-sec">
  <div class="rc mz-book">
    <a class="mz-book-img" href="https://amzn.asia/d/8S5gcBj" target="_blank" rel="noopener"><img src="<?php echo esc_url( $img . '/book/nofire-cover.jpg' ); ?>" alt="水上篤『資金300万円で農FIRE』（かんき出版）の表紙" loading="lazy"></a>
    <div>
      <div class="rc-label"><b>03</b> &nbsp; BOOK</div>
      <h2 class="rc-h2">『資金300万円で<span class="shu">農FIRE</span>』</h2>
      <p class="mz-p">「農業」で、経済的にも精神的にも自由な生活を手に入れる。ニューヨークで得られなかった幸せを、日本の地方で見つけた著者が、資金300万円から始める「農FIRE」の考え方と実践をまとめた一冊です（かんき出版）。</p>
      <ul class="mz-points"><li>いきなり移住しない</li><li>住む前に住民と仲良くなる</li><li>都心部から120分以内で</li></ul>
      <p class="mz-p">1日見学に参加した方には、この本に書ききれなかったことと、すぐに現場で使えるノウハウをまとめた冊子『とらのまき』をお渡ししています。</p>
      <div class="pol-links"><a class="mz-btn" href="https://amzn.asia/d/8S5gcBj" target="_blank" rel="noopener">Amazonで見る ↗</a><a class="mz-btn mz-btn--line" href="<?php echo esc_url( home_url( '/nofire/' ) ); ?>">農FIREを現場で学ぶ →</a></div>
    </div>
  </div>
</section>

<section class="rc-sec mz-media" id="media">
  <div class="rc">
    <div class="rc-label"><b>—</b> &nbsp; MEDIA</div>
    <h2 class="rc-h2">これまでの<span class="shu">掲載・出演</span>。</h2>
    <p class="co-note">農業実践スクールやホトトの取り組みが、雑誌・テレビ・ラジオで紹介されてきました。</p>
    <figure class="mz-media-img"><img src="<?php echo esc_url( $img . '/book/media-covers.jpg' ); ?>" alt="これまでに掲載された雑誌の表紙（いなかスイッチ、自休自足、週農本!、AERA with Kids、週刊ダイヤモンド、Daytona ほか）" loading="lazy"></figure>
    <ul class="mz-chips mz-chips--light">
      <li>いなかスイッチ</li><li>自休自足</li><li>週農本!</li><li>月刊ふるさとネットワーク</li><li>畑のじかん</li><li>農業 いまこそ</li><li>AERA with Kids</li><li>週刊ダイヤモンド</li><li>Daytona</li><li>東京1週間</li><li>Baby Life</li><li>育てて食べる野菜</li><li>NHK「ゆうどき」</li><li>ほか、テレビ・ラジオ</li>
    </ul>
    <a class="mz-btn" href="<?php echo esc_url( home_url( '/press/' ) ); ?>" style="margin-top:24px">取材・メディアの方へ →</a>
  </div>
</section>

<section class="rc-sec rc-dark">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">04</div>
    <div class="rc-label" id="speaking"><b>04</b> &nbsp; SPEAKING</div>
    <h2 class="rc-h2">講演・<span class="shu">お話</span>。</h2>
    <div class="mz-speak">
      <div>
        <h3>話せるテーマ</h3>
        <ul class="mz-chips"><li>中山間地域のこれから</li><li>農業と6次産業</li><li>教育・人づくり</li><li>子育てと地方の暮らし</li><li>空き家・古民家の再生</li><li>小さく稼ぐ仕組み（農FIRE）</li><li>AIと地方の仕事</li></ul>
      </div>
      <div>
        <h3>これまでの主な講演先</h3>
        <ul class="mz-list"><li>奈良県庁</li><li>山梨県庁</li><li>茨城県庁</li><li>全国中山間地域協議会</li><li>ほか、自治体・大学・高校・企業など</li></ul>
        <a class="mz-btn" href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>">講演を依頼する →</a>
      </div>
    </div>
  </div>
</section>

<?php if ( ! empty( $notes ) ) : ?>
<section class="rc-sec">
  <div class="rc">
    <div class="rc-big" aria-hidden="true">05</div>
    <div class="rc-label"><b>05</b> &nbsp; WRITING</div>
    <h2 class="rc-h2">最近、<span class="shu">書いたこと</span>。</h2>
    <div class="mz-notes">
      <?php foreach ( $notes as $n ) : ?>
      <a href="<?php echo esc_url( $n['link'] ); ?>" target="_blank" rel="noopener">
        <?php if ( ! empty( $n['thumbnail'] ) ) : ?><img src="<?php echo esc_url( $n['thumbnail'] ); ?>" alt="" loading="lazy"><?php endif; ?>
        <span class="d"><?php echo esc_html( $n['date'] ); ?> ／ note</span>
        <b><?php echo esc_html( $n['title'] ); ?></b>
      </a>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:24px"><a href="https://note.com/hototomizukami" target="_blank" rel="noopener" class="co-map">note の記事をすべて見る ↗</a></p>
  </div>
</section>
<?php endif; ?>

<section class="rc-sec mz-press">
  <div class="rc">
    <div class="rc-label"><b>06</b> &nbsp; FOR MEDIA</div>
    <h2 class="rc-h2">メディア・主催者の方へ</h2>
    <p class="co-note">取材記事や講演のチラシには、このプロフィールをそのままお使いください。写真が必要な場合は、お問い合わせからご連絡ください。</p>
    <div class="mz-kit">
      <div><div class="mz-kit-h"><span>短いプロフィール（約100字）</span><button type="button" data-copy="mz-short">コピー</button></div><p id="mz-short"><?php echo esc_html( $short ); ?></p></div>
      <div><div class="mz-kit-h"><span>長いプロフィール（約250字）</span><button type="button" data-copy="mz-long">コピー</button></div><p id="mz-long"><?php echo esc_html( $long ); ?></p></div>
    </div>
  </div>
</section>

<section class="rc-cta">
  <div class="rc">
    <div class="rc-label" style="color: rgba(244,238,224,.6)"><b>07</b> &nbsp; MEET</div>
    <h2 class="rc-h2">現場で、<span class="shu">会いましょう</span>。</h2>
    <p>見学に来る、講演を頼む、一緒に働く。会い方はいくつもあります。</p>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>">見学・再生ラボ →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>">講演を依頼する →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/career/' ) ); ?>">ホトトで働く →</a>
    </div>
  </div>
</section>

</main>
<script>
document.querySelectorAll('[data-copy]').forEach(function (b) {
  b.addEventListener('click', function () {
    var t = document.getElementById(b.getAttribute('data-copy')).innerText;
    (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function () { b.textContent = 'コピーしました'; setTimeout(function () { b.textContent = 'コピー'; }, 1800); }, function () {});
  });
});
</script>

<?php get_footer(); ?>
