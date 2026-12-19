<?php
/**
 * Template Name: 再生ラボ 1日ツアー (Tour)
 */
get_header();
$img  = home_url( '/wp-content/uploads' );
$mail = 'mailto:info@hototo.jp?subject=%E3%80%90%E7%94%B3%E8%BE%BC%E3%80%91%E5%86%8D%E7%94%9F%E3%83%A9%E3%83%9C%201%E6%97%A5%E3%83%84%E3%82%A2%E3%83%BC&body=%E3%81%8A%E5%90%8D%E5%89%8D%EF%BC%9A%0A%E3%81%B5%E3%82%8A%E3%81%8C%E3%81%AA%EF%BC%9A%0A%E9%9B%BB%E8%A9%B1%E7%95%AA%E5%8F%B7%EF%BC%9A%0A%E5%B8%8C%E6%9C%9B%E3%81%99%E3%82%8B%E9%96%8B%E5%82%AC%E6%97%A5%EF%BC%9A%0A%E5%8F%82%E5%8A%A0%E4%BA%BA%E6%95%B0%EF%BC%9A%0A%0A%E3%80%90%E4%BA%8B%E5%89%8D%E3%82%A2%E3%83%B3%E3%82%B1%E3%83%BC%E3%83%88%E3%80%91%0A1.%20%E4%BB%8A%E3%80%81%E3%81%84%E3%81%A1%E3%81%B0%E3%82%93%E6%82%A9%E3%82%93%E3%81%A7%E3%81%84%E3%82%8B%E3%81%93%E3%81%A8%E3%83%BB%E3%83%A2%E3%83%A4%E3%83%A2%E3%83%A4%E3%81%97%E3%81%A6%E3%81%84%E3%82%8B%E3%81%93%E3%81%A8%EF%BC%9A%0A%0A2.%20%E8%BA%AB%E3%81%AE%E5%9B%9E%E3%82%8A%E3%81%AB%E3%81%82%E3%82%8B%E3%80%8C%E3%82%82%E3%81%A3%E3%81%9F%E3%81%84%E3%81%AA%E3%81%84%E3%80%8D%E3%82%82%E3%81%AE%EF%BC%88%E7%A9%BA%E3%81%8D%E5%AE%B6%E3%80%81%E6%A9%9F%E6%A2%B0%E3%80%81%E5%9C%9F%E5%9C%B0%E3%80%81%E6%99%82%E9%96%93%E3%81%AA%E3%81%A9%EF%BC%89%EF%BC%9A%0A%0A3.%20%E3%81%93%E3%81%AE%E3%83%84%E3%82%A2%E3%83%BC%E3%81%A7%E6%8C%81%E3%81%A1%E5%B8%B0%E3%82%8A%E3%81%9F%E3%81%84%E3%82%82%E3%81%AE%EF%BC%9A%0A%0A4.%20%E5%BD%93%E6%97%A5%E3%80%81%E6%B0%B4%E4%B8%8A%E7%AF%A4%E3%81%AB%E8%81%9E%E3%81%8D%E3%81%9F%E3%81%84%E3%81%93%E3%81%A8%EF%BC%9A%0A';
$flow = array(
	array( '10:00', '塩山駅', '集合。一人一言、今の悩みを話す' ),
	array( '10:15', '完熟屋', '人が少なくても回る店の仕組み、お金の流れと数字' ),
	array( '11:15', '完熟屋 2階', '食事と質問会（60分）。事前に集めた悩みに、全員の前で答える' ),
	array( '12:30', '車で移動', '車内で一人ずつ、雑談・相談' ),
	array( '13:40', '古民家', '安く手に入れた空き家を、どこまで自分で直し、どこを人に頼むか' ),
	array( '15:00', '工房', '捨てられた機械を直して使う、修理する人の目線' ),
	array( '16:00', '解散', '一人ずつ「最初にやる1つ」を宣言' ),
);
?>

<main class="tour">

<section class="cm-hero tu-hero">
  <div class="cm-hero-bg" aria-hidden="true"><img src="<?php echo esc_url( $img . '/2019/05/60175543_2241906415888978_3746383346758844416_o.jpg' ); ?>" alt=""></div>
  <div class="rc cm-hero-in">
    <div class="cm-eyebrow"><span></span>SAISEI LAB · 再生ラボ 1日ツアー ／ 定員6名</div>
    <h1 class="cm-h1">捨てられたものから、<br><em>仕組みをつくる1日。</em></h1>
    <p class="cm-lead">使われなくなった機械、空き家になった古民家、売れずに捨てられる果物。みんなが諦めたものを拾って、直して、つなげて、商売と暮らしを回している現場を、水上篤が自分の車で案内します。</p>
    <p class="cm-lead">見るだけで終わらせず、食事をしながら、移動しながら、あなたの悩みにも答えます。会社を辞めなくても、全部を捨てなくても、ルールを少し変えればゲームは変えられる。その実例を、1日で見に来てください。</p>
    <div class="tu-facts">
      <div><small>参加費</small><b>28,000<span>円／人</span></b></div>
      <div><small>定員</small><b>6<span>名</span></b></div>
      <div><small>時間</small><b>10:00<span>〜16:00</span></b></div>
      <div><small>集合</small><b class="tu-sm">塩山駅<span>（JR中央線）</span></b></div>
    </div>
    <a class="cm-btn tu-btn" href="<?php echo esc_url( $mail ); ?>">申し込む <span>→</span></a>
  </div>
</section>

<section class="cm-msg tu-for">
  <div class="rc">
    <div class="cm-label">FOR YOU · こんな人に来てほしい</div>
    <h2 class="cm-h2">こんな人に、<span class="shu">来てほしい</span>。</h2>
    <ul class="tu-checks">
      <li>今の働き方・暮らし方にモヤモヤしているが、全部を捨てて降りる勇気はない人</li>
      <li>空き家、古い機械、使われていない土地など、「もったいない」が気になって仕方ない人</li>
      <li>地方で小さな商売や拠点づくりを考えている人</li>
      <li>話を聞くだけでなく、30日以内に自分で1つ動いてみたい人</li>
    </ul>
    <p class="tu-not">反対に、答えだけを教えてほしい人、参加後も個別に面倒を見てほしい人には向いていません。</p>
  </div>
</section>

<section class="cm-role cm-role--alt tu-flow">
  <div class="rc">
    <div class="cm-label" style="color:var(--shu-soft)">SCHEDULE · 1日の流れ</div>
    <h2 class="cm-h2">塩山駅から、<span style="color:var(--shu-soft)">現場をめぐる</span>。</h2>
    <p class="tu-note">塩山駅に集合し、水上篤の車で現場を回って、16:00に解散します。時間は目安です。</p>
    <ol class="tu-time">
      <?php foreach ( $flow as $f ) : ?>
      <li><time><?php echo esc_html( $f[0] ); ?></time><div><h3><?php echo esc_html( $f[1] ); ?></h3><p><?php echo esc_html( $f[2] ); ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="cm-roles tu-learn">
  <div class="rc">
    <div class="cm-label">TAKE AWAY · 学べること・持ち帰れるもの</div>
    <h2 class="cm-h2">見て、考えて、<span class="shu">持ち帰る</span>。</h2>
    <div class="cm-cards">
      <div class="cm-card"><div class="cm-card-no">01</div><div class="cm-card-en">EYE</div><h3>見る目</h3><p class="cm-card-one">ゴミや安いものを見て「使える」と判断する目線。</p></div>
      <div class="cm-card"><div class="cm-card-no">02</div><div class="cm-card-en">STRUCTURE</div><h3>組み立て方</h3><p class="cm-card-one">拾ったもの・人・お金を、回る仕組みにつなげる順番。</p></div>
      <div class="cm-card"><div class="cm-card-no">03</div><div class="cm-card-en">NUMBERS</div><h3>数字の感覚</h3><p class="cm-card-one">いくらで買い、いくら浮いて、何年で元が取れるか。</p></div>
    </div>
    <div class="tu-take">
      <div><span>持ち帰り 01</span><h3>『とらのまき』</h3><p>本『農FIRE』に書けなかった実践ノウハウをまとめたテキスト。</p></div>
      <div><span>持ち帰り 02</span><h3>自分用の「再生プラン」1枚</h3><p>事前アンケートの悩みをもとに、身の回りで拾えるものと「最初の1手」を、当日の最後に書いて持ち帰ります。</p></div>
      <div><span>持ち帰り 03</span><h3>同じ日に参加した5人の仲間</h3><p>1日を一緒に過ごした仲間が、その後も動き続ける力になります。</p></div>
    </div>
  </div>
</section>

<section class="cm-flow tu-after">
  <div class="rc">
    <div class="cm-label">AFTER THE TOUR · 参加後の仲間とのつながり</div>
    <h2 class="cm-h2">ツアーは、<span class="shu">1日で終わらない</span>。</h2>
    <p class="cm-note" style="margin:-20px 0 36px">参加者どうしが動き続けられる仕組みを用意しています。</p>
    <ol class="cm-steps">
      <li><b>01</b><h3>同期のグループ</h3><p>同じ日に参加した6人で、LINEグループをつくります。</p></li>
      <li><b>02</b><h3>30日後の報告会</h3><p>当日宣言した「最初の1手」をやったかどうか、オンラインで同期に報告します。</p></li>
      <li><b>03</b><h3>卒業生どうしの相互見学</h3><p>卒業生が自分の現場（空き家・畑・工房など）を、ほかの卒業生に見せ合います。</p></li>
      <li><b>04</b><h3>卒業生の集まり</h3><p>年1〜2回。水上篤も参加します。</p></li>
      <li><b>05</b><h3>年間会員へ</h3><p>もっと深く関わりたい人は、工房を使ったものづくりと月1回の講義へ（25万円）。<a href="<?php echo esc_url( home_url( '/lab/#courses' ) ); ?>">くわしく</a></p></li>
    </ol>
  </div>
</section>

<section class="cm-req" id="info">
  <div class="rc">
    <div class="cm-label">OUTLINE · 開催概要</div>
    <h2 class="cm-h2">開催概要</h2>
    <dl class="cm-dl">
      <div><dt>料金</dt><dd>28,000円（税込）／ 1人。見学・質問会・昼食・『とらのまき』を含みます</dd></div>
      <div><dt>定員</dt><dd>6名</dd></div>
      <div><dt>集合</dt><dd>10:00 塩山駅（JR中央線）</dd></div>
      <div><dt>解散</dt><dd>16:00ごろ</dd></div>
      <div><dt>移動</dt><dd>水上篤の車で、現場を回ります</dd></div>
      <div><dt>案内</dt><dd>水上篤（株式会社hototo 代表／山梨県立大学 メイカーズ学科 客員教授／『農FIRE』著者）</dd></div>
      <div><dt>開催日</dt><dd>決まりしだい、このページでお知らせします</dd></div>
    </dl>
  </div>
</section>

<section class="cm-msg tu-apply" id="apply">
  <div class="rc tu-apply-grid">
    <div>
      <div class="cm-label">HOW TO APPLY · 申込方法</div>
      <h2 class="cm-h2" style="margin-bottom:28px">申込方法</h2>
      <ol class="tu-ol">
        <li>申込メールに記入し、事前アンケートに答えて送る</li>
        <li>参加費を事前に支払う（お支払い方法は、折り返しご案内します）</li>
        <li>確定のお知らせが届いたら、申込完了</li>
      </ol>
      <h3 class="tu-h3">事前アンケート</h3>
      <ul class="tu-ul">
        <li>今、いちばん悩んでいること・モヤモヤしていること</li>
        <li>身の回りにある「もったいない」もの（空き家、機械、土地、時間など）</li>
        <li>このツアーで持ち帰りたいもの</li>
        <li>当日、水上篤に聞きたいこと</li>
      </ul>
    </div>
    <div>
      <h3 class="tu-h3" style="margin-top:0">注意事項</h3>
      <ul class="tu-ul">
        <li>現場の見学のため、歩きやすい服と靴で来てください。</li>
        <li>個別の相談は当日の時間内のみです。参加後の個別相談や継続的なサポートは行いません。</li>
        <li>雨天でも開催します。</li>
      </ul>
    </div>
  </div>
</section>

<section class="cm-cta">
  <div class="rc">
    <p class="cm-cta-kicker">JOIN THE TOUR</p>
    <h2>ルールを少し変えれば、<br><em>ゲームは変えられる</em>。</h2>
    <a class="cm-btn" href="<?php echo esc_url( $mail ); ?>">申し込む <span>→</span></a>
    <p class="cm-cta-sub">申込メールに、記入欄と事前アンケートが入っています。</p>
    <p class="cm-cta-sub2">半日見学・年間メンバー・会社や団体での利用は<br><a href="<?php echo esc_url( home_url( '/lab/' ) ); ?>">見学・再生ラボ →</a></p>
  </div>
</section>

</main>

<?php get_footer(); ?>
