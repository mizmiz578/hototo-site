<?php
/**
 * Template Name: 世界の流れの中のホトト (Trends)
 */
get_header();
$img = home_url( '/wp-content/uploads' );
$trends = array(
	array( 'REPAIR', '修理する権利・循環型経済', 'Right to Repair ／ サーキュラーエコノミー',
		'「買い替える」から「直して長く使う」へ。EUは2024年に修理する権利の指令を採択し、修理しやすいものづくりを求め始めました。',
		'捨てられた機械を直す。古い家を再生する。余った作物を加工して商品にする。ホトトの事業は、まず「まだ使えるのに捨てられたもの」から始まります。代表の水上は、山梨大学大学院で小さな水インフラの「直しやすさ」も研究しています。' ),
	array( 'LOCAL MAKING', '分散型・ローカルなものづくり', 'Fab City ／ メイカームーブメント',
		'大きな工場や都市に集めるのではなく、地域で必要なものを地域でつくる。バルセロナから始まった「Fab City」など、ものづくりの力を地域に取り戻す動きが世界に広がっています。',
		'ロボットアームと山梨の木材で、伝統の工法による建築や家具をつくる構想。加工場や店の設備も、自分たちで直し、つくります。水上は山梨県立大学 メイカーズ学科の客員教授として、この考え方を学生にも伝えています。' ),
	array( 'SATOYAMA', '再生型農業と里山', 'Regenerative ／ SATOYAMA',
		'自然から奪うだけでなく、土地と地域を回復させながら営む農業へ。日本の「里山」は、2010年のCOP10（名古屋）から「SATOYAMAイニシアティブ」として国際的に知られる言葉になりました。',
		'屋根のソーラーに加え、ぶどうの剪定枝や余った天ぷら油を燃やすストーブの自作にも取り組んでいます。人が使い続けることで保たれる中山間地域の風景を、農業と暮らしの両方から守ります。' ),
	array( 'SMALL & FREE', '小さく稼いで自由に生きる', 'FIRE ／ ポストグロース',
		'早期リタイアを目指すFIREは、いま「Barista FIRE」「Slow FIRE」のように、小さな収入を組み合わせて自由に生きる形へ広がっています。成長だけを追わない「ポスト成長」の考え方も注目されています。',
		'著書『資金300万円で農FIRE』は、これを日本の農業と地方で実践する方法をまとめた一冊です。大きな資本がなくても、土地と技術と仕組みがあれば、暮らしは立てられます。' ),
	array( 'POLYWORK', '一人が何役もこなす働き方', 'ポリワーク ／ ポートフォリオキャリア',
		'一つの会社、一つの職種に縛られず、いくつもの仕事を組み合わせる働き方が、世界の若い世代に広がっています。',
		'畑に出て、木を削り、店に立ち、AIで仕組みを書く。ホトトではこれを「現代の百姓」と呼んでいます。手を動かす人と仕組みを書く人が同じ、という点で、もう一歩先を目指しています。' ),
);
?>

<main class="trends">

<section class="co-hero tr-hero">
  <div class="rc">
    <div class="rc-eyebrow"><span class="dot"></span>GLOBAL CONTEXT · 世界の流れの中のホトト</div>
    <h1 class="co-h1">世界の最先端を、<br><span class="shu">日本式に</span>、<br>山梨で実証する。</h1>
    <p class="co-lead">直して長く使う。地域でつくる。小さく稼いで、自由に生きる。いま世界の最先端で起きている5つの流れを、ホトトは山梨の中山間地域で、日本のやり方で、実際に動かして確かめています。机の上の構想ではなく、畑と加工場とお店と建築の現場で、毎日続けている実証実験です。</p>
    <div class="tr-motto">「直す・地域でつくる・小さく自由に生きる」</div>
    <ul class="tr-kw">
      <li>修理する権利</li><li>Right to Repair</li><li>循環型経済</li><li>サーキュラーエコノミー</li>
      <li>分散型ものづくり</li><li>ローカルなものづくり</li><li>Fab City</li><li>メイカームーブメント</li>
      <li>再生型農業</li><li>Regenerative</li><li>里山</li><li>SATOYAMA</li>
      <li>小さく稼いで自由に生きる</li><li>FIRE</li><li>ポストグロース</li>
      <li>一人が何役もこなす働き方</li><li>ポリワーク</li><li>ポートフォリオキャリア</li>
    </ul>
    <div class="tr-index">
      <?php foreach ( $trends as $i => $t ) : ?><a href="#t<?php echo $i + 1; ?>"><b><?php echo sprintf( '%02d', $i + 1 ); ?></b><?php echo esc_html( $t[1] ); ?></a><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="rc-sec tr-list">
  <div class="rc">
    <?php foreach ( $trends as $i => $t ) : ?>
    <article class="tr-item" id="t<?php echo $i + 1; ?>">
      <div class="tr-head">
        <div class="tr-no"><?php echo sprintf( '%02d', $i + 1 ); ?></div>
        <div class="tr-key"><?php echo esc_html( $t[0] ); ?></div>
        <h2><?php echo esc_html( $t[1] ); ?></h2>
        <div class="tr-en"><?php echo esc_html( $t[2] ); ?></div>
      </div>
      <div class="tr-body">
        <div class="tr-world"><span>世界では</span><p><?php echo esc_html( $t[3] ); ?></p></div>
        <div class="tr-us"><span>ホトトの実証</span><p><?php echo esc_html( $t[4] ); ?></p></div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="rc-sec tr-why">
  <div class="rc">
    <div class="rc-label"><b>—</b> &nbsp; THE JAPANESE WAY</div>
    <h2 class="rc-h2">なぜ、<span class="shu">日本式</span>で、<br>なぜ、<span class="shu">山梨</span>なのか。</h2>
    <div class="tr-why-grid">
      <div><b>01</b><h3>答えは、日本の昔の暮らしにあった</h3><p>直して使う「もったいない」。人が使い続けて守る「里山」。何役もこなす「百姓」。一つを極める「職人」。世界がいま探している答えは、日本の暮らしの中にもともとありました。ホトトはそれを、いまの道具とAIで組み直しています。</p></div>
      <div><b>02</b><h3>日本の中山間地域は、世界の課題の先頭</h3><p>人が減り、担い手がいなくなり、空き家と使われない機械が増える。日本の山あいの村は、これから世界中の地方が向き合う課題を、いちばん先に経験しています。だからここでうまくいく仕組みは、世界でも通用します。</p></div>
      <div><b>03</b><h3>構想ではなく、売上の立つ実証</h3><p>ぶどう園には年間2万人が訪れ、ほうとうの店は3店舗。直した建物で営業し、余った作物を商品にしています。理論ではなく、実際にお金が回り、人が働き、続いているかどうかで確かめる。それがホトトの実証実験です。</p></div>
    </div>
  </div>
</section>

<section class="rc-sec rc-dark">
  <div class="rc tr-sum">
    <div class="rc-label"><b>—</b> &nbsp; IN ONE WORD</div>
    <h2 class="rc-h2">ひとことで言えば、<br>世界の最先端を、<span class="shu">日本式に実証している</span>。</h2>
    <p>つくって、使って、捨てる時代のあとに来るもの。それを建築・農業・食・教育・テクノロジーをまたいで、ひとつの地域の中で、実際に動く形にしている。ここまでを一つの現場でつないでいる例は、世界でも多くありません。ニューヨークで建築に携わり、山梨で農業を始めた水上篤だからこそ、つなげられた組み合わせです。</p>
  </div>
</section>

<section class="rc-cta">
  <div class="rc">
    <h2 class="rc-h2">この流れを、<span class="shu">現場で見る</span>。</h2>
    <div class="pol-links">
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>">見学・再生ラボ →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>">講演を依頼する →</a>
      <a class="mail" href="<?php echo esc_url( home_url( '/mizukami/' ) ); ?>">代表 水上篤 →</a>
    </div>
  </div>
</section>

</main>

<?php get_footer(); ?>
