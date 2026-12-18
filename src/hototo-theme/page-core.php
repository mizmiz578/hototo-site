<?php
/**
 * Template Name: 中核メンバー募集 (Core members)
 */
get_header();
$img  = home_url( '/wp-content/uploads' );
$form = 'mailto:info@hototo.jp?subject=%E3%80%90%E5%BF%9C%E5%8B%9F%E3%80%91%E4%B8%AD%E6%A0%B8%E3%83%A1%E3%83%B3%E3%83%90%E3%83%BC%E5%8B%9F%E9%9B%86&body=%E3%81%8A%E5%90%8D%E5%89%8D%EF%BC%9A%0A%E3%81%B5%E3%82%8A%E3%81%8C%E3%81%AA%EF%BC%9A%0A%E9%9B%BB%E8%A9%B1%E7%95%AA%E5%8F%B7%EF%BC%9A%0A%E5%B9%B4%E9%BD%A2%EF%BC%9A%0A%E5%B8%8C%E6%9C%9B%E3%81%99%E3%82%8B%E8%81%B7%E7%A8%AE%EF%BC%9A%EF%BC%88%E4%BA%8B%E6%A5%AD%E7%B5%B1%E6%8B%AC%E3%83%9E%E3%83%8D%E3%83%BC%E3%82%B8%E3%83%A3%E3%83%BC%EF%BC%8F%E7%8F%BE%E5%A0%B4%E7%9B%A3%E7%9D%A3%EF%BC%8F%E7%A4%BE%E9%95%B7%E8%A3%9C%E4%BD%90%EF%BC%89%0A%E3%81%93%E3%82%8C%E3%81%BE%E3%81%A7%E3%81%AE%E7%B5%8C%E9%A8%93%EF%BC%9A%0A%0A%E3%81%94%E8%B3%AA%E5%95%8F%E3%81%AA%E3%81%A9%EF%BC%9A%0A';
$roles = array(
	array(
		'id' => 'coo', 'en' => 'CHIEF OPERATING', 'name' => '事業統括マネージャー', 'sub' => 'COO候補',
		'pay' => '52', 'inc' => '全社の営業利益が前年を超えた分の5%', 'one' => '店舗・加工場・農園の運営を統括する',
		'lead' => 'hototoの日々の運営を任せる、会社の要となるポジションです。代表は構想と仕組みづくりに集中し、運営はこのポジションが責任を持ちます。',
		'work' => array( '完熟屋3店舗、加工場・倉庫、ぶどう園の運営の統括', '月次の売上・原価・人件費の管理と、改善の判断', '各部門の責任者の採用・育成・評価', 'スタッフや取引先との調整' ),
		'want' => array( '飲食・小売・製造などで、複数の拠点や部門を統括した経験がある方', '数字をもとに判断し、代表にも数字で意見を言える方', '自分で抱え込まず、人に任せて回せる方' ),
		'photo' => '/2022/06/W1024Q75_DSC_0051-2.jpg',
	),
	array(
		'id' => 'site', 'en' => 'SITE MANAGER', 'name' => '現場監督', 'sub' => '施設・設備管理責任者',
		'pay' => '45', 'inc' => '工事を予算内・期日内で完了したら1件5〜20万円', 'one' => '改修工事を段取りし、職人を動かす',
		'lead' => 'hototoは店舗や加工場、古民家を自社で改修しています。その工事を、計画どおりに形にするポジションです。',
		'work' => array( '店舗・加工場・古民家などの改修工事の段取りと工程管理', '大工・電気工事業者への指示と、現場の立ち会い', '工事予算の管理と資材の手配', '施設・設備の保守計画' ),
		'want' => array( '施工管理・現場監督の経験がある方', '図面を読み、職人にわかりやすく指示を出せる方', '道具や資材を大切に扱える方' ),
		'photo' => '/2019/05/60175543_2241906415888978_3746383346758844416_o-1024x768.jpg',
	),
	array(
		'id' => 'assist', 'en' => 'PRESIDENT\'S RIGHT HAND', 'name' => '社長補佐', 'sub' => '仕組み化推進担当',
		'pay' => '40', 'inc' => '任せた案件の期日内完了率と、現場に定着した仕組みの数に応じて', 'one' => '代表の構想を形にして、最後まで追いかける',
		'lead' => '代表の「これをつくりたい」を、現場が動ける形に変えるポジションです。同時に進む多くの案件を整理し、最後まで届けます。',
		'work' => array( '代表の指示をタスク・期日・担当に分け、進み具合を管理', 'マニュアル・チェックリスト・ルールをつくり、現場に定着させる', '社内外への連絡と、決めたことの記録', '資料づくり' ),
		'want' => array( '返事が早く、抜け漏れなく管理できる方', '決めたことを書面に残すのが得意な方', '図や写真を使って、人にわかりやすく伝えられる方' ),
		'photo' => '/2019/05/hototo001-1072.jpg',
	),
);
?>

<main class="core">

<section class="cm-hero">
  <div class="cm-hero-bg" aria-hidden="true"><img src="<?php echo esc_url( $img . '/2019/05/hototo001-932.jpg' ); ?>" alt=""></div>
  <div class="rc cm-hero-in">
    <div class="cm-eyebrow"><span></span>CORE MEMBERS · 中核メンバー 3職種 募集</div>
    <h1 class="cm-h1">捨てられたものから、<br>仕組みをつくる。<br><em>その右腕を、募集します。</em></h1>
    <p class="cm-lead">hototoは、山梨で農業・食・建築・教育を一つの会社で手がけています。ぶどう園「ツチと実」、ほうとう店「完熟屋」3店舗、加工場・倉庫「まっさと」を自社で運営しています。</p>
    <p class="cm-lead">まだ使えるのに捨てられた機械や建物を直して使い、仕組みとAIで人の手間を減らす。そうして生まれた余力を、働く人の報酬に回す。それがhototoのやり方です。</p>
    <div class="cm-chips">
      <?php foreach ( $roles as $i => $r ) : ?>
      <a href="#<?php echo esc_attr( $r['id'] ); ?>"><small>0<?php echo $i + 1; ?> · <?php echo esc_html( $r['name'] ); ?></small><b><?php echo esc_html( $r['pay'] ); ?><span>万円 / 月＋成果報酬</span></b></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cm-msg">
  <div class="rc cm-msg-grid">
    <figure class="cm-msg-photo"><img src="<?php echo esc_url( $img . '/2019/05/hototo001-752.jpg' ); ?>" alt="代表 水上篤" loading="lazy"></figure>
    <div>
      <div class="cm-label">MESSAGE · 代表メッセージ</div>
      <p class="cm-msg-big">構想を、<span class="shu">一緒に形にする人</span>を探しています。</p>
      <p>私は構想を立て、仕組みや設備をつくることに力を注いできました。一方で事業が広がるにつれ、全体を組み立てて現場に指示を出し続けること、日々の運営と人のフォローまで、代表一人では手が回らなくなっています。</p>
      <p>そこで今回、会社の中核を担う3つのポジションを公式に募集します。私の構想を一緒に形にし、hototoを次の段階へ進めてくれる方をお待ちしています。</p>
      <div class="cm-sign"><small>株式会社hototo 代表取締役</small>水上 篤</div>
    </div>
  </div>
</section>

<section class="cm-roles">
  <div class="rc">
    <div class="cm-label">POSITIONS · 募集職種</div>
    <h2 class="cm-h2">3つのポジション。</h2>
    <div class="cm-cards">
      <?php foreach ( $roles as $i => $r ) : ?>
      <a class="cm-card" href="#<?php echo esc_attr( $r['id'] ); ?>">
        <div class="cm-card-no">0<?php echo $i + 1; ?></div>
        <div class="cm-card-en"><?php echo esc_html( $r['en'] ); ?></div>
        <h3><?php echo esc_html( $r['name'] ); ?><small><?php echo esc_html( $r['sub'] ); ?></small></h3>
        <p class="cm-card-one"><?php echo esc_html( $r['one'] ); ?></p>
        <div class="cm-card-pay"><b><?php echo esc_html( $r['pay'] ); ?></b>万円<span>/ 月</span></div>
        <div class="cm-card-inc"><span>＋ インセンティブ</span><?php echo esc_html( $r['inc'] ); ?></div>
        <div class="cm-card-more">くわしく見る ↓</div>
      </a>
      <?php endforeach; ?>
    </div>
    <p class="cm-note">月額報酬は固定分です。インセンティブはその上に、数字で測れる成果に応じてお支払いします。</p>
  </div>
</section>

<?php foreach ( $roles as $i => $r ) : ?>
<section class="cm-role<?php echo $i % 2 ? ' cm-role--alt' : ''; ?>" id="<?php echo esc_attr( $r['id'] ); ?>">
  <div class="rc cm-role-grid">
    <div class="cm-role-side">
      <div class="cm-role-no">0<?php echo $i + 1; ?></div>
      <figure><img src="<?php echo esc_url( $img . $r['photo'] ); ?>" alt="" loading="lazy"></figure>
    </div>
    <div class="cm-role-main">
      <div class="cm-label"><?php echo esc_html( $r['en'] ); ?></div>
      <h2 class="cm-role-h"><?php echo esc_html( $r['name'] ); ?><small>（<?php echo esc_html( $r['sub'] ); ?>）</small></h2>
      <div class="cm-role-pay"><b><?php echo esc_html( $r['pay'] ); ?></b>万円 / 月 <span>＋ インセンティブ</span></div>
      <p class="cm-role-lead"><?php echo esc_html( $r['lead'] ); ?></p>
      <div class="cm-role-cols">
        <div><h3>仕事内容</h3><ul><?php foreach ( $r['work'] as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?></ul></div>
        <div><h3>求める人</h3><ul><?php foreach ( $r['want'] as $w ) : ?><li><?php echo esc_html( $w ); ?></li><?php endforeach; ?></ul></div>
      </div>
      <div class="cm-role-inc"><span>INCENTIVE</span><?php echo esc_html( $r['inc'] ); ?></div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="cm-req">
  <div class="rc">
    <div class="cm-label">REQUIREMENTS · 募集要項（3職種共通）</div>
    <h2 class="cm-h2">募集要項</h2>
    <dl class="cm-dl">
      <div><dt>勤務地</dt><dd>山梨市（本社・ツチと実・まっさと）、甲州市・笛吹市（完熟屋 本店・百間店）、富士河口湖町（完熟屋 河口湖店）</dd></div>
      <div><dt>雇用形態</dt><dd>正社員、または業務委託（ご本人の希望と職種に応じて、相談のうえ決定）</dd></div>
      <div><dt>報酬</dt><dd>月額固定＋成果に応じたインセンティブ（計算方法は契約書に明記します）</dd></div>
      <div><dt>必要なもの</dt><dd>普通自動車運転免許（拠点間を移動するため）</dd></div>
    </dl>
  </div>
</section>

<section class="cm-flow">
  <div class="rc">
    <div class="cm-label">PROCESS · 選考の流れ</div>
    <h2 class="cm-h2">応募から、契約まで。</h2>
    <ol class="cm-steps">
      <li><b>01</b><h3>応募</h3><p>メールで。希望職種とこれまでの経験をお書きください。</p></li>
      <li><b>02</b><h3>面接日のご案内</h3><p>折り返し、面接日をご連絡します。</p></li>
      <li><b>03</b><h3>代表との面接</h3><p>代表の水上と直接お話しします。</p></li>
      <li><b>04</b><h3>現場の見学</h3><p>店舗・加工場・農園を実際にご覧いただきます。</p></li>
      <li><b>05</b><h3>条件のすり合わせ・契約</h3><p>報酬とインセンティブの計算方法を、書面で取り決めます。</p></li>
    </ol>
  </div>
</section>

<section class="cm-cta">
  <div class="rc">
    <p class="cm-cta-kicker">JOIN THE CORE</p>
    <h2>hototoを、<br><em>次の段階へ</em>。</h2>
    <a class="cm-btn" href="<?php echo esc_url( $form ); ?>">メールで応募する <span>→</span></a>
    <p class="cm-cta-sub">ご質問も、同じメールで<wbr>受け付けています。</p>
    <p class="cm-cta-sub2">店舗・加工場・農園での求人は<br><a href="<?php echo esc_url( home_url( '/アルバイト・正社員募集/' ) ); ?>">アルバイト・正社員募集 →</a></p>
  </div>
</section>

</main>

<?php get_footer(); ?>
