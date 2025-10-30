<?php
function mws_enrol_via_custom_api($wp_user, $course_id, $password, $moodle_url, $token) {

    // Construir endpoint base
    $endpoint = trailingslashit($moodle_url) . '/webservice/rest/server.php';

    // Construir parámetros de la solicitud
    $params = [
        'wstoken'              => $token,
        'wsfunction'           => 'local_wordpress_integration_sync_user_and_enrol', // Asegúrate que coincida con tu servicio en Moodle
        'moodlewsrestformat'   => 'json',
        'email'                => $wp_user->user_email,
        'firstname'            => $wp_user->first_name ?: 'Estudiante',
        'lastname'             => $wp_user->last_name ?: 'Woo',
        'username'             => $wp_user->user_login ?: sanitize_user(current(explode('@', $wp_user->user_email))),
        'password'             => $password,
        'courseid'             => intval($course_id),
    ];

    // Log para depuración
    error_log('Enviando a Moodle: ' . print_r($params, true));
    error_log('Endpoint: ' . $endpoint);

    // Enviar solicitud POST a Moodle
    $response = wp_remote_post($endpoint, [
        'method'      => 'POST',
        'timeout'     => 30,
        'body'        => $params,
        'headers'     => [
            'Content-Type' => 'application/x-www-form-urlencoded',
        ],
    ]);

    // Manejo de errores en la solicitud
    if (is_wp_error($response)) {
        error_log('Error en la conexión con Moodle: ' . $response->get_error_message());
        return false;
    }

    // Obtener y decodificar la respuesta
    $body = wp_remote_retrieve_body($response);
    $result = json_decode($body, true);

    // Registrar respuesta
    error_log('Respuesta Moodle: ' . print_r($result, true));

    // Validar si Moodle devolvió error o excepción
    if (isset($result['exception'])) {
        error_log('Excepción Moodle: ' . $result['message']);
        return false;
    }

    return $result;
}