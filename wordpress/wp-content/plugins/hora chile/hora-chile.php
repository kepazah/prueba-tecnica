<?php
/**
 * Plugin Name: Hora de Chile
 * Plugin URI: Prueba Webmaster
 * Description: Muestra la hora actual de Chile en tu sitio web usando shortcodes
 * Version: 1.0.0
 * Author: Mauricio Troncoso
 * License: GPL v2 or later
 * Text Domain: hora-chile
 */

// Prevenir acceso directo
if (!defined('ABSPATH')) {
    exit;
}

// Definir constantes
define('HORA_CHILE_VERSION', '1.0.0');
define('HORA_CHILE_PATH', plugin_dir_path(__FILE__));
define('HORA_CHILE_URL', plugin_dir_url(__FILE__));

/**
 * Función principal para obtener la hora de Chile
 * Considera horario de verano (DST) que en Chile va de:
 * - Segundo sábado de octubre a segundo sábado de marzo
 */
function obtener_hora_chile() {
    // Zona horaria de Chile Continental
    // Chile tiene 4 zonas horarias, usaremos la principal (Santiago)
    date_default_timezone_set('America/Santiago');
    
    // Obtener fecha y hora actual
    $fecha_hora = new DateTime('now', new DateTimeZone('America/Santiago'));
    
    return $fecha_hora;
}

/**
 * Shortcode principal: [hora_chile]
 * 
 * @param array $atts Atributos del shortcode
 * @return string HTML con la hora de Chile
 */
function shortcode_hora_chile($atts) {
    // Atributos por defecto
    $atts = shortcode_atts(array(
        'formato' => 'H:i',        // Formato de hora (H:i = 24h, g:i a = 12h)
        'mostrar_fecha' => 'no',   // Mostrar fecha también
        'formato_fecha' => 'd/m/Y', // Formato de fecha
        'zona' => 'America/Santiago', // Zona horaria
        'etiqueta' => 'Hora actual en Chile:', // Texto antes de la hora
        'mostrar_zona' => 'si',    // Mostrar zona horaria
        'actualizar' => 'no',      // Actualizar en tiempo real con JS
        'estilo' => 'default',     // Estilo CSS
    ), $atts, 'hora_chile');
    
    // Configurar zona horaria
    date_default_timezone_set($atts['zona']);
    $fecha_hora = new DateTime('now', new DateTimeZone($atts['zona']));
    
    // Preparar salida
    $output = '<div class="hora-chile-container estilo-' . esc_attr($atts['estilo']) . '" data-actualizar="' . esc_attr($atts['actualizar']) . '">';
    
    if (!empty($atts['etiqueta'])) {
        $output .= '<span class="hora-chile-etiqueta">' . esc_html($atts['etiqueta']) . '</span> ';
    }
    
    $output .= '<span class="hora-chile-hora" data-formato="' . esc_attr($atts['formato']) . '">';
    $output .= esc_html($fecha_hora->format($atts['formato']));
    $output .= '</span>';
    
    if ($atts['mostrar_fecha'] === 'si') {
        $output .= '<span class="hora-chile-fecha">';
        $output .= esc_html($fecha_hora->format($atts['formato_fecha']));
        $output .= '</span>';
    }
    
    if ($atts['mostrar_zona'] === 'si') {
        // Obtener nombre amigable de la zona
        $zona_nombre = 'Chile Continental';
        if ($atts['zona'] === 'America/Santiago') {
            $zona_nombre = 'Santiago';
        } elseif ($atts['zona'] === 'America/Punta_Arenas') {
            $zona_nombre = 'Magallanes';
        } elseif ($atts['zona'] === 'Pacific/Easter') {
            $zona_nombre = 'Isla de Pascua';
        }
        
        $output .= ' <span class="hora-chile-zona">(' . esc_html($zona_nombre);
        
        // Mostrar diferencia UTC
        $offset = $fecha_hora->getOffset();
        $horas = floor(abs($offset) / 3600);
        $minutos = (abs($offset) % 3600) / 60;
        $signo = $offset >= 0 ? '+' : '-';
        
        $output .= ', UTC' . $signo . $horas;
        if ($minutos > 0) {
            $output .= ':' . str_pad($minutos, 2, '0', STR_PAD_LEFT);
        }
        $output .= ')</span>';
    }
    
    $output .= '</div>';
    
    return $output;
}
add_shortcode('hora_chile', 'shortcode_hora_chile');

/**
 * Shortcode para hora específica de regiones de Chile
 * [hora_chile_region region="magallanes"]
 */
function shortcode_hora_chile_region($atts) {
    $atts = shortcode_atts(array(
        'region' => 'santiago', // santiago, magallanes, pascua
        'formato' => 'H:i',
        'mostrar_fecha' => 'no',
    ), $atts, 'hora_chile_region');
    
    // Mapear regiones a zonas horarias
    $zonas = array(
        'santiago' => 'America/Santiago',
        'magallanes' => 'America/Punta_Arenas',
        'pascua' => 'Pacific/Easter',
    );
    
    $nombres = array(
        'santiago' => 'Chile Continental (Santiago)',
        'magallanes' => 'Chile (Magallanes)',
        'pascua' => 'Isla de Pascua',
    );
    
    $region = strtolower($atts['region']);
    $zona = isset($zonas[$region]) ? $zonas[$region] : 'America/Santiago';
    $nombre = isset($nombres[$region]) ? $nombres[$region] : 'Chile';
    
    // Construir atributos para el shortcode principal
    $nuevos_atts = array(
        'zona' => $zona,
        'etiqueta' => 'Hora en ' . $nombre . ':',
        'mostrar_zona' => 'si',
        'formato' => $atts['formato'],
        'mostrar_fecha' => $atts['mostrar_fecha'],
    );
    
    return shortcode_hora_chile($nuevos_atts);
}
add_shortcode('hora_chile_region', 'shortcode_hora_chile_region');

/**
 * Widget para mostrar la hora de Chile
 */
class Hora_Chile_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'hora_chile_widget',
            'Hora de Chile',
            array('description' => 'Muestra la hora actual de Chile')
        );
    }
    
    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        // Generar shortcode con las opciones del widget
        $shortcode_atts = array(
            'formato' => !empty($instance['formato']) ? $instance['formato'] : 'H:i',
            'mostrar_fecha' => !empty($instance['mostrar_fecha']) ? 'si' : 'no',
            'etiqueta' => !empty($instance['mostrar_etiqueta']) ? 'Hora Chile:' : '',
            'zona' => !empty($instance['zona']) ? $instance['zona'] : 'America/Santiago',
        );
        
        echo do_shortcode('[hora_chile ' . $this->build_shortcode_atts($shortcode_atts) . ']');
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Hora de Chile';
        $formato = !empty($instance['formato']) ? $instance['formato'] : 'H:i';
        $mostrar_fecha = !empty($instance['mostrar_fecha']) ? $instance['mostrar_fecha'] : false;
        $mostrar_etiqueta = !empty($instance['mostrar_etiqueta']) ? $instance['mostrar_etiqueta'] : false;
        $zona = !empty($instance['zona']) ? $instance['zona'] : 'America/Santiago';
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Título:</label>
            <input class="widefat" 
                   id="<?php echo $this->get_field_id('title'); ?>" 
                   name="<?php echo $this->get_field_name('title'); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('formato'); ?>">Formato de hora:</label>
            <select class="widefat" 
                    id="<?php echo $this->get_field_id('formato'); ?>" 
                    name="<?php echo $this->get_field_name('formato'); ?>">
                <option value="H:i" <?php selected($formato, 'H:i'); ?>>24 horas (14:30)</option>
                <option value="g:i a" <?php selected($formato, 'g:i a'); ?>>12 horas (2:30 pm)</option>
                <option value="H:i:s" <?php selected($formato, 'H:i:s'); ?>>Con segundos (14:30:45)</option>
            </select>
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('zona'); ?>">Zona horaria:</label>
            <select class="widefat" 
                    id="<?php echo $this->get_field_id('zona'); ?>" 
                    name="<?php echo $this->get_field_name('zona'); ?>">
                <option value="America/Santiago" <?php selected($zona, 'America/Santiago'); ?>>Santiago (Continental)</option>
                <option value="America/Punta_Arenas" <?php selected($zona, 'America/Punta_Arenas'); ?>>Magallanes</option>
                <option value="Pacific/Easter" <?php selected($zona, 'Pacific/Easter'); ?>>Isla de Pascua</option>
            </select>
        </p>
        
        <p>
            <input type="checkbox" 
                   id="<?php echo $this->get_field_id('mostrar_fecha'); ?>" 
                   name="<?php echo $this->get_field_name('mostrar_fecha'); ?>" 
                   value="1" 
                   <?php checked($mostrar_fecha, 1); ?>>
            <label for="<?php echo $this->get_field_id('mostrar_fecha'); ?>">Mostrar fecha</label>
        </p>
        
        <p>
            <input type="checkbox" 
                   id="<?php echo $this->get_field_id('mostrar_etiqueta'); ?>" 
                   name="<?php echo $this->get_field_name('mostrar_etiqueta'); ?>" 
                   value="1" 
                   <?php checked($mostrar_etiqueta, 1); ?>>
            <label for="<?php echo $this->get_field_id('mostrar_etiqueta'); ?>">Mostrar etiqueta "Hora Chile:"</label>
        </p>
        
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['formato'] = (!empty($new_instance['formato'])) ? sanitize_text_field($new_instance['formato']) : 'H:i';
        $instance['mostrar_fecha'] = (!empty($new_instance['mostrar_fecha'])) ? 1 : 0;
        $instance['mostrar_etiqueta'] = (!empty($new_instance['mostrar_etiqueta'])) ? 1 : 0;
        $instance['zona'] = (!empty($new_instance['zona'])) ? sanitize_text_field($new_instance['zona']) : 'America/Santiago';
        return $instance;
    }
    
    private function build_shortcode_atts($atts) {
        $parts = array();
        foreach ($atts as $key => $value) {
            $parts[] = $key . '="' . esc_attr($value) . '"';
        }
        return implode(' ', $parts);
    }
}

// Registrar el widget
function registrar_hora_chile_widget() {
    register_widget('Hora_Chile_Widget');
}
add_action('widgets_init', 'registrar_hora_chile_widget');

/**
 * Enqueue estilos CSS
 */
function hora_chile_enqueue_styles() {
    wp_enqueue_style(
        'hora-chile-estilos',
        HORA_CHILE_URL . 'assets/css/estilo-hora.css',
        array(),
        HORA_CHILE_VERSION
    );
}
add_action('wp_enqueue_scripts', 'hora_chile_enqueue_styles');

/**
 * Añadir estilos básicos si no existe el archivo CSS
 */
function hora_chile_estilos_inline() {
    $css_file = HORA_CHILE_PATH . 'assets/css/estilo-hora.css';
    
    // Si no existe el archivo CSS, añadir estilos inline
    if (!file_exists($css_file)) {
        ?>
        <style>
        .hora-chile-container {
            display: inline-block;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 5px 0;
        }
        
        .hora-chile-container.estilo-default {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .hora-chile-container.estilo-minimal {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .hora-chile-etiqueta {
            font-weight: bold;
            color: #7f8c8d;
            margin-right: 5px;
        }
        
        .hora-chile-hora {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .hora-chile-fecha {
            margin-left: 10px;
            color: #95a5a6;
            font-size: 0.9em;
        }
        
        .hora-chile-zona {
            font-size: 0.8em;
            color: #7f8c8d;
            font-style: italic;
        }
        </style>
        <?php
    }
}
add_action('wp_head', 'hora_chile_estilos_inline');

/**
 * Función de activación
 */
function hora_chile_activate() {
    // Crear opción para guardar la versión
    add_option('hora_chile_version', HORA_CHILE_VERSION);
    add_option('hora_chile_installed_date', current_time('mysql'));
    
    // Flush rewrite rules si es necesario
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'hora_chile_activate');

/**
 * Función de desactivación
 */
function hora_chile_deactivate() {
    // Limpiar cron jobs si hubiera
    // wp_clear_scheduled_hook('hora_chile_evento');
    
    // Flush rewrite rules
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'hora_chile_deactivate');

/**
 * Añadir link de configuración en la lista de plugins
 */
function hora_chile_plugin_action_links($links) {
    $settings_link = '<a href="' . admin_url('widgets.php') . '">Configurar Widget</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'hora_chile_plugin_action_links');