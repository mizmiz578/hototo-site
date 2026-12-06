<?php get_header(); ?>

<?php
$drone_video = hototo_option( 'hototo_drone_video', 'https://hototo.jp/wp-content/uploads/2022/06/DJI_0010_4_1.mp4' );
$note_url    = hototo_option( 'hototo_note_url', 'https://note.com/hototomizukami' );
$theme_uri   = get_template_directory_uri();
?>

<!-- MEGA HERO -->
<section class="mega-hero">
  <div class="mega-hero-grid">
    <div class="mega-eyebrow">
      <span class="dot"></span>
      <span>HOTOTO INC.</span>
      <span class="div">·</span>
      <span>YAMANASHI · SINCE 2010</span>
      <span class="div">·</span>
      <span>LOCAL SOLUTIONS COMPANY</span>
    </div>

    <h1 class="mega-headline reveal">
      <?php
      $hero_title = hototo_option( 'hototo_hero_title', 'ローカルにアジャストして、実装する。' );
      // 「アジャストして、」を朱色に
      $hero_html = preg_replace( '/(アジャストして、)/u', '<span class="shu">$1</span>', esc_html( $hero_title ) );
      echo $hero_html;
      ?>
      <em><?php echo esc_html( hototo_option( 'hototo_hero_subtitle', 'We adjust to local conditions, then build solutions on the ground. Education, energy, machines, food, people — all locally made, in Yamanashi.' ) ); ?></em>
    </h1>

    <div class="mega-bottom reveal">
      <div class="mega-bottom-text">
        <?php echo wp_kses_post( hototo_option( 'hototo_hero_byline', 'ホトトは、山梨という土地に必要なものを <strong>その土地でつくる</strong> ローカル・ソリューション・カンパニーです。教育も、エネルギーも、機械も、食も、そして<strong>人材も</strong>。地域の文脈にアジャストして、現場で実装する。それが私たちの仕事です。' ) ); ?>
      </div>
      <div class="mega-meta">
        <div class="lbl">— ROOTED IN</div>
        <div class="val">山梨県 <span class="shu">/ Yamanashi</span></div>
      </div>
      <div class="mega-meta">
        <div class="lbl">— APPROACH</div>
        <div class="val">Adjust <span class="shu">× Implement</span></div>
      </div>
    </div>
  </div>
</section>

<!-- WIDE HERO VIDEO (YouTube autoplay, muted, loop) -->
<div class="wide-image wide-video">
  <div class="video-bg">
    <iframe
      src="https://www.youtube.com/embed/EZ8KxHAzR7k?autoplay=1&mute=1&loop=1&playlist=EZ8KxHAzR7k&controls=0&showinfo=0&modestbranding=1&rel=0&playsinline=1&iv_load_policy=3&disablekb=1"
      title="hototo - field video"
      frameborder="0"
      allow="autoplay; encrypted-media; picture-in-picture"
      allowfullscreen
      loading="lazy">
    </iframe>
  </div>
  <div class="caption">
    <div class="ttl">山梨の畑、収穫直前の朝</div>
    <div class="sub">— FIELD NOTE <span class="shu">/ AUGUST</span></div>
  </div>
</div>

<!-- MARQUEE -->
<div class="marquee">
  <div class="marquee-track">
    <span>教育をつくる</span><span>エネルギーをつくる</span><span>機械をつくる</span><span>食をつくる</span><span>人材をつくる</span><span>場をつくる</span><span>仕組みをつくる</span><span>暮らしをつくる</span><span>未来をつくる</span><span>ローカルでつくる</span><span>教育をつくる</span><span>エネルギーをつくる</span><span>機械をつくる</span><span>食をつくる</span><span>人材をつくる</span><span>場をつくる</span><span>仕組みをつくる</span><span>暮らしをつくる</span><span>未来をつくる</span><span>ローカルでつくる</span>
  </div>
</div>

<!-- MANIFESTO QUOTE -->
<section class="manifesto-quote" id="manifesto">
  <div class="container">
    <span class="mq-mark">"</span>
    <p class="mq-text reveal">
      <span class="mq-l">ローカルに、<strong>正解はない。</strong></span>
      <span class="mq-l">その土地に、<span class="shu">アジャストする</span>しかない。</span>
      <span class="mq-l mq-gap">だから私たちは、</span>
      <span class="mq-l">教育も、エネルギーも、機械も、</span>
      <span class="mq-l"><span class="shu">ローカルで、自分たちの手でつくる。</span></span>
    </p>
    <div class="mq-meta">
      <div class="author">
        水上 篤
        <small>Atsushi Mizukami / Founder, hototo Inc.</small>
      </div>
      <div class="ref">— HOTOTO MANIFESTO / 2026</div>
    </div>
  </div>
</section>

<!-- DOMAINS (実装領域) -->
<section class="domains" id="domains">
  <div class="domains-head">
    <div class="reveal">
      <div class="label"><span class="num">01</span> &nbsp; DOMAINS</div>
      <h2 class="h-display">
        ローカルでつくる、<br>
        <span class="shu">これからの</span>領域。
        <em>Domains we are building locally — now and next.</em>
      </h2>
    </div>
    <div class="reveal">
      <p>これからのホトトは、農業を起点に <strong>地域に必要なすべて</strong> を「ローカルでつくる」会社へ。教育・エネルギー・機械・食・人材 — 都市から輸入するのではなく、ここで生み出します。</p>
    </div>
  </div>

  <div class="domains-grid">
    <div class="domain reveal">
      <div class="head"><div class="num">/ 01</div><div class="status active">ACTIVE</div></div>
      <h3>食と農</h3>
      <div class="en">Food &amp; Agriculture</div>
      <p>葡萄を育て、店をひらく。生産から消費までの距離をゼロにする、地域内循環の食。</p>
      <div class="keys"><span>葡萄</span><span>飲食店</span><span>直営</span></div>
    </div>
    <div class="domain reveal">
      <div class="head"><div class="num">/ 02</div><div class="status active">ACTIVE</div></div>
      <h3>ものづくり・建築</h3>
      <div class="en">Craft &amp; Architecture</div>
      <p>図面を引き、自分たちの手で建てる。地域に必要な空間・什器・設備を、その場でつくる。</p>
      <div class="keys"><span>セルフビルド</span><span>BASHIKA村</span><span>木工</span></div>
    </div>
    <div class="domain reveal">
      <div class="head"><div class="num">/ 03</div><div class="status active">ACTIVE</div></div>
      <h3>教育・人材</h3>
      <div class="en">Education &amp; People</div>
      <p>人材を「都市から呼ぶ」のではなく「ローカルで育てる」。大学・スクール・実践の場で、人を地域でつくる。</p>
      <div class="keys"><span>大学</span><span>スクール</span><span>実践</span></div>
    </div>
    <div class="domain reveal">
      <div class="head"><div class="num">/ 04</div><div class="status active">ACTIVE</div></div>
      <h3>テクノロジー</h3>
      <div class="en">Technology in Soil</div>
      <p>IoT・データ・AIを、地域の文脈で実装。最先端を、土と人のスケールにアジャストする。</p>
      <div class="keys"><span>IoT</span><span>データ</span><span>地域実装</span></div>
    </div>
    <div class="domain reveal">
      <div class="head"><div class="num">/ 05</div><div class="status coming">NEXT</div></div>
      <h3>エネルギー</h3>
      <div class="en">Local Energy</div>
      <p>地域でエネルギーをつくり、地域で使う。これからのホトトが手をつけていく、新しい実装領域。</p>
      <div class="keys"><span>分散型</span><span>自家発電</span><span>循環</span></div>
    </div>
    <div class="domain reveal">
      <div class="head"><div class="num">/ 06</div><div class="status coming">NEXT</div></div>
      <h3>機械・自動化</h3>
      <div class="en">Machines &amp; Tools</div>
      <p>地域の現場に合った機械・道具を、自分たちで設計し、組み上げる。「都市仕様」ではない、ローカル仕様の道具を。</p>
      <div class="keys"><span>農機具</span><span>自作</span><span>カスタム</span></div>
    </div>
  </div>
</section>

<!-- WHAT WE'VE MADE (numbers) -->
<section class="make" id="make">
  <div class="make-head">
    <div class="reveal">
      <div class="label"><span class="num">02</span> &nbsp; WHAT WE'VE MADE</div>
      <h2 class="h-display">
        これまで<span class="shu">つくってきた</span>もの。
        <em>What we've actually made, with our hands.</em>
      </h2>
    </div>
    <div class="reveal">
      <p>15年の実装で、こんなものが地域に積み上がってきました。これからも増えていきます。</p>
    </div>
  </div>

  <div class="make-grid reveal">
    <div class="make-cell">
      <div class="ic"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 14C6 9 10 5 16 5C22 5 26 9 26 14V26H6V14Z"/><circle cx="12" cy="16" r="1.5" fill="currentColor"/><circle cx="20" cy="16" r="1.5" fill="currentColor"/><circle cx="16" cy="20" r="1.5" fill="currentColor"/></svg></div>
      <div class="num"><?php echo esc_html( hototo_option( 'hototo_make_grapes_num', '2' ) ); ?><small><?php echo esc_html( hototo_option( 'hototo_make_grapes_unit', '万人 / 年' ) ); ?></small></div>
      <div class="ttl">ぶどう園に来る人</div>
      <div class="desc">年間およそ2万人が、私たちの畑を訪れる。地域に「人が集まる場」をつくっている。</div>
    </div>
    <div class="make-cell">
      <div class="ic"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 26V14L16 6L28 14V26H4Z"/><path d="M12 26V18H20V26"/></svg></div>
      <div class="num"><?php echo esc_html( hototo_option( 'hototo_make_builds_num', '12' ) ); ?><small><?php echo esc_html( hototo_option( 'hototo_make_builds_unit', '棟' ) ); ?></small></div>
      <div class="ttl">セルフビルド建物</div>
      <div class="desc">BASHIKA村など、現場で自分たちの手で建てた建物・設備の累積。</div>
    </div>
    <div class="make-cell">
      <div class="ic"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="6" width="24" height="20" rx="1"/><path d="M4 12H28M10 18H22M10 22H18"/></svg></div>
      <div class="num"><?php echo esc_html( hototo_option( 'hototo_make_shops_num', '4' ) ); ?><small><?php echo esc_html( hototo_option( 'hototo_make_shops_unit', '店舗' ) ); ?></small></div>
      <div class="ttl">直営の食の現場</div>
      <div class="desc">甲州完熟屋・甲州百間・かき氷など、生産者が直接たち、直接届ける店。</div>
    </div>
    <div class="make-cell">
      <div class="ic"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 6L4 12L16 18L28 12L16 6Z"/><path d="M8 14V20L16 24L24 20V14"/></svg></div>
      <div class="num"><?php echo esc_html( hototo_option( 'hototo_make_taught_num', '1,000' ) ); ?><small><?php echo esc_html( hototo_option( 'hototo_make_taught_unit', '+ 人' ) ); ?></small></div>
      <div class="ttl">育てた人材</div>
      <div class="desc">大学・スクール・現場で、土に触れる経験を渡したローカル人材。</div>
    </div>
  </div>
</section>

<!-- 世界の流れの中のホトト への入口 -->
<section class="trend-band">
  <a class="trend-band-in reveal" href="<?php echo esc_url( home_url( '/trends/' ) ); ?>">
    <div class="label"><span class="num">—</span> &nbsp; GLOBAL CONTEXT</div>
    <h2>世界の最先端を、<span class="shu">日本式に</span>、山梨で実証する。</h2>
    <p>#修理する権利 #サーキュラーエコノミー #Fab City #里山 #SATOYAMA #FIRE #ポストグロース #ポリワーク</p>
    <span class="more">世界の流れの中のホトト →</span>
  </a>
</section>

<!-- 検索から来た人の入口 -->
<section class="entry-band">
  <div class="entry-in">
    <a class="reveal" href="<?php echo esc_url( home_url( '/iju/' ) ); ?>"><small>WORK</small><b>農業の仕事を探している</b><span>未経験から研修・正社員・独立へ →</span></a>
    <a class="reveal" href="<?php echo esc_url( home_url( '/iju/' ) ); ?>"><small>LIVE</small><b>田舎に住みたい・人生を変えたい</b><span>山梨で働く・暮らす →</span></a>
    <a class="reveal" href="<?php echo esc_url( home_url( '/nofire/' ) ); ?>"><small>LEARN</small><b>農FIREを学びたい</b><span>著者 水上篤の現場で見学・実践 →</span></a>
  </div>
</section>

<!-- LOCAL REALISM (6つの原則) -->
<section class="realism" id="realism">
  <div class="realism-head">
    <div class="reveal">
      <div class="label"><span class="num">03</span> &nbsp; LOCAL REALISM</div>
      <h2 class="h-display">
        <span class="ln">私たちのローカルは、</span>
        <span class="ln"><span class="shu">リアル</span>でできている。</span>
        <em>Six principles for adjusting and implementing — not narrating.</em>
      </h2>
    </div>
    <div class="reveal">
      <p>「地方創生」「ローカル活性」という言葉が空回りする時代に、私たちが大切にしている <strong>6つの原則</strong>。語るだけのローカルではなく、<strong>アジャストして実装する</strong>ためのローカル。</p>
    </div>
  </div>

  <div class="realism-grid">
    <div class="realism-card reveal">
      <div class="num">01.</div>
      <h3>住む。耕す。建てる。</h3>
      <div class="en">Live · Cultivate · Build</div>
      <p>東京の出張所ではなく、山梨に住み、山梨で働く。住民票も子育ても、ここにある。これが全ての出発点。</p>
      <div class="keys"><span>RESIDENT</span><span>15+ YEARS</span><span>YAMANASHI</span></div>
    </div>
    <div class="realism-card reveal">
      <div class="num">02.</div>
      <h3>図面を引いて、自分で建てる。</h3>
      <div class="en">Design × Self-build</div>
      <p>建築事務所での経験を活かし、BASHIKA村などを自分たちの手で建設。プロのデザインを、現場で実装する。</p>
      <div class="keys"><span>SELF-BUILD</span><span>12 BUILDS</span><span>NY ARCHITECTURE BG</span></div>
    </div>
    <div class="realism-card reveal">
      <div class="num">03.</div>
      <h3>つくる人と、売る人を分けない。</h3>
      <div class="en">Producer = Seller</div>
      <p>葡萄を育てた人が、そのまま店に立つ。中間業者を通さず、つくり手の言葉で食べ手に届ける4店舗。</p>
      <div class="keys"><span>FARM-TO-TABLE</span><span>4 SHOPS</span><span>DIRECT</span></div>
    </div>
    <div class="realism-card reveal">
      <div class="num">04.</div>
      <h3>人材を、ローカルでつくる。</h3>
      <div class="en">People, locally made</div>
      <p>「都市から人を呼ぶ」のではなく「地域で人を育てる」。大学で教え、スクールを開き、現場で鍛える。</p>
      <div class="keys"><span>UNIVERSITIES</span><span>SCHOOL</span><span>FIELD-TRAINING</span></div>
    </div>
    <div class="realism-card reveal">
      <div class="num">05.</div>
      <h3>ハイテクを、土に編み込む。</h3>
      <div class="en">Tech in Soil</div>
      <p>建築設計のバックグラウンドを活かし、IoTセンサー・データ分析を畑に持ち込む。ローカル × 最先端を、両立する。</p>
      <div class="keys"><span>IoT</span><span>DATA</span><span>ARCHITECT BG</span></div>
    </div>
    <div class="realism-card reveal">
      <div class="num">06.</div>
      <h3>書き続けて、考え続ける。</h3>
      <div class="en">Write · Reflect</div>
      <p>note・著書『農FIRE』など、現場の経験を言語化し、社会に問い直す。実践と思想を、同じ人間がやる。</p>
      <div class="keys"><span>NOTE.COM</span><span>BOOK</span><span>REFLECTION</span></div>
    </div>
  </div>
</section>

<!-- FIELD NOTES (latest posts with thumbnails) -->
<section class="field" id="field">
  <div class="field-head">
    <div class="reveal">
      <div class="label"><span class="num">04</span> &nbsp; FIELD NOTES</div>
      <h2 class="h-display">
        現場の<span class="shu">記録。</span>
        <em>Notes from the field — daily, dirty, real.</em>
      </h2>
    </div>
    <div class="reveal">
      <p>誰もスタジオでは仕事をしていません。畑、山、店、現場、教室。山梨のあちこちで、毎日手を動かしている、その記録。</p>
    </div>
  </div>

  <div class="field-grid reveal">
    <?php
    $field_posts = get_posts( array(
        'numberposts' => 5,
        'post_status' => 'publish',
        'meta_query'  => array(
            array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ),
        ),
    ) );

    if ( empty( $field_posts ) ) {
        $fallbacks = array(
            array( 'class' => 'fa', 'img' => 'https://hototo.jp/wp-content/uploads/2021/06/img_8620-scaled.jpg', 'ttl' => '畑の朝、葡萄棚の点検', 'when' => '06 · AM' ),
            array( 'class' => 'fb', 'img' => 'https://hototo.jp/wp-content/uploads/2022/06/284919908_5170463069699950_6641252930539302770_n.jpg', 'ttl' => 'BASHIKA村、建設中', 'when' => '06 · BUILD' ),
            array( 'class' => 'fc', 'img' => 'https://hototo.jp/wp-content/uploads/2021/05/img_8328-scaled.jpg', 'ttl' => 'ぶどう狩り、開園準備', 'when' => '05 · FIELD' ),
            array( 'class' => 'fd', 'img' => 'https://hototo.jp/wp-content/uploads/2019/05/satuma002.jpg', 'ttl' => '季節のバイト、収穫', 'when' => '10 · HARVEST' ),
            array( 'class' => 'fe', 'img' => 'https://hototo.jp/wp-content/uploads/2022/07/294131015_411025811058069_7235639710901027327_n-485x364.jpg', 'ttl' => '甲府一高、講演', 'when' => '07 · TEACH' ),
        );
        foreach ( $fallbacks as $f ) :
        ?>
        <div class="field-img <?php echo esc_attr( $f['class'] ); ?>">
          <img src="<?php echo esc_url( $f['img'] ); ?>" alt="">
          <div class="meta">
            <span class="ttl"><?php echo esc_html( $f['ttl'] ); ?></span>
            <span class="when"><?php echo esc_html( $f['when'] ); ?></span>
          </div>
        </div>
        <?php endforeach;
    } else {
        $classes = array( 'fa', 'fb', 'fc', 'fd', 'fe' );
        foreach ( $field_posts as $i => $p ) :
            $thumb = get_the_post_thumbnail_url( $p->ID, 'large' );
        ?>
        <a class="field-img <?php echo esc_attr( $classes[ $i ] ); ?>" href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>">
          <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $p->ID ) ); ?>">
          <div class="meta">
            <span class="ttl"><?php echo esc_html( wp_trim_words( get_the_title( $p->ID ), 10 ) ); ?></span>
            <span class="when"><?php echo esc_html( get_the_date( 'm', $p->ID ) ); ?> · <?php $cat = hototo_first_category(); echo $cat ? esc_html( strtoupper( $cat->slug ) ) : 'POST'; ?></span>
          </div>
        </a>
        <?php endforeach;
    }
    ?>
  </div>
</section>

<!-- PLACE -->
<section class="place" id="place">
  <div class="place-grid">
    <div class="place-text reveal">
      <div class="label"><span class="num">05</span> &nbsp; THE PLACE</div>
      <h2>
        山梨で、<span class="shu">地に足をつけて。</span>
        <em>We are rooted here. Yamanashi, Japan.</em>
      </h2>
      <p>「都会の出張所」ではありません。私たちは山梨の土地に住み、ここで畑を耕し、ここで建物を建て、ここで人と会っています。地域に対する責任が、すべての出発点です。</p>

      <div class="place-list">
        <div class="place-row"><div class="where">— 山梨市牧丘町</div><div class="what">本社／葡萄畑「ツチと実」</div><div class="when">EST. 2010</div></div>
        <div class="place-row"><div class="where">— 甲州市</div><div class="what">甲州完熟屋（塩山）／まっさと加工場（小屋敷）</div><div class="when">店舗・加工</div></div>
        <div class="place-row"><div class="where">— 河口湖</div><div class="what">ふじさん冷蔵 かき氷／河口湖店</div><div class="when">SUMMER</div></div>
        <div class="place-row"><div class="where">— 山梨県内</div><div class="what">BASHIKA村 セルフビルド・サイト</div><div class="when">2022 –</div></div>
        <div class="place-row"><div class="where">— 笛吹市</div><div class="what">甲州百間</div><div class="when">店舗</div></div>
        <div class="place-row"><div class="where">— 甲府</div><div class="what">山梨県立大学・山梨大学</div><div class="when">教育</div></div>
        <div class="place-row"><div class="where">— 山梨全域</div><div class="what">エネルギー・機械プロジェクト（次の領域）</div><div class="when">NEXT</div></div>
      </div>
    </div>

    <div class="place-map reveal">
      <svg viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
        <rect width="400" height="400" fill="#ECE3CE"/>
        <path d="M0 280 L60 220 L120 250 L180 200 L220 230 L280 180 L340 230 L400 200 L400 400 L0 400 Z" fill="#D4C8AB" opacity="0.6"/>
        <path d="M0 320 L80 270 L140 300 L200 250 L260 290 L320 260 L400 300 L400 400 L0 400 Z" fill="#C7B89B" opacity="0.5"/>
        <path d="M120 200 L160 140 L180 130 L200 130 L220 140 L260 200 Z" fill="#A89F90" opacity="0.55"/>
        <path d="M160 140 L172 150 L180 145 L188 152 L200 145 L208 152 L220 140 L200 130 L180 130 L160 140 Z" fill="#F4EEE0" opacity="0.7"/>
        <path d="M80 100 Q130 80 180 95 Q230 70 290 90 Q340 110 350 160 Q360 220 320 270 Q280 310 220 320 Q150 330 100 290 Q60 250 70 190 Q70 140 80 100 Z" fill="none" stroke="#1C1815" stroke-width="1.5" opacity="0.35" stroke-dasharray="3 4"/>
        <g><circle cx="180" cy="180" r="6" fill="#D85A1F"/><circle cx="180" cy="180" r="14" fill="none" stroke="#D85A1F" stroke-width="1" opacity="0.5"/><text x="195" y="184" font-family="DM Mono, monospace" font-size="10" fill="#1C1815" letter-spacing="1">KOSHU · 甲州</text></g>
        <g><circle cx="240" cy="225" r="5" fill="#1C1815"/><text x="252" y="229" font-family="DM Mono, monospace" font-size="10" fill="#1C1815" letter-spacing="1">KAWAGUCHIKO</text></g>
        <g><circle cx="140" cy="200" r="5" fill="#1C1815"/><text x="60" y="204" font-family="DM Mono, monospace" font-size="10" fill="#1C1815" letter-spacing="1">KOFU · 甲府</text></g>
        <g><circle cx="210" cy="155" r="5" fill="#1C1815"/><text x="222" y="159" font-family="DM Mono, monospace" font-size="10" fill="#1C1815" letter-spacing="1">BASHIKA</text></g>
        <g transform="translate(340, 60)"><circle r="22" fill="none" stroke="#1C1815" stroke-width="1" opacity="0.4"/><path d="M0 -16 L4 0 L0 4 L-4 0 Z" fill="#D85A1F"/><path d="M0 16 L4 0 L0 -4 L-4 0 Z" fill="#1C1815" opacity="0.55"/><text x="0" y="-26" text-anchor="middle" font-family="DM Mono" font-size="9" fill="#1C1815" letter-spacing="1">N</text></g>
        <text x="20" y="34" font-family="Shippori Mincho B1, serif" font-size="16" fill="#1C1815" font-weight="500">山梨県</text>
        <text x="20" y="50" font-family="DM Mono, monospace" font-size="9" fill="#6B6258" letter-spacing="2">YAMANASHI · JAPAN · 35.66°N 138.57°E</text>
        <text x="380" y="390" text-anchor="end" font-family="Fraunces, serif" font-style="italic" font-size="11" fill="#6B6258">— hototo's working area</text>
      </svg>
    </div>
  </div>
</section>

<!-- PRACTICES (Schoomy with role badge, 東仲倶楽部 removed) -->
<section class="practices" id="practices">
  <div class="practices-head">
    <div class="reveal">
      <div class="label"><span class="num">06</span> &nbsp; PRACTICES</div>
      <h2 class="h-display">実践の<span class="shu">場</span>。<em>Where we adjust and implement, daily.</em></h2>
    </div>
    <div class="reveal"><p>ホトトの自社事業と、役員として深く関わる事業。それぞれが、ローカルにアジャストして実装する現場です。</p></div>
  </div>

  <div class="practices-list">
    <a href="https://budou-nashi.com/" class="pr-row reveal" target="_blank" rel="noopener">
      <div class="pr-num">i.</div>
      <div class="pr-name">葡萄園「ツチと実」<span class="en">Tsuchi to Mi — Vineyard</span></div>
      <div class="pr-desc">山梨の土と気候を活かした葡萄栽培。年間2万人が訪れる、地域の人が集まる畑。</div>
      <div class="pr-tag">AGRI · FARM</div>
      <div class="pr-arrow">↗</div>
    </a>
    <a href="https://kanjyukuya.jp/" class="pr-row reveal" target="_blank" rel="noopener">
      <div class="pr-num">ii.</div>
      <div class="pr-name">農場直営の店<span class="en">Farm-to-table eateries</span></div>
      <div class="pr-desc">甲州完熟屋・甲州百間・かき氷など、つくった人がそのまま売る、4店舗。</div>
      <div class="pr-tag">CRAFT · FOOD</div>
      <div class="pr-arrow">↗</div>
    </a>
    <a href="https://schoomy.com/" class="pr-row reveal" target="_blank" rel="noopener">
      <div class="pr-num">iii.</div>
      <div class="pr-name">IoTボード「Schoomy」<span class="role-badge">役員として参画</span><span class="en">Tech meets soil — Director role</span></div>
      <div class="pr-desc">高校の授業などで使われる、IoTを学ぶためのボード。ホトトは役員として、教育設計と現場での実装を担当。</div>
      <div class="pr-tag">TECH · LEARN</div>
      <div class="pr-arrow">↗</div>
    </a>
    <a href="https://www.syunou.com/" class="pr-row reveal" target="_blank" rel="noopener">
      <div class="pr-num">iv.</div>
      <div class="pr-name">農業実践スクール<span class="en">Hands-on school</span></div>
      <div class="pr-desc">就農を志す人のための、土に触れる実践型スクール。労働と学びを分けない。</div>
      <div class="pr-tag">EDUCATION</div>
      <div class="pr-arrow">↗</div>
    </a>
    <a href="<?php echo esc_url( home_url( '/lab/' ) ); ?>" class="pr-row reveal">
      <div class="pr-num">v.</div>
      <div class="pr-name">セルフビルド・建築<span class="en">Self-build &amp; Architecture</span></div>
      <div class="pr-desc">BASHIKA村など、地域に必要な空間を自分たちの手でつくる。建築事務所出身ならではの設計力で。</div>
      <div class="pr-tag">CRAFT · BUILD</div>
      <div class="pr-arrow">↗</div>
    </a>
    <a href="<?php echo esc_url( home_url( '/農業コンサルタント事業/' ) ); ?>" class="pr-row reveal">
      <div class="pr-num">vi.</div>
      <div class="pr-name">農業コンサルティング<span class="en">Advisory</span></div>
      <div class="pr-desc">15年の現場の知見を、これから挑戦する事業者・自治体・企業に手渡す。</div>
      <div class="pr-tag">PHILOSOPHY</div>
      <div class="pr-arrow">↗</div>
    </a>
  </div>
</section>

<!-- WORKSHOP -->
<section class="workshop" id="workshop">
  <div class="workshop-head">
    <div class="reveal">
      <div class="label"><span class="num">07</span> &nbsp; THE WORKSHOP</div>
      <h2 class="h-display">畑のとなりに、<br><span class="shu">工房</span>を。<em>Local workshops we run, build, and grow.</em></h2>
    </div>
    <div class="reveal"><p>ものづくりは農と地続きにあります。建築・DIY・木工・写真・食 — 山梨の手仕事を続け、開いていきます。</p></div>
  </div>

  <div class="ws-hero reveal">
    <div class="pic"><img src="https://hototo.jp/wp-content/uploads/2019/05/P1200301-1024x768.jpg" alt="手づくりの木のテラスと縁台"></div>
    <div class="info">
      <div>
        <div class="tag">— BUILT BY HAND, ON SITE</div>
        <h3>BASHIKA村 4649</h3>
        <p>図面を引き、木材を切り、釘を打つ。BASHIKA村は、私たちの哲学が建物として形になった場所です。滞在・撮影・見学のための、手づくりのサイト。</p>
      </div>
      <div class="ws-specs">
        <div class="spec"><div class="lbl">— BUILD METHOD</div><div class="val">セルフビルド</div></div>
        <div class="spec"><div class="lbl">— LOCATION</div><div class="val">山梨県内</div></div>
        <div class="spec"><div class="lbl">— OPEN</div><div class="val">予約制</div></div>
        <div class="spec"><div class="lbl">— FOR</div><div class="val">滞在 · 撮影 · 見学</div></div>
      </div>
    </div>
  </div>

  <div class="ws-grid">
    <a class="ws-card reveal" href="<?php echo esc_url( home_url( '/lab/' ) ); ?>"><img src="https://hototo.jp/wp-content/uploads/2022/06/286759843_10224150157040125_8916737148559761288_n-485x323.jpg" alt="BASHIKA村に集まった人たち"><div class="body"><div class="tag">— GATHER</div><h4>BASHIKA Day</h4><div class="where">プロカメラマン撮影付きの一日</div></div></a>
    <a class="ws-card reveal" href="https://budou-nashi.com/" target="_blank" rel="noopener"><img src="https://hototo.jp/wp-content/uploads/2021/05/img_8328-scaled.jpg" alt="ツチと実のぶどう棚"><div class="body"><div class="tag">— FIELD CRAFT</div><h4>ぶどう狩り農園</h4><div class="where">畑の現場をひらく</div></div></a>
    <a class="ws-card reveal" href="<?php echo esc_url( home_url( '/アルバイト・正社員募集/' ) ); ?>"><img src="https://hototo.jp/wp-content/uploads/2019/05/satuma002.jpg" alt="畑での作業"><div class="body"><div class="tag">— SEASON</div><h4>季節のバイト</h4><div class="where">短期で土に触れる</div></div></a>
    <a class="ws-card reveal" href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>"><img src="https://hototo.jp/wp-content/uploads/2022/07/294131015_411025811058069_7235639710901027327_n-485x364.jpg" alt="講演・ワークショップの様子"><div class="body"><div class="tag">— TEACH</div><h4>講演・ワークショップ</h4><div class="where">高校・大学・地域へ</div></div></a>
  </div>
</section>

<!-- VOICE -->
<section class="voice" id="voice">
  <div class="voice-grid">
    <div class="voice-portrait reveal">
      <img src="https://hototo.jp/wp-content/uploads/2022/07/DSC8333-scaled.jpg" alt="水上篤">
      <div class="deco">"</div>
      <div class="vert">FOUNDER · MIZUKAMI</div>
    </div>
    <div class="voice-content reveal">
      <div class="label"><span class="num">08</span> &nbsp; FOUNDER'S VOICE</div>
      <p class="quote">起きることは、すべて<span class="shu">チャンス</span>だ。</p>
      <p>東京の建築事務所、ニューヨークの設計現場、そして山梨の畑 — どこにいても問いは同じでした。「人は何のために手を動かすのか」。答えは、現場でしか出ません。</p>
      <p>これからのホトトは、農を起点に、教育・エネルギー・機械まで、地域に必要なすべてを「ローカルでつくる」会社にしていきます。都市から輸入するのではなく、ここでアジャストして、ここで実装する。それが「ローカル・ソリューション・カンパニー」のかたちです。</p>
      <div class="voice-meta">
        <div class="name">水上 篤<small>Atsushi Mizukami — Founder, hototo</small></div>
        <div class="credentials">
          <strong>C+A · Rafael Viñoly Architects</strong> &nbsp;·&nbsp; NY 外資系勤務<br>
          <strong>山梨県立大学</strong> 特任教授 &nbsp;·&nbsp; <strong>山梨大学</strong><br>
          著書 <strong>『農FIRE』</strong> かんき出版
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PARTNERS (note株式会社・東仲倶楽部 削除済み) -->
<section class="partners">
  <div class="partners-head reveal">
    <div class="label"><span class="num">09</span> &nbsp; NETWORK</div>
    <h3>地域・大学・自治体と組む。<br>ローカルでつくるための、信頼の網。</h3>
    <p>ホトトはひとつの会社ではありません。山梨の地域大学、自治体、出版社、教育機関と組みながら動く、開かれた集団です。</p>
  </div>

  <div class="partners-grid">
    <div class="partner-cell reveal">
      <div class="name">山梨県立大学</div>
      <div class="role">— EDUCATION <span class="shu">/ 特任教授・メイカーズ学科 客員教授</span></div>
    </div>
    <div class="partner-cell reveal">
      <div class="name">山梨大学</div>
      <div class="role">— EDUCATION <span class="shu">/ 連携</span></div>
    </div>
    <div class="partner-cell reveal">
      <div class="name">かんき出版</div>
      <div class="role">— PUBLISHING <span class="shu">/ 『農FIRE』</span></div>
    </div>
    <div class="partner-cell reveal">
      <div class="name">山梨県内 自治体</div>
      <div class="role">— GOVERNMENT <span class="shu">/ 地域連携</span></div>
    </div>
    <div class="partner-cell reveal">
      <div class="name">甲府一高 探究科</div>
      <div class="role">— EDUCATION <span class="shu">/ 講演</span></div>
    </div>
    <div class="partner-cell reveal">
      <div class="name">IoTボード Schoomy</div>
      <div class="role">— TECH EDU <span class="shu">/ 役員参画</span></div>
    </div>
    <a class="partner-cell reveal" href="http://han-oku.com/" target="_blank" rel="noopener" style="text-decoration:none;color:inherit">
      <div class="name">HAN-OKU ↗</div>
      <div class="role">— PARTNER <span class="shu">/ 協力会社</span></div>
    </a>
    <div class="partner-cell reveal">
      <div class="name">地域企業・農家</div>
      <div class="role">— LOCAL <span class="shu">/ 共創</span></div>
    </div>
  </div>
</section>

<!-- MEDIA（掲載・出演） -->
<section class="media-band">
  <a class="media-band-in reveal" href="<?php echo esc_url( home_url( '/mizukami/#media' ) ); ?>">
    <img src="<?php echo esc_url( home_url( '/wp-content/uploads/book/media-covers.jpg' ) ); ?>" alt="これまでに掲載された雑誌の表紙" loading="lazy">
    <div>
      <div class="label"><span class="num">—</span> &nbsp; MEDIA</div>
      <h2>雑誌・テレビ・ラジオで、<br><span class="shu">紹介されてきました。</span></h2>
      <p>いなかスイッチ、AERA with Kids、週刊ダイヤモンド、Daytona、NHK ほか。</p>
      <span class="more">掲載・出演を見る →</span>
    </div>
  </a>
</section>

<?php if ( function_exists( 'hototo_ig_section' ) ) hototo_ig_section(); ?>

<!-- WORDS (note.com RSS) -->
<section class="words" id="words">
  <div class="words-head">
    <div class="reveal">
      <div class="label"><span class="num">10</span> &nbsp; WORDS</div>
      <h2 class="h-display">現場から、<span class="shu">書く。</span><em>Recent writings on note.com.</em></h2>
      <p style="margin-top: 18px; font-size: 13px; color: var(--ink-light); max-width: 460px;">代表・水上篤がnote.comに綴っている、考えと現場の記録。</p>
    </div>
    <a href="<?php echo esc_url( $note_url ); ?>" target="_blank" class="view-all reveal">VIEW ALL ON NOTE.COM →</a>
  </div>

  <div class="words-grid">
    <?php
    $note_count = (int) hototo_option( 'hototo_note_count', 6 );
    $note_items = function_exists( 'hototo_fetch_note_rss' ) ? hototo_fetch_note_rss( '', $note_count ) : false;

    if ( ! empty( $note_items ) ) :
        foreach ( $note_items as $item ) :
    ?>
    <a class="word note-word reveal" href="<?php echo esc_url( $item['link'] ); ?>" target="_blank" rel="noopener">
      <?php if ( ! empty( $item['thumbnail'] ) ) : ?>
        <div class="note-thumb">
          <img src="<?php echo esc_url( $item['thumbnail'] ); ?>" alt="" loading="lazy">
        </div>
      <?php endif; ?>
      <div class="meta">
        <span class="src">NOTE.COM</span>
        <span><?php echo esc_html( $item['date'] ); ?></span>
      </div>
      <h3><?php echo esc_html( $item['title'] ); ?></h3>
      <p><?php echo esc_html( $item['description'] ); ?></p>
      <div class="note-read">続きを読む（note.com）→</div>
    </a>
    <?php
        endforeach;
    else :
        // フォールバック
        $word_posts = get_posts( array( 'numberposts' => 6, 'post_status' => 'publish' ) );
        if ( ! empty( $word_posts ) ) :
            foreach ( $word_posts as $p ) :
                $cat = '';
                $cats = get_the_category( $p->ID );
                if ( ! empty( $cats ) ) {
                    $cat = strtoupper( $cats[0]->slug );
                    if ( strlen( $cat ) > 12 ) $cat = mb_substr( $cats[0]->name, 0, 8 );
                } else {
                    $cat = 'POST';
                }
        ?>
        <a class="word reveal" href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>">
          <div class="meta">
            <span class="src"><?php echo esc_html( $cat ); ?></span>
            <span><?php echo esc_html( get_the_date( 'Y', $p->ID ) ); ?></span>
          </div>
          <h3><?php echo esc_html( get_the_title( $p->ID ) ); ?></h3>
          <p><?php echo esc_html( wp_trim_words( get_the_excerpt( $p->ID ), 30 ) ); ?></p>
        </a>
        <?php
            endforeach;
        else :
        ?>
        <a class="word reveal" href="<?php echo esc_url( $note_url ); ?>" target="_blank"><div class="meta"><span class="src">NOTE.COM</span><span>2025</span></div><h3>「生き方」を問い直す時代へ — 田舎が都市を支える未来</h3><p>山梨の畑から考える、これからの暮らしの輪郭。</p></a>
        <a class="word reveal" href="https://amzn.asia/d/8S5gcBj" target="_blank" rel="noopener"><div class="meta"><span class="src">BOOK</span><span>2023</span></div><h3>『農FIRE』— 土と自由のあいだで生きる</h3><p>かんき出版より刊行。</p></a>
        <a class="word reveal" href="https://note.com/hototomizukami" target="_blank" rel="noopener"><div class="meta"><span class="src">COLUMN</span><span>2024</span></div><h3>地方は、まだまだこれからですよ。</h3><p>20年の現場から。</p></a>
        <?php
        endif;
    endif;
    ?>
  </div>
</section>

<!-- JOIN (人材もローカルでつくる) -->
<section class="join" id="join">
  <div class="join-grid">
    <div class="join-text reveal">
      <div class="label"><span class="num">11</span> &nbsp; JOIN</div>
      <h2>ほしい人材は、<br><span class="shu">ローカルでつくる。</span><em>We don't recruit. We grow our people, locally.</em></h2>
      <p>ホトトは「即戦力」を都市から呼ぶことはしません。<strong>未経験の人</strong>でも、土と現場で鍛えながら、ホトトの人材として育っていく道筋を用意しています。</p>
      <p>農業や建築の経験はなくて構いません。土と人の前で、自分の手と頭を動かすことを、面白いと思える人へ。<strong>あなた自身が、ローカル・ソリューションのひとつになる。</strong></p>
      <p style="font-size: 13px; color: var(--ink-light);">— 水上 篤</p>
    </div>

    <div class="join-paths reveal">
      <a href="<?php echo esc_url( home_url( '/アルバイト・正社員募集/' ) ); ?>" class="path"><div class="path-info"><div class="ttl">アルバイト・正社員</div><div class="desc">Full-time &amp; part-time positions</div></div><div class="path-arr">↗</div></a>
      <a href="<?php echo esc_url( home_url( '/研修生・インターン募集/' ) ); ?>" class="path"><div class="path-info"><div class="ttl">研修生・インターン</div><div class="desc">Trainee &amp; internship — learn by doing</div></div><div class="path-arr">↗</div></a>
      <a href="<?php echo esc_url( home_url( '/lab/' ) ); ?>" class="path"><div class="path-info"><div class="ttl">セルフビルド・ものづくり参加</div><div class="desc">Join us at the building site</div></div><div class="path-arr">↗</div></a>
      <a href="<?php echo esc_url( home_url( '/お問い合わせ・アクセス/' ) ); ?>" class="path"><div class="path-info"><div class="ttl">パートナーシップ・連携</div><div class="desc">Partner with us — projects &amp; advisory</div></div><div class="path-arr">↗</div></a>
      <a href="<?php echo esc_url( home_url( '/lab/#lecture' ) ); ?>" class="path"><div class="path-info"><div class="ttl">講演・取材のご依頼</div><div class="desc">Talks, interviews, media</div></div><div class="path-arr">↗</div></a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
