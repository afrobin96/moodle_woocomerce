<?php
add_action('add_meta_boxes', 'mws_add_course_meta_box');
add_action('save_post', 'mws_save_course_mapping');

function mws_add_course_meta_box() {
    add_meta_box(
        'mws_course_meta',
        'Curso de Moodle asociado',
        'mws_course_meta_box_html',
        'product',
        'side'
    );
}

// Configuro el meta box en wordpress para asignar id del curso
function mws_course_meta_box_html($post) {
    $value = get_post_meta($post->ID, '_mws_moodle_course_id', true);
    echo '<label for="mws_moodle_course_id">ID del curso en Moodle:</label>';
    echo '<input type="text" name="mws_moodle_course_id" value="' . esc_attr($value) . '" class="widefat" />';
}

function mws_save_course_mapping($post_id) {
    if (array_key_exists('mws_moodle_course_id', $_POST)) {
        update_post_meta(
            $post_id,
            '_mws_moodle_course_id',
            sanitize_text_field($_POST['mws_moodle_course_id'])
        );
    }
}