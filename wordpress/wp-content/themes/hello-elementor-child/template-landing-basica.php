<?php
/**
 * Template Name: Landing Básica
 * Template Post Type: page
 * 
 * Página de aterrizaje básica con opciones personalizables
 */

if (!defined('ABSPATH')) exit;

// Obtener opciones de personalización
$header_style = get_field('header_style') ?: 'default';
$footer_style = get_field('footer_style') ?: 'default';
$show_header = get_field('mostrar_header') !== false ? get_field('mostrar_header') : true;
$show_footer = get_field('mostrar_footer') !== false ? get_field('mostrar_footer') : true;

// Añadir clases al body
add_filter('body_class', function($classes) use ($header_style, $footer_style) {
    $classes[] = 'landing-basica';
    $classes[] = 'header-' . esc_attr($header_style);
    $classes[] = 'footer-' . esc_attr($footer_style);
    return $classes;
});

get_header();
?>

<!-- Header Personalizable -->
<?php if ($show_header) : ?>
    <header class="landing-header landing-header-<?php echo esc_attr($header_style); ?>">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="site-logo">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-title">
                            <?php bloginfo('name'); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Menú - solo se muestra en algunos estilos -->
                <?php if (in_array($header_style, ['default', 'minimal'])) : ?>
                    <nav class="landing-nav">
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'primary',
                            'menu_class' => 'menu-simple',
                            'container' => false,
                            'fallback_cb' => false,
                        ]);
                        ?>
                    </nav>
                <?php endif; ?>

                <!-- CTA Header -->
                <?php if (get_field('header_cta_text') && get_field('header_cta_url')) : ?>
                    <div class="header-cta">
                        <a href="<?php echo esc_url(get_field('header_cta_url')); ?>" 
                           class="cta-button">
                            <?php echo esc_html(get_field('header_cta_text')); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
<?php endif; ?>

<!-- Contenido Principal -->
<main class="landing-content">
    <div class="container">
        <?php
        // Mostrar contenido de Elementor
        if (class_exists('\Elementor\Plugin')) {
            $elementor = \Elementor\Plugin::instance();
            echo $elementor->frontend->get_builder_content_for_display(get_the_ID());
        } else {
            // Fallback a contenido normal
            while (have_posts()) : the_post();
                the_content();
            endwhile;
        }
        ?>
    </div>
</main>

<!-- Footer Personalizable -->
<?php if ($show_footer) : ?>
    <footer class="landing-footer landing-footer-<?php echo esc_attr($footer_style); ?>">
        <div class="container">
            
            <?php if ($footer_style === 'simple') : ?>
                <!-- Footer Simple -->
                <div class="footer-simple">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.</p>
                    
                    <?php if (has_nav_menu('footer')) : ?>
                        <nav class="footer-nav">
                            <?php
                            wp_nav_menu([
                                'theme_location' => 'footer',
                                'menu_class' => 'footer-menu',
                                'container' => false,
                            ]);
                            ?>
                        </nav>
                    <?php endif; ?>
                </div>
            
            <?php elseif ($footer_style === 'columns') : ?>
                <!-- Footer con Columnas -->
                <div class="footer-columns">
                    <div class="footer-col">
                        <h3><?php bloginfo('name'); ?></h3>
                        <p><?php bloginfo('description'); ?></p>
                    </div>
                    
                    <div class="footer-col">
                        <h4>Enlaces Rápidos</h4>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'footer',
                            'menu_class' => 'footer-links',
                            'container' => false,
                        ]);
                        ?>
                    </div>
                    
                    <div class="footer-col">
                        <h4>Contacto</h4>
                        <?php if (get_option('company_email')) : ?>
                            <p>Email: <?php echo esc_html(get_option('company_email')); ?></p>
                        <?php endif; ?>
                        <?php if (get_option('company_phone')) : ?>
                            <p>Tel: <?php echo esc_html(get_option('company_phone')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
                </div>
            
            <?php else : ?>
                <!-- Footer Default -->
                <div class="footer-default">
                    <div class="footer-info">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - <?php bloginfo('description'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </footer>
<?php endif; ?>

<?php get_footer(); ?>