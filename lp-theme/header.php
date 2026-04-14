<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#E2421F">
    <?php wp_head(); ?>
</head>
<body <?php body_class(is_front_page() ? 'lp fade-in' : 'fade-in'); ?>>
    <?php wp_body_open(); ?>
    <div class="overflow">
        <?php if (is_front_page() || is_page('finish')) : ?>
            <!-- LP（トップ・サンクスページ） -->
            <header id="lp-header" class="lp-header" itemscope itemtype="https://schema.org/Organization">
                <meta itemprop="name" content="SPC Japanese College">
                <div class="lp-header__inner">
                    <div class="lp-header__left">
                        <h1 class="lp-header__logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="lp-header__logo-inner" itemprop="url">
                                <picture class="lp-header__logo-picture" itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                                    <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" media="(max-width: 767px)">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" alt="日本語学校 SPC Japanese College ロゴ" class="lp-header__logo-img" itemprop="contentUrl">
                                </picture>
                            </a>
                        </h1>
                    </div>
                    <div class="lp-header__right">
                        <nav class="lp-hnav">
                            <ul class="lp-hnav__inner">
                                <li class="lp-hnav__item"><a href="#lp-sec01" class="lp-hnav__btn">SPCとは</a></li>
                                <li class="lp-hnav__item"><a href="#lp-sec02" class="lp-hnav__btn">SPC JAPANESE COLLEGE</a></li>
                                <li class="lp-hnav__item"><a href="#lp-sec04" class="lp-hnav__btn">学生ビザコース</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </header>
        <?php else : ?>
            <!-- 通常ページ -->
            <header id="header" class="header" data-active="false" itemscope itemtype="https://schema.org/Organization">
                <meta itemprop="name" content="SPC Japanese College">
                <div class="header-inner">
                    <div class="header-left">
                        <h1 class="header-logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="header-logo__inner" itemprop="url">
                                <picture class="header-logo__picture" itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                                    <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" media="(max-width: 767px)">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" alt="日本語学校 SPC Japanese College ロゴ" class="header-logo__img" itemprop="contentUrl">
                                </picture>
                            </a>
                        </h1>
                    </div>
                    <div class="header-right">
                        <button id="header-menu" class="btn-menu" data-active="false">
                            <span class="btn-menu__line"></span>
                        </button>
                    </div>
                </div>
            </header>
            <nav id="header-nav" class="nav-header" data-active="false">
                <ul class="nav-header__inner">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">トップページ</a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">プライバシーポリシー</a></li>
                    <li><a href="<?php echo esc_url(home_url('/studyabroad')); ?>">自己点検及び評価の結果</a></li>
                </ul>
            </nav>
        <?php endif; ?>