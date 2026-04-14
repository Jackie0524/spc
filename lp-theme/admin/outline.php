<main>
    <h2>概要設定</h2>
    <form method="post" action="options.php" enctype="multipart/form-data" encoding="multipart/form-data">
        <?php
            settings_fields('outline_group');
            do_settings_sections('outline_group');
        ?>
        <table class="form-table">
            <tr>
                <th>会社名</th>
                <td>
                    <input type="text" id="outline_name" name="outline_name" value="<?php echo get_option('outline_name'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>郵便番号</th>
                <td>
                    <input type="text" id="outline_address_num" name="outline_address_num" value="<?php echo get_option('outline_address_num'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>住所</th>
                <td>
                    <input type="text" id="outline_address" name="outline_address" value="<?php echo get_option('outline_address'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>電話番号</th>
                <td>
                    <input type="tel" id="outline_tel" name="outline_tel" value="<?php echo get_option('outline_tel'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>FAX</th>
                <td>
                    <input type="tel" id="outline_fax" name="outline_fax" value="<?php echo get_option('outline_fax'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td>
                    <input type="email" id="outline_email" name="outline_email" value="<?php echo get_option('outline_email'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>営業時間</th>
                <td>
                    <textarea type=text id="outline_hours" name="outline_hours" rows="4" class="regular-text code"><?php echo get_option('outline_hours'); ?></textarea>
                </td>
            </tr>
            <tr>
                <th>定休日</th>
                <td>
                    <textarea type=text id="outline_holiday" name="outline_holiday" rows="4" class="regular-text code"><?php echo get_option('outline_holiday'); ?></textarea>
                </td>
            </tr>
            <tr>
                <th>オンラインショップ</th>
                <td>
                    <input type="text" id="outline_onlineshop" name="outline_onlineshop" value="<?php echo get_option('outline_onlineshop'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>Twitter アカウント</th>
                <td>
                    <input type="text" id="outline_tw" name="outline_tw" value="<?php echo get_option('outline_tw'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>Facebook アカウント</th>
                <td>
                    <input type="text" id="outline_fb" name="outline_fb" value="<?php echo get_option('outline_fb'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>Instagram アカウント</th>
                <td>
                    <input type="text" id="outline_ig" name="outline_ig" value="<?php echo get_option('outline_ig'); ?>" class="regular-text">
                </td>
            </tr>
            <tr>
                <th>LINE アカウント</th>
                <td>
                    <input type="text" id="outline_line" name="outline_line" value="<?php echo get_option('outline_line'); ?>" class="regular-text">
                </td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>
</main>