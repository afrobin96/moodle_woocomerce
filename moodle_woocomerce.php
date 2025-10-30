<?php
/**
 * Plugin Name: Moodle WooCommerce 
 * Description: Integra Moodle con WooCommerce. Crea usuarios y los matricula al comprar un curso.
 * Version: 1.0
 * Author: Andres Felipe Robin
 */

if (!defined('ABSPATH')) exit;

// Incluto los archivos de configuración
require_once plugin_dir_path(__FILE__) . 'includes/api-functions.php';
require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';
require_once plugin_dir_path(__FILE__) . 'admin/course-mapping.php';

// Hook para WooCommerce cuando la orden esta completada
add_action('woocommerce_order_status_completed', 'mws_sync_user_to_moodle', 10, 1);

function mws_sync_user_to_moodle($order_id){
    $order = wc_get_order($order_id);
    $user = $order->get_user();

    // Configuración del settings para incluir el enlace y el token de moodle
    $moodle_url = get_option('mws_moodle_url');
    $token = get_option('mws_moodle_token');

    if (!$moodle_url || !$token) return;

    //Si no tiene usuario en wordpress compra como invitado
    if (!$user) {
        $billing_email     = $order->get_billing_email();
        $billing_firstname = $order->get_billing_first_name();
        $billing_lastname  = $order->get_billing_last_name();

        // Crear un objeto simulado para que el resto del código funcione igual
        $user = (object)[
            'user_email' => $billing_email,
            'first_name' => $billing_firstname,
            'last_name'  => $billing_lastname,
            // username será el correo (evita duplicados)
            'user_login' => sanitize_user(current(explode('@', $billing_email)))
        ];
    }

    foreach ($order->get_items() as $item) {
        $product_id = $item->get_product_id();
        $course_id = get_post_meta($product_id, '_mws_moodle_course_id', true);

        if (!$course_id) continue;

        $password = wp_generate_password(12, false);

        // Crear usuario en Moodle
        $result = mws_enrol_via_custom_api($user, $course_id, $password, $moodle_url, $token);

        if ($result && empty($result['exception'])) {
            // Correo de confirmación (opcional)
            wp_mail(
                $user->user_email,
                'Acceso a tu curso en Moodle',
                "Hola {$user->first_name},\n\nYa tienes acceso a tu curso.\n\nUsuario: {$user->user_email}\nContraseña: {$password}\n\nAccede aquí: {$moodle_url}"
            );
        } else {
            error_log('Error al matricular en Moodle: ' . print_r($result, true));
        }
    }
}