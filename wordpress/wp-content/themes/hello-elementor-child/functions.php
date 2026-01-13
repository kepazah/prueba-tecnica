<?php
/**
 * Functions del Tema Hijo Hello Elementor
 * 
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Salir si se accede directamente
}

// Definir constantes del tema
define( 'HELLO_CHILD_VERSION', '1.0.0' );
define( 'HELLO_CHILD_PATH', get_stylesheet_directory() );
define( 'HELLO_CHILD_URL', get_stylesheet_directory_uri() );

/**
 * Enqueue scripts y styles del tema hijo
 */
function hello_elementor_child_enqueue_scripts() {
    // Estilos del tema hijo
    wp_enqueue_style(
        'hello-elementor-child-style',
        HELLO_CHILD_URL . '/style.css',
        ['hello-elementor-theme-style'],
        HELLO_CHILD_VERSION
    );
    
    // Scripts personalizados
    wp_enqueue_script(
        'hello-elementor-child-script',
        HELLO_CHILD_URL . '/assets/js/main.js',
        ['jquery'],
        HELLO_CHILD_VERSION,
        true
    );
    
    // Mejoras de accesibilidad
    wp_enqueue_script(
        'hello-child-accessibility',
        HELLO_CHILD_URL . '/assets/js/accessibility.js',
        [],
        HELLO_CHILD_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts', 20 );

/**
 * Registrar menús adicionales
 */
function hello_child_register_menus() {
    register_nav_menus([
        'footer-menu' => __( 'Menú del Pie', 'hello-elementor-child' ),
        'legal-menu' => __( 'Menú Legal', 'hello-elementor-child' ),
    ]);
}
add_action( 'after_setup_theme', 'hello_child_register_menus' );

/**
 * Añadir soporte para características adicionales
 */
function hello_child_theme_support() {
    // Logo personalizado
    add_theme_support( 'custom-logo', [
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    
    // Soporte para SEO
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);
    
    // Thumbnails para posts
    add_theme_support( 'post-thumbnails' );
    
    // Nuevos tamaños de imagen
    add_image_size( 'landing-hero', 1920, 800, true );
    add_image_size( 'landing-card', 400, 300, true );
}
add_action( 'after_setup_theme', 'hello_child_theme_support' );

/**
 * Añadir clases de accesibilidad a menús
 */
function hello_child_nav_menu_link_attributes( $atts, $item, $args ) {
    if ( 'primary' === $args->theme_location ) {
        $atts['aria-label'] = esc_attr( $item->title );
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'hello_child_nav_menu_link_attributes', 10, 3 );

/**
 * Shortcode para mostrar información de contacto
 */
function hello_child_contact_shortcode( $atts ) {
    $atts = shortcode_atts([
        'phone' => get_option( 'company_phone', '' ),
        'email' => get_option( 'company_email', '' ),
        'address' => get_option( 'company_address', '' ),
    ], $atts );
    
    ob_start();
    ?>
    <div class="contact-info" itemscope itemtype="https://schema.org/LocalBusiness">
        <?php if ( $atts['phone'] ) : ?>
            <p itemprop="telephone">
                <strong>Teléfono:</strong> 
                <a href="tel:<?php echo esc_attr( $atts['phone'] ); ?>">
                    <?php echo esc_html( $atts['phone'] ); ?>
                </a>
            </p>
        <?php endif; ?>
        
        <?php if ( $atts['email'] ) : ?>
            <p itemprop="email">
                <strong>Email:</strong> 
                <a href="mailto:<?php echo esc_attr( $atts['email'] ); ?>">
                    <?php echo esc_html( $atts['email'] ); ?>
                </a>
            </p>
        <?php endif; ?>
        
        <?php if ( $atts['address'] ) : ?>
            <p itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                <strong>Dirección:</strong> 
                <span itemprop="streetAddress"><?php echo esc_html( $atts['address'] ); ?></span>
            </p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'contacto_info', 'hello_child_contact_shortcode' );

/**
 * Mejorar SEO - Añadir meta description automática
 */
function hello_child_add_meta_description() {
    if ( is_single() || is_page() ) {
        global $post;
        if ( $post && $post->post_excerpt ) {
            $description = $post->post_excerpt;
        } else {
            $description = wp_trim_words( $post->post_content, 30 );
        }
        
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'hello_child_add_meta_description' );

/**
 * Cargar archivos de traducción
 */
function hello_child_load_textdomain() {
    load_child_theme_textdomain(
        'hello-elementor-child',
        HELLO_CHILD_PATH . '/languages'
    );
}
add_action( 'after_setup_theme', 'hello_child_load_textdomain' );

// Campos ACF para la landing básica
add_action('acf/init', 'landing_basica_fields');
function landing_basica_fields() {
    
    // Grupo básico
    acf_add_local_field_group([
        'key' => 'group_landing_basica',
        'title' => 'Opciones Landing Básica',
        'fields' => [
            [
                'key' => 'field_mostrar_header',
                'label' => 'Mostrar Header',
                'name' => 'mostrar_header',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
            ],
            [
                'key' => 'field_header_style',
                'label' => 'Estilo del Header',
                'name' => 'header_style',
                'type' => 'select',
                'choices' => [
                    'default' => 'Default (Logo + Menú)',
                    'minimal' => 'Minimal (Solo Logo)',
                    'centered' => 'Centrado',
                    'transparent' => 'Transparente',
                ],
                'default_value' => 'default',
                'conditional_logic' => [[
                    ['field' => 'field_mostrar_header', 'operator' => '==', 'value' => '1']
                ]],
            ],
            [
                'key' => 'field_header_cta_text',
                'label' => 'Texto CTA Header',
                'name' => 'header_cta_text',
                'type' => 'text',
                'placeholder' => 'Ej: Contactar',
                'conditional_logic' => [[
                    ['field' => 'field_mostrar_header', 'operator' => '==', 'value' => '1']
                ]],
            ],
            [
                'key' => 'field_header_cta_url',
                'label' => 'URL CTA Header',
                'name' => 'header_cta_url',
                'type' => 'url',
                'placeholder' => 'https://',
                'conditional_logic' => [[
                    ['field' => 'field_mostrar_header', 'operator' => '==', 'value' => '1']
                ]],
            ],
            [
                'key' => 'field_mostrar_footer',
                'label' => 'Mostrar Footer',
                'name' => 'mostrar_footer',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
            ],
            [
                'key' => 'field_footer_style',
                'label' => 'Estilo del Footer',
                'name' => 'footer_style',
                'type' => 'select',
                'choices' => [
                    'default' => 'Simple (Copyright)',
                    'simple' => 'Con menú',
                    'columns' => 'Columnas',
                ],
                'default_value' => 'default',
                'conditional_logic' => [[
                    ['field' => 'field_mostrar_footer', 'operator' => '==', 'value' => '1']
                ]],
            ],
            [
                'key' => 'field_landing_color',
                'label' => 'Color Principal',
                'name' => 'landing_color',
                'type' => 'color_picker',
                'default_value' => '#3498db',
            ],
        ],
        'location' => [[[
            'param' => 'page_template',
            'operator' => '==',
            'value' => 'template-landing-basica.php',
        ]]],
    ]);
}