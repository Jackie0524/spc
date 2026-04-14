<?php
    /*
    Template Name: 自己点検
    */
    get_header();
?>
        <div id="hero" class="hero">
            <picture class="hero-picture">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" media="(max-width: 768px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" alt="">
            </picture>
            <h1 id="hero-title" class="hero-title">STUDY ABROAD</h1>
        </div>
        <main id="main" class="lp-studyabroad" itemscope itemtype="https://schema.org/WebPage">
            <meta itemprop="name" content="情報公開 | SPC Japanese College">
            <section id="lp-sec01" class="lp-studyabroad__sec">
                <div class="lp-studyabroad__inner" itemprop="mainEntity" itemscope itemtype="https://schema.org/EducationalOrganization">
                    <meta itemprop="name" content="SPC Japanese College">
                    <h2 class="lp-headline" itemprop="headline">情報公開</h2>
                    <div class="lp-studyabroad__container">
                        <h3 class="lp-studyabroad__label">
                            <span class="lp-studyabroad__label-line">自己点検及び評価の結果</span>
                        </h3>
                        <div class="lp-studyabroad__text">
                            <p itemprop="description">日本語教育機関の告示基準第1条第1項第18号に基づき、自己点検及び評価の結果を公表します。</p>
                        </div>
                        <div class="lp-studyabroad__text">
                            <div class="lp-studyabroad__btn">
                                <?php
                                    $settings = SCF::get_option_meta('studyabroad-setting', 'studyabroad-settings');
                                    if (!empty($settings)) :
                                ?>
                                    <?php foreach ($settings as $setting) : 
                                        $label = $setting['studyabroad-label'];
                                        $file  = $setting['studyabroad-file'];
                                    ?>
                                        <?php if ($file) : ?>
                                            <a href="<?php echo wp_get_attachment_url($file); ?>" class="lp-btn" target="_blank" itemprop="subjectOf" itemscope itemtype="https://schema.org/CreativeWork">
                                                <span itemprop="name"><?php echo esc_html($label); ?></span>
                                                <meta itemprop="url" content="<?php echo wp_get_attachment_url($file); ?>">
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <picture class="lp-privacy__deco" aria-hidden="true">
                    <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" media="(max-width: 767px)">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" alt="" class="lp-privacy__deco-img">
                </picture>
            </section>
            <picture class="lp-main__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" alt="" class="lp-main__deco-img">
            </picture>
        </main>
<?php get_footer(); ?>