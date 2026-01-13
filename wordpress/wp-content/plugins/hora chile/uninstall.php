<?php
// Verificar que se llama desde WordPress
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Opciones a eliminar
$options = [
    'hora_chile_version',
    'hora_chile_installed_date',
    'hora_chile_settings',
];

// Eliminar opciones
foreach ($options as $option) {
    delete_option($option);
}

// Eliminar cualquier transient del plugin
global $wpdb;
$wpdb->query(
    "DELETE FROM {$wpdb->options} 
     WHERE option_name LIKE '_transient_hora_chile_%' 
     OR option_name LIKE '_transient_timeout_hora_chile_%'"
);