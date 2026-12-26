<?php
/**
 * Admin Panel Tema Silohon
 *
 * @package silohon
 *
 * @link https://www.silohon.com
 */

add_action('admin_menu', function(){
    $icon = SILOHON_URL . '/assets/image/icon.svg';

    add_menu_page(
        SILOHON_NAME,
        SILOHON_NAME,
        'manage_options',
        'silohon',
        'silohon_root_panel',
        $icon,
        1
    );
});


function silohon_root_panel(){
    $option = get_option('silohon', []);
    $logo = !empty($option['logo']) ? $option['logo'] : SILOHON_URL . '/assets/image/logo.webp';
    $main_color = !empty($option['main_color']) ? $option['main_color'] : '#7028E8'; ?>

    <div class="slt_container">
        <div class="slt_panel">
            <div class="slt_header">
                <img src="<?php echo esc_url(SILOHON_URL . '/assets/image/icon.webp'); ?>" alt="<?php bloginfo('name'); ?>" class="slt_image">
                <div class="slt_header_info">
                    <span class="slt_name"><?php echo esc_html(SILOHON_NAME); ?></span>
                    <span class="slt_muted">By Akbar Silohon</span>
                </div>
            </div>

            <div class="slt_body">
                <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                    <?php wp_nonce_field('silohon_save_settings', 'silohon_nonce'); ?>
                    <input type="hidden" name="action" value="silohon_save_settings">

                    <div class="slt_section">
                        <h2>General Settings</h2>

                        <div class="slt_field">
                            <label>Custom Logo</label>
                            <div class="slt_logo_control">
                                <div class="slt_logo_preview">
                                    <img src="<?php echo esc_url($logo); ?>" id="slt_logo_preview" alt="Custom Logo">
                                </div>
                                <div class="slt_logo_actions">
                                    <input type="hidden" name="slt[logo]" id="slt_logo" value="<?php echo esc_url($logo); ?>">
                                    <button type="button" class="button button-secondary" id="slt_upload_logo">Ganti Logo</button>
                                    <button type="button" class="button button-link-delete" id="slt_remove_logo">Reset Default</button>
                                </div>
                            </div>
                            <p class="description">Upload logo website melalui Media Library.</p>
                        </div>

                        <div class="slt_field">
                            <label for="slt_main_color">Main Color</label>
                            <input type="text" name="slt[main_color]" id="slt_main_color" value="<?php echo esc_attr($main_color); ?>" class="slt_color_picker">
                            <p class="description">Warna utama yang digunakan oleh tema Silohon Lite.</p>
                        </div>
                    </div>

                    <div class="slt_footer">
                        <button type="submit" class="button button-primary">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


add_action('admin_post_silohon_save_settings', 'silohon_save_settings');

function silohon_save_settings(){
    if(!current_user_can('manage_options')){
        wp_die('Akses ditolak.');
    }

    check_admin_referer('silohon_save_settings', 'silohon_nonce');

    $option = get_option('silohon', []);

    if(!is_array($option)){
        $option = [];
    }

    if(isset($_POST['slt']['logo'])){
        $logo = esc_url_raw(wp_unslash($_POST['slt']['logo']));
        $option['logo'] = $logo;
    }

    if(isset($_POST['slt']['main_color'])){
        $color = sanitize_hex_color(wp_unslash($_POST['slt']['main_color']));
        $option['main_color'] = $color ?: '#7028E8';
    }

    update_option('silohon', $option);

    wp_safe_redirect(admin_url('admin.php?page=silohon&settings-updated=true'));
    exit;
}


add_action('admin_enqueue_scripts', 'silohon_admin_assets');

function silohon_admin_assets($hook){
    if($hook !== 'toplevel_page_silohon'){
        return;
    }

    wp_enqueue_media();

    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');

    $default_logo = SILOHON_URL . '/assets/image/logo.webp';

    wp_add_inline_script('wp-color-picker', "
        jQuery(document).ready(function($){
            $('.slt_color_picker').wpColorPicker();

            $('#slt_upload_logo').on('click', function(e){
                e.preventDefault();

                var frame = wp.media({
                    title: 'Pilih Logo',
                    button: {
                        text: 'Gunakan Logo'
                    },
                    multiple: false
                });

                frame.on('select', function(){
                    var attachment = frame.state().get('selection').first().toJSON();

                    $('#slt_logo').val(attachment.url);
                    $('#slt_logo_preview').attr('src', attachment.url);
                });

                frame.open();
            });

            $('#slt_remove_logo').on('click', function(e){
                e.preventDefault();

                $('#slt_logo').val('" . esc_js($default_logo) . "');
                $('#slt_logo_preview').attr('src', '" . esc_js($default_logo) . "');
            });
        });
    ");
}
