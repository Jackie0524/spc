<?php get_header(); ?>
    <div id="hero" class="hero">
        <picture class="hero-picture">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" media="(max-width: 768px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/top/slide02.jpg" alt="">
        </picture>
        <h1 id="hero-title" class="hero-title">NEWS</h1>
    </div>
    <main class="lp-main">
        <section class="lp-archive">
            <div class="lp-archive__inner">
                <h2 class="lp-headline"><?php single_term_title(); ?> 一覧</h2>
                <div class="lp-archive__content">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <article class="lp-content03" itemscope itemtype="https://schema.org/Article">
                                <!-- サムネイル -->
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
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>
                            </article>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
                <?php custom_pagination(); ?>
            </div>
            <picture class="lp-archive__deco" aria-hidden="true">
                <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" media="(max-width: 767px)">
                <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_05.svg" alt="" class="lp-archive__deco-img">
            </picture>
        </section>
        <picture class="lp-main__deco" aria-hidden="true">
            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" media="(max-width: 767px)">
            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/deco_01.svg" alt="" class="lp-main__deco-img">
        </picture>
    </main>
<?php get_footer(); ?>