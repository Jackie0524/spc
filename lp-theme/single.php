<?php get_header(); ?>
    <div id="hero" class="hero">
        <picture class="hero-picture">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" media="(max-width: 768px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" alt="">
        </picture>
        <h1 id="hero-title" class="hero-title">NEWS</h1>
    </div>
    <main class="lp-main">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="lp-single" itemscope itemtype="https://schema.org/Article">
            <div class="lp-single__inner">
                <!-- タイトル -->
                <div class="lp-single__header">
                    <h1 class="lp-single__headline" itemprop="headline"><?php the_title(); ?></h1>
                    <div class="lp-single__meta">
                        <time datetime="<?php echo get_the_date('c'); ?>" class="lp-single__time" itemprop="datePublished">
                            <?php echo get_the_date('Y.m.d H:i'); ?>
                        </time>
                        <?php
                            $terms = get_the_terms(get_the_ID(), 'news-cat');
                            if ($terms && !is_wp_error($terms)) :$term = $terms[0];
                        ?>
                            <a href="<?php echo esc_url(get_term_link($term)); ?>" class="lp-single__cat" itemprop="articleSection">
                                <?php echo esc_html($term->name); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (has_post_thumbnail()) : ?>
                    <picture class="lp-single__picture">
                            <?php the_post_thumbnail('full', [
                                'class' => 'lp-single__picture-img',
                                'itemprop' => 'image'
                            ]); ?>
                    </picture>
                <?php endif; ?>
                <div class="lp-single__body" itemprop="articleBody">
                    <?php the_content(); ?>
                </div>
                <div class="lp-single__btn">
                    <a href="<?php echo esc_url(get_post_type_archive_link('news')); ?>" class="lp-btn">一覧へ戻る</a>
                </div>
            </div>
            <picture class="lp-single__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" alt="" class="lp-single__deco-img">
            </picture>
        </article>
        <?php endwhile; endif; ?>
        <picture class="lp-main__deco" aria-hidden="true">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" alt="" class="lp-main__deco-img">
        </picture>
    </main>
<?php get_footer(); ?>