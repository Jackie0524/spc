<?php get_header(); ?>
    <!-- ヒーロー -->
    <div class="lp-hero" itemscope itemtype="https://schema.org/ImageObject">
        <picture class="lp-hero__picture">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/hero-01.png" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/hero-01.png" alt="SPC Japanese College ヒーロー画像" class="lp-hero__picture-img" itemprop="contentUrl">
        </picture>
        <picture id="lp-hero__title" class="lp-hero__title" itemscope itemtype="https://schema.org/ImageObject">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/msg.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/msg.svg" alt="SPC Japanese College Live, Love, Learn!" class="lp-hero__picture-img" itemprop="contentUrl">
        </picture>
    </div>
    <main class="lp-main">
        <!-- SPCとは -->
        <section id="lp-sec01" class="lp-sec01" itemscope itemtype="https://schema.org/Organization">
            <div class="lp-sec01__inner">
                <h2 class="lp-headline" itemprop="name">SPCとは</h2>
                <div class="lp-content01">
                    <div class="lp-content01__left">
                        <picture class="lp-content01__picture">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_01.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_01.jpg" alt="株式会社SPC International Educationイメージ" class="lp-content01__picture-img" itemprop="image">
                        </picture>
                    </div>
                    <div class="lp-content01__right">
                        <div class="lp-content01__text" itemprop="description">
                            <p>
                                株式会社SPC International Education(SPC名古屋校)は、2001年にオーストラリアのケアンズで設立されたSun Pacific College(オーストラリアのケアンズおよびブリスベンにキャンパスを構える英語学校)のグループ会社として、2018年に名古屋市に設立されました。設立当初は英会話スクールとしてスタートしましたが、2021年度に日本国法務省告示の日本語学校(SPC Japanese College)を開設し、現在は英会話スクール(SPC Nagoya StageLine)を併設した日本語学校として事業を展開しています。<br>
                                SPCグループのビジョンは、「最高の教育環境を提供することで、共存共栄の世界平和に貢献する」ことです。このビジョンを実現するために、私たちは単なる語学力の向上だけでなく、他者への興味や関心を育み、相手を思いやる心や受け入れる心を涵養することも教育の重要な要素と考え、日々学生を指導しています。
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <picture class="lp-sec01__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_02.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_02.svg" alt="" class="lp-sec01__deco-img">
            </picture>
        </section>
        <!-- SPC JAPANESE COLLEGE -->
        <section id="lp-sec02" class="lp-sec02" itemscope itemtype="https://schema.org/EducationalOrganization">
            <div class="lp-sec02__inner">
                <h2 class="lp-headline" itemprop="name">SPC JAPANESE COLLEGE</h2>
            </div>
            <div class="lp-content02" data-content="reverse">
                <div class="lp-content02__left">
                    <picture class="lp-content02__picture">
                        <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_02.png" media="(max-width: 767px)">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_02.png" alt="名古屋のイメージ" class="lp-content02__picture-img">
                    </picture>
                </div>
                <div class="lp-content02__right">
                    <div class="lp-content02__text">
                        <p>SPC Japanese Collegeは、SPC Nagoyaにある⽇本語学校です。名古屋の中⼼部に位置し、近くに有名な観光名所である⼤須観⾳やにぎやかな商店街もありま す。優秀な教師陣を擁し、⾼⽔準の教育サービスを提供し、学⽣がきめ細かなケアを受けられるように包括的なサポートを提供しています。「⽇本語⼒を伸ばした い」「もっと成⻑したい」「名古屋の⽣活を体験したい」 など、あなたと⼀緒に挑戦と成⻑に満ちた学習の旅を始めることを楽しみにしています。</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- NEWS -->
        <section id="lp-sec03" class="lp-sec03" itemscope itemtype="https://schema.org/CollectionPage">
            <div class="lp-sec03__inner">
                <h2 class="lp-headline" itemprop="name">NEWS</h2>
                <div class="lp-sec03__content">
                    <?php
                        $args = [
                            'post_type' => 'news',
                            'posts_per_page' => 4,
                            'post_status' => 'publish',
                        ];
                        $news_query = new WP_Query($args);
                    ?>
                    <?php if ($news_query->have_posts()) : ?>
                        <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>
                            <article class="lp-content03" itemscope itemtype="https://schema.org/Article">
                                <div class="lp-content03__media">
                                    <a href="<?php the_permalink(); ?>">
                                        <picture class="lp-content03__picture">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('full', [
                                                    'class' => 'lp-content03__picture-img',
                                                    'itemprop' => 'image'
                                                ]); ?>
                                            <?php else : ?>
                                                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_05.jpg" alt="" class="lp-content03__picture-img">
                                            <?php endif; ?>
                                        </picture>
                                    </a>
                                </div>
                                <div class="lp-content03__meta">
                                    <time datetime="<?php echo get_the_date('c'); ?>" class="lp-content03__time" itemprop="datePublished">
                                        <?php echo get_the_date('Y.m.d'); ?>
                                    </time>
                                    <?php
                                        $terms = get_the_terms(get_the_ID(), 'news-cat');
                                        if ($terms && !is_wp_error($terms)) :$term = $terms[0];
                                    ?>
                                        <a href="<?php echo esc_url(get_term_link($term)); ?>" class="lp-content03__cat" itemprop="articleSection">
                                            <?php echo esc_html($term->name); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <h3 class="lp-content03__title" itemprop="headline">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                            </article>
                        <?php endwhile; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                </div>
            </div>
            <picture class="lp-sec03__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_04.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_04.svg" alt="" class="lp-sec03__deco-img">
            </picture>
        </section>
        <!-- 学生ビザコース -->
        <section id="lp-sec04" class="lp-sec04" itemscope itemtype="https://schema.org/EducationalOccupationalProgram">
            <div class="lp-sec04__inner">
                <h2 class="lp-headline" itemprop="name">学生ビザコース</h2>
            </div>
            <div class="lp-content02">
                <div class="lp-content02__left">
                    <picture class="lp-content02__picture">
                        <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_07.png" media="(max-width: 767px)">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_07.png" alt="学生ビザコース授業風景イメージ" class="lp-content02__picture-img">
                    </picture>
                </div>
                <div class="lp-content02__right">
                    <div class="lp-content02__text">
                        <p>本コースは、学生ビザを取得して名古屋市に中長期滞在し、日本語を体系的に学ぶ外国人学生のためのプログラムです。レベル別のクラス編成で、進学・JLPT対策など幅広いニーズに対応。授業は週5日、経験豊富な講師が丁寧に指導します。名古屋は生活費が比較的安く、交通アクセスも良好で、学習環境として最適です。ビザ申請手続きや生活支援も充実しており、初めての留学でも安心して学べます。</p>
                        <p class="text-center"><img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_08.svg" alt="学生ビザコース授業風景イラスト"></p>
                    </div>
                </div>
            </div>
            <div class="lp-sec04__inner">
                <div class="lp-list" itemscope itemtype="https://schema.org/EducationalOccupationalProgram">
                    <meta itemprop="educationalProgramMode" content="onsite">
                    <div class="lp-list__head">
                        <span class="lp-list__head-null" aria-hidden="true"></span>
                        <h3 class="lp-list__head-title">日本語教育機関の概要</h3>
                    </div>
                    <dl class="lp-list__summary">
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">機関の基本情報</dt>
                            <dd class="lp-list__summary-desc">
                                機関名：SPC Japanese College<br>
                                設置者名：株式会社SPC INTERNATIONAL EDUCATION<br>
                                代表者：代表取締役 笠原 孝久<br>
                                所在地：愛知県名古屋市中区松原 1-16-8<br>
                                連絡先：052-265-6929<br>
                                メールアドレス：hello2nagoya@spcgroup.me
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">設置コース</dt>
                            <dd class="lp-list__summary-desc"><a href="#lp-list02" class="text-link">下記表参照</a></dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">キャンパス</dt>
                            <dd class="lp-list__summary-desc">SPC名古屋（愛知県名古屋市中区松原1-16-8）</dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">出願時期</dt>
                            <dd class="lp-list__summary-desc">
                                専門学校進学1年6か月コース：5月<br>
                                専門学校進学２年コース：11月
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">各種サポート</dt>
                            <dd class="lp-list__summary-desc">
                                空港送迎、学生寮手配<br>
                                銀行口座開設<br>
                                各種手続き（住民登録・市役所届出など）<br>
                                健康診断<br>
                                地元の人との交流イベント など
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">学費</dt>
                            <dd class="lp-list__summary-desc">
                                専門学校進学1年6か月コース：1,328,000円<br>
                                専門学校進学２年コース：1,575,000円<br>
                                ※授業料・入学金・保険料・教材費・健康診断費含む
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">長期休暇</dt>
                            <dd class="lp-list__summary-desc">
                                <?php
                                    $memo = get_option('custom_dashboard_memo', '');
                                    if ($memo) :
                                ?>
                                    <div class="site-memo">
                                        <?php echo wpautop(wp_kses_post($memo)); ?>
                                    </div>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">教職員数</dt>
                            <dd class="lp-list__summary-desc">
                                14名
                            </dd>
                        </div>
                    </dl>
                </div>
                <div id="lp-list02" class="lp-list" itemscope itemtype="https://schema.org/EducationalOccupationalProgram">
                    <meta itemprop="educationalProgramMode" content="onsite">
                    <div class="lp-list__head">
                        <h3 class="lp-list__head-title">科目名</h3>
                        <h3 class="lp-list__head-title">内容</h3>
                    </div>
                    <dl class="lp-list__summary">
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">総合日本語</dt>
                            <dd class="lp-list__summary-desc">
                                「聞く」「話す（やりとり）」「話す（発表）」「読む」「書く」の5つの言語活動の力を伸ばし、単なる知識の習得にとどまらず、実際のコミュニケーション場面で自分自身の考えを伝え、「日本語で何ができるか」という実践的な遂行能力を養います。
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">文字・語彙</dt>
                            <dd class="lp-list__summary-desc">
                                文脈の中で漢字を捉え、繰り返し学習することによりコミュニケーションに活かせる言語運用能力を養います。
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">ストラテジー聴解</dt>
                            <dd class="lp-list__summary-desc">
                                必要な情報を得たり予測したりするための「聴解のコツ（戦略）」を身につけます。
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">ストラテジー読解</dt>
                            <dd class="lp-list__summary-desc">
                                わからないことばを推測したり文章の構造を捉えたりする「読みのコツ（戦略）」を身につけます。
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">総合学習</dt>
                            <dd class="lp-list__summary-desc">
                                具体的な課題（タスク）の遂行を通じて、実際の社会生活で必要とされる実践的なコミュニケーション能力を段階的に身につけます。
                            </dd>
                        </div>
                    </dl>
                </div>
                <div id="lp-list02" class="lp-list" itemscope itemtype="https://schema.org/EducationalOccupationalProgram">
                    <meta itemprop="educationalProgramMode" content="onsite">
                    <div class="lp-list__head">
                        <span class="lp-list__head-null" aria-hidden="true"></span>
                        <h3 class="lp-list__head-title">実施</h3>
                    </div>
                    <dl class="lp-list__summary">
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">コース名</dt>
                            <dd class="lp-list__summary-desc">
                                専門学校進学 1年6か月コース<br>
                                専門学校進学 2年コース
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">入学時期</dt>
                            <dd class="lp-list__summary-desc">
                                1年6か月コース:10月<br>
                                2年コース:4月
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">ビザ</dt>
                            <dd class="lp-list__summary-desc">
                                留学ビザ
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">定員</dt>
                            <dd class="lp-list__summary-desc">
                                117名
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">授業時間数</dt>
                            <dd class="lp-list__summary-desc">
                                1年6か月コース:1200時間　授業週数60週<br>
                                2年コース:1600時間　授業週数80週
                            </dd>
                        </div>
                        <div class="lp-list__summary-item">
                            <dt class="lp-list__summary-term">授業コマ数</dt>
                            <dd class="lp-list__summary-desc">
                                20コマ/週（月～金）
                            </dd>
                        </div>
                    </dl>
                </div>
                <div class="lp-list__text">
                    <p>＊クラス：午前クラス 9：00～12：35 または 午後クラス 13：25～17：00</p>
                </div>
                <div class="lp-sec04__content">
                    <section class="lp-step" itemscope itemtype="https://schema.org/HowTo">
                        <h3 class="lp-step__title" itemprop="name">出願から入学までの流れ</h3>
                        <ol class="lp-step__list">
                            <li class="lp-step__list-item" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <div class="lp-step__content">
                                    <div class="lp-step__content-left">
                                        <p class="lp-step__content-num">01</p>
                                    </div>
                                    <div class="lp-step__content-right">
                                        <div class="lp-step__content-text">
                                            <p itemprop="text">SPC Japanese Collegeへの出願</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="lp-step__list-item" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <div class="lp-step__content">
                                    <div class="lp-step__content-left">
                                        <p class="lp-step__content-num">02</p>
                                    </div>
                                    <div class="lp-step__content-right">
                                        <div class="lp-step__content-text">
                                            <p itemprop="text">書類審査 + オンライン試験</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="lp-step__list-item" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <div class="lp-step__content">
                                    <div class="lp-step__content-left">
                                        <p class="lp-step__content-num">03</p>
                                    </div>
                                    <div class="lp-step__content-right">
                                        <div class="lp-step__content-text">
                                            <p itemprop="text">出入国在留管理庁から「在留資格認定証明書」交付</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="lp-step__list-item" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <div class="lp-step__content">
                                    <div class="lp-step__content-left">
                                        <p class="lp-step__content-num">04</p>
                                    </div>
                                    <div class="lp-step__content-right">
                                        <div class="lp-step__content-text">
                                            <p itemprop="text">母国の在外公館にて留学ビザ申請</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="lp-step__list-item" itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
                                <div class="lp-step__content">
                                    <div class="lp-step__content-left">
                                        <p class="lp-step__content-num">05</p>
                                    </div>
                                    <div class="lp-step__content-right">
                                        <div class="lp-step__content-text">
                                            <p itemprop="text">入国</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ol>
                    </section>
                    <div class="lp-requirements" itemscope itemtype="https://schema.org/CreativeWork">
                        <h3 class="lp-requirements__title" itemprop="name">募集要項</h3>
                        <?php
                            $args = [
                                'post_type' => 'intake',
                                'posts_per_page' => -1,
                                'post_status' => 'publish',
                            ];
                            $intake_query = new WP_Query($args);
                        ?>
                        <?php if ($intake_query->have_posts()) : ?>
                            <?php while ($intake_query->have_posts()) : $intake_query->the_post(); ?>
                                <div class="lp-requirements__container" itemprop="hasPart" itemscope itemtype="https://schema.org/CreativeWork">
                                    <p class="lp-requirements__label" itemprop="name"><?php the_title(); ?></p>
                                    <?php
                                        $settings = SCF::get('intake-setting');
                                        if (!empty($settings)) :
                                    ?>
                                        <div class="lp-requirements__btn">
                                            <?php foreach ($settings as $setting) : 
                                                $label = $setting['intake-label'];
                                                $file = $setting['intake-file'];
                                            ?>
                                                <?php if ($file) : ?>
                                                    <a href="<?php echo wp_get_attachment_url($file); ?>" class="lp-btn" itemprop="url" target="_blank">
                                                        <?php echo esc_html($label); ?>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    </div>
            </div>
            <picture class="lp-sec04__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" alt="" class="lp-sec04__deco-img">
            </picture>
        </section>
        <picture id="lp-deco__top" class="lp-deco" aria-hidden="true">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/shape-02.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/shape-02.svg" alt="" class="lp-hero__picture-img">
        </picture>
        <!-- 提携学生寮紹介 -->
        <section id="lp-sec05" class="lp-sec05" itemscope itemtype="https://schema.org/ImageGallery">
            <div class="lp-sec05__inner">
                <h2 class="lp-headline" itemprop="name">提携学生寮紹介</h2>
                <ul class="lp-sec05__list">
                    <li class="lp-sec05__item" itemprop="associatedMedia" itemscope itemtype="https://schema.org/ImageObject">
                        <picture class="lp-sec05__picture">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_12.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_12.jpg" alt="お部屋のタイプ紹介" class="lp-sec05__img" itemprop="contentUrl">
                        </picture>
                        <meta itemprop="description" content="お部屋のタイプ紹介">
                    </li>
                    <li class="lp-sec05__item" itemprop="associatedMedia" itemscope itemtype="https://schema.org/ImageObject">
                        <picture class="lp-sec05__picture">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_13.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_13.jpg" alt="POINT01・POINT02の紹介" class="lp-sec05__img" itemprop="contentUrl">
                        </picture>
                        <meta itemprop="description" content="POINT01・POINT02の紹介">
                    </li>
                    <li class="lp-sec05__item" itemprop="associatedMedia" itemscope itemtype="https://schema.org/ImageObject">
                        <picture class="lp-sec05__picture">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_14.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_14.jpg" alt="POINT03・POINT04の紹介" class="lp-sec05__img" itemprop="contentUrl">
                        </picture>
                        <meta itemprop="description" content="POINT03・POINT04の紹介">
                    </li>
                </ul>
            </div>
        </section>
        <picture id="lp-deco__bottom" class="lp-deco" aria-hidden="true">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/shape-02-under.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/shape-02-under.svg" alt="" class="lp-hero__picture-img">
        </picture>
        <!-- 名古屋の魅力 -->
        <section id="lp-sec06" class="lp-sec06" itemscope itemtype="https://schema.org/Place">
            <div class="lp-sec06__inner">
                <h2 class="lp-headline" itemprop="name">名古屋の魅力</h2>
                <div class="lp-sec06__text">
                    <span class="lp-sec06__text-line" itemprop="description">SPC Japanese Collegeは名古屋にあります。</span>
                </div>
            </div>
            <div class="lp-sec06__gallery" itemprop="photo">
                <picture class="lp-sec06__gallery-picture">
                    <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_15.jpg" media="(max-width: 767px)">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_15.jpg" alt="招き猫" class="lp-sec06__gallery-img">
                </picture>
                <picture class="lp-sec06__gallery-picture">
                    <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_16.jpg" media="(max-width: 767px)">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_16.jpg" alt="名古屋城" class="lp-sec06__gallery-img">
                </picture>
            </div>
            <picture class="lp-sec06__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_06.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_06.svg" alt="" class="lp-sec06__deco-img">
            </picture>
        </section>
        <!-- 名古屋市の人口 -->
        <section id="lp-sec07" class="lp-sec07" itemscope itemtype="https://schema.org/Place">
            <div class="lp-sec07__inner">
                <div class="lp-content04" data-content="reverse">
                    <picture class="lp-content04__picture" itemprop="photo">
                        <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_17.jpg" media="(max-width: 767px)">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_17.jpg" alt="日本地図における名古屋の場所" class="lp-content04__picture-img">
                    </picture>
                    <div class="lp-content04__text">
                        <h2 class="lp-content04__title" itemprop="description">
                            名古屋市の人口は230万人を超えています。<br>
                            日本第4の都市であり、日本第3の人口密集地域です。
                        </h2>
                    </div>
                </div>
            </div>
        </section>
        <!-- 名古屋 -->
        <section id="lp-sec08" class="lp-sec08" itemscope itemtype="https://schema.org/TouristDestination">
            <meta itemprop="name" content="名古屋">
            <div class="lp-sec08__inner">
                <div class="lp-sec08__container" itemscope itemtype="https://schema.org/Place">
                    <h2 class="lp-sec08__title"><span class="lp-sec08__title-line">最高の交通網：主要都市からのアクセスが容易</span></h2>
                    <div class="lp-sec08__access">
                        <figure class="lp-sec08__media" itemscope itemtype="https://schema.org/Place">
                            <figcaption class="lp-sec08__media-text" itemprop="name">東京からのアクセス</figcaption>
                            <picture class="lp-sec08__media-picture" itemprop="photo">
                                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_18.jpg" media="(max-width: 767px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_18.jpg" alt="東京から名古屋へのアクセス" class="lp-sec08__media-img">
                            </picture>
                        </figure>

                        <figure class="lp-sec08__media" itemscope itemtype="https://schema.org/Place">
                            <figcaption class="lp-sec08__media-text" itemprop="name">京都からのアクセス</figcaption>
                            <picture class="lp-sec08__media-picture" itemprop="photo">
                                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_19.jpg" media="(max-width: 767px)">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_19.jpg" alt="京都から名古屋へのアクセス" class="lp-sec08__media-img">
                            </picture>
                        </figure>
                    </div>
                </div>
                <div class="lp-sec08__container">
                    <h2 class="lp-sec08__title"><span class="lp-sec08__title-line">歴史的な都市：名古屋は日本で最も歴史ある都市の一つ</span></h2>
                    <div class="lp-content04" itemscope itemtype="https://schema.org/Place">
                        <picture class="lp-content04__picture" itemprop="photo">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_20.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_20.jpg" alt="名古屋の歴史的名所" class="lp-content04__picture-img">
                        </picture>
                        <div class="lp-content04__text">
                            <p itemprop="description">
                                名古屋には長く刺激的な歴史があります。<br><br>
                                名古屋周辺は、三人の有名な武将、織田信長、豊臣秀吉、徳川家康の舞台となりました。<br><br>
                                SPCから徒歩わずか5分の大須商店街で「日本」を感じられます。
                            </p>
                        </div>
                    </div>
                </div>
                <div class="lp-sec08__container">
                    <h2 class="lp-sec08__title"><span class="lp-sec08__title-line">パワフルな産業：名古屋にはパワフルな産業があります</span></h2>
                    <div class="lp-content04" data-content="reverse" itemscope itemtype="https://schema.org/Place">
                        <picture class="lp-content04__picture" itemprop="photo">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/img_21.jpg" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/img_21.jpg" alt="名古屋の産業" class="lp-content04__picture-img">
                        </picture>
                        <div class="lp-content04__text">
                            <p itemprop="description">
                                名古屋は愛知県の県庁所在地であり、日本で最も経済的に強い地域です。<br><br>
                                名古屋・愛知は、トヨタ、ブラザー、三菱重工業など、数多くの世界的企業の本拠地です。
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <picture class="lp-sec08__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_04.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_04.svg" alt="" class="lp-sec08__deco-img">
            </picture>
        </section>
        <!-- お問い合わせ -->
        <section id="lp-sec09" class="lp-sec09" itemscope itemtype="https://schema.org/ContactPage">
            <meta itemprop="name" content="お問い合わせ">
            <div class="lp-sec09__inner">
                <h2 class="lp-headline" itemprop="name">お問い合わせ</h2>
                <div class="lp-sec09__text">
                    <p>
                        お気軽にお問い合わせください。<br>
                        こちらからのお申し込みもお待ちしております。<br>
                        個人情報は全て当校で保管し、内部で利用させていただきます。<br>
                        下記フォームに必要事項をご記入の上、確認ボタンを押してください。
                    </p>
                </div>
                <div itemscope itemtype="https://schema.org/ContactPoint">
                    <meta itemprop="contactType" content="customer support">
                    <form action="<?php echo esc_url(get_template_directory_uri() . '/send.php'); ?>" method="post" accept-charset="UTF-8" enctype="application/x-www-form-urlencoded" autocomplete="on" itemprop="url">
                        <div class="lp-sec09__container">
                            <dl class="lp-info">
                                <!-- Name -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form00" class="form-label--req">Name</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="text" name="form00" id="form00" class="form-input" required maxlength="80" autocomplete="name" itemprop="name">
                                    </dd>
                                </div>
                                <!-- Nationality -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form01" class="form-label--req">Nationality</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="text" name="form01" id="form01" class="form-input--half" required maxlength="80" autocomplete="country-name">
                                    </dd>
                                </div>
                                <!-- Native language -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <span class="form-label--req">Native language</span>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <div class="form-flex">
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="English" class="form-check__icon">
                                                <span class="form-check__text">English</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="Nepali" class="form-check__icon">
                                                <span class="form-check__text">Nepali</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="Bengali" class="form-check__icon">
                                                <span class="form-check__text">Bengali</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="Portuguese" class="form-check__icon">
                                                <span class="form-check__text">Portuguese</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="Spanish" class="form-check__icon">
                                                <span class="form-check__text">Spanish</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form02[]" value="Other" class="form-check__icon">
                                                <span class="form-check__text">Other</span>
                                            </label>
                                        </div>
                                        <input type="text" name="form02_other" class="form-input--half" maxlength="80">
                                    </dd>
                                </div>
                                <!-- Age -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form03" class="form-label">Age</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="number" name="form03" id="form03" class="form-input--half" min="1" max="120" inputmode="numeric">
                                    </dd>
                                </div>
                                <!-- Telephone -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form04" class="form-label">Telephone</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="tel" name="form04" id="form04" class="form-input--half" pattern="^[0-9+\-\s]{6,20}$" inputmode="tel" autocomplete="tel" maxlength="20">
                                    </dd>
                                </div>
                                <!-- Current resident -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form05" class="form-label--req">Current resident in</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="text" name="form05" id="form05" class="form-input--half" required maxlength="80" autocomplete="country">
                                    </dd>
                                </div>
                                <!-- Email -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form06" class="form-label--req">E-mail</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <input type="email" name="form06" id="form06" class="form-input--half" required maxlength="120" autocomplete="email" inputmode="email" itemprop="email">
                                    </dd>
                                </div>
                                <!-- Course -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <span class="form-label">Please select your course of interest.</span>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <div class="form-flex">
                                            <label class="form-check">
                                                <input type="checkbox" name="form07[]" value="Long term course (student VISA)" class="form-check__icon">
                                                <span class="form-check__text">Long term course (student VISA)</span>
                                            </label>
                                            <label class="form-check">
                                                <input type="checkbox" name="form07[]" value="Other" class="form-check__icon">
                                                <span class="form-check__text">Other</span>
                                            </label>
                                        </div>
                                    </dd>
                                </div>
                                <!-- Comments -->
                                <div class="lp-info__row">
                                    <dt class="lp-info__label">
                                        <label for="form08" class="form-label">Comments</label>
                                    </dt>
                                    <dd class="lp-info__value">
                                        <textarea name="form08" id="form08" class="form-textarea" maxlength="1000"></textarea>
                                    </dd>
                                </div>
                            </dl>
                            <div class="lp-sec09__btn">
                                <a href="./privacy-policy" target="_blank" rel="noopener" class="lp-link">Privacy policy</a>
                                <button type="submit" class="lp-submit">Submit form</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <picture class="lp-sec09__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" alt="" class="lp-sec09__deco-img">
            </picture>
        </section>
        <picture class="lp-main__deco" aria-hidden="true">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" alt="" class="lp-main__deco-img">
        </picture>
    </main>
<?php get_footer(); ?>
