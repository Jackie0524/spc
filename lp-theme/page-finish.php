<?php
    /*
    Template Name: お問い合わせ完了
    */
    get_header();
?>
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
        <main class="lp-main" itemscope itemtype="https://schema.org/ContactPage">
            <meta itemprop="name" content="お問い合わせ完了 | SPC Japanese College">
            <section id="lp-sec01" class="lp-sec01" itemprop="mainEntity" itemscope itemtype="https://schema.org/EducationalOrganization">
                <meta itemprop="name" content="SPC Japanese College">
                <div class="lp-sec01__inner">
                    <h2 class="lp-headline" data-text="center">お問い合わせ</h2>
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
                                    このたびは当校へお問い合わせいただき、誠にありがとうございます。<br>
                                    送信いただいた内容は正常に受け付けられました。<br><br>
                                    ご入力いただいたメールアドレス宛に、受付確認の自動返信メールをお送りしております。<br>
                                    メールが届いていない場合は、迷惑メールフォルダをご確認いただくか、入力されたメールアドレスに誤りがないかご確認ください。<br><br>
                                    お問い合わせ内容を確認のうえ、担当者より改めてご連絡させていただきます。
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
            <picture class="lp-main__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" alt="" class="lp-main__deco-img">
            </picture>
        </main>
<?php get_footer(); ?>