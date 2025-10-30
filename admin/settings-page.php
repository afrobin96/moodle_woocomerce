<?php
add_action('admin_menu', 'mws_add_admin_menu');
add_action('admin_init', 'mws_register_settings');

function mws_add_admin_menu() {
    add_menu_page(
        'Moodle Sync',
        'Moodle Sync',
        'manage_options',
        'mws-settings',
        'mws_settings_page_html',
        'dashicons-welcome-learn-more',
        58
    );
}

// Registor las configuraciones para conectarme a moodle
function mws_register_settings() {
    register_setting('mws_settings_group', 'mws_moodle_url');
    register_setting('mws_settings_group', 'mws_moodle_token');
}

function mws_settings_page_html() {
    ?>
    <div class="wrap">
        <h1>Configuración Moodle - WooCommerce</h1>
        <form method="post" action="options.php">
            <?php settings_fields('mws_settings_group'); ?>
            <?php do_settings_sections('mws_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th scope="row"><label for="mws_moodle_url">URL base de Moodle</label></th>
                    <td><input type="text" id="mws_moodle_url" name="mws_moodle_url" value="<?php echo esc_attr(get_option('mws_moodle_url')); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="mws_moodle_token">Token del servicio</label></th>
                    <td><input type="text" id="mws_moodle_token" name="mws_moodle_token" value="<?php echo esc_attr(get_option('mws_moodle_token')); ?>" class="regular-text"></td>
                </tr>
            </table>
            <?php submit_button('Guardar configuración'); ?>
        </form>
    </div>
    <?php
}