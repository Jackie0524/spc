        <!-- LPフッター -->
        <footer id="lp-footer" class="lp-footer" itemscope itemtype="https://schema.org/Organization">
            <meta itemprop="name" content="SPC Japanese College">
            <div class="lp-footer__inner">
                <div class="lp-footer__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="lp-footer__logo-inner" itemprop="url">
                        <picture class="lp-footer__logo-picture" itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
                            <source srcset="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" media="(max-width: 767px)">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/lp/logo.png" alt="日本語学校 SPC Japanese College ロゴ" class="lp-footer__logo-img" itemprop="contentUrl">
                        </picture>
                        <div class="lp-footer__logo-text">
                            <p class="lp-footer__logo-subtitle">日本語学校</p>
                            <p class="lp-footer__logo-title">SPC Japanese College</p>
                        </div>
                    </a>
                </div>
                <div class="lp-footer__content">
                    <address class="lp-footer__address" itemscope itemtype="https://schema.org/PostalAddress">
                        <ul class="lp-footer__address-list">
                            <li><span itemprop="legalName">運営会社：株式会社SPC INTERNATIONAL EDUCATION</span></li>
                            <li><span itemprop="streetAddress">〒460-0017愛知県名古屋市中区松原 1-16-8</span></li>
                            <li>(1-16-8 Matsubara Naka-ku, Nagoya Aichi 460-0017 JAPAN)</li>
                            <li>TEL: <span itemprop="telephone">052-265-6929</span></li>
                        </ul>
                    </address>
                    <nav class="lp-fnav">
                        <ul class="lp-fnav__inner">
                            <li class="lp-fnav__item"><a href="<?php echo get_template_directory_uri(); ?>/pdf/philosophy.pdf" class="lp-fnav__btn" target="_blank">基本理念と教育目標</a></li>
                            <li class="lp-fnav__item"><a href="<?php echo esc_url(home_url('/studyabroad')); ?>" class="lp-fnav__btn">自己評価報告（自己点検/自己評価表ページへ）</a></li>
                            <li class="lp-fnav__item"><a href="<?php echo esc_url(home_url('/jp-proficiency')); ?>" class="lp-fnav__btn">課程修了者の日本語能力習得状況等</a></li>
                            <li class="lp-fnav__item"><a href="<?php echo get_template_directory_uri(); ?>/pdf/regulations.pdf" class="lp-fnav__btn" target="_blank">学則（含む納付金返金規程）</a></li>
                            <li class="lp-fnav__item"><a href="<?php echo get_template_directory_uri(); ?>/pdf/philosophy.pdf" class="lp-fnav__btn" target="_blank">プライバシーポリシー</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="lp-footer__link">
                    <p class="lp-footer__link-title">SPC グループ</p>
                    <ul class="lp-footer__link-list">
                        <li class="lp-footer__link-item">
                            <span class="lp-footer__link-text">ケアンズ校</span>
                            <a href="https://spccairns.qld.edu.au" class="lp-footer__link-link" target="_blank" rel="noopener" itemprop="sameAs">https://spccairns.qld.edu.au</a>
                        </li>
                        <li class="lp-footer__link-item">
                            <span class="lp-footer__link-text">ブリスベン校</span>
                            <a href="https://spcbrisbane.qld.edu.au" class="lp-footer__link-link" target="_blank" rel="noopener" itemprop="sameAs">https://spcbrisbane.qld.edu.au</a>
                        </li>
                    </ul>
                </div>
                <p class="lp-footer__copy">
                    <small>© <?php echo date('Y'); ?> Sun Pacific College</small>
                </p>
            </div>
        </footer>
    </div><!-- /.overflow -->
    <?php wp_footer(); ?>
</body>
</html>