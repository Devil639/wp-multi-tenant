<?php
namespace MultiTenant;

/**
 * Style Generator
 * Saara design logic CSS variables ke through handle hota hai.
 */
class Style_Generator {
    
    private $config;

    public function __construct($config) {
        // Direct assignment, logic inject_vars mein handle karenge
        $this->config = $config;
        add_action('wp_head', [$this, 'apply_tenant_styles'], 20);
    }

    public function apply_tenant_styles() {
        // Short variables for easy access
        $colors   = $this->config['colors']   ?? [];
        $layout   = $this->config['layout']   ?? [];
        $features = $this->config['features'] ?? [];

        // Dark mode check
        $bg_color = (!empty($features['dark_mode'])) ? '#1a1a1a' : '#ffffff';

        ?>
        <style id="tenant-css-vars">
            :root {
                /* Branding Colors */
                --p: <?php echo esc_attr($colors['primary']   ?? '#4CAF50'); ?>;
                --s: <?php echo esc_attr($colors['secondary'] ?? '#f4f4f4'); ?>;
                --t: <?php echo esc_attr($colors['text']      ?? '#333333'); ?>;
                
                /* Layout Props */
                --r: <?php echo esc_attr($layout['border_radius'] ?? '4px'); ?>;
            }

            body {
                background-color: <?php echo $bg_color; ?>;
                color: var(--t);
                transition: background 0.3s ease;
            }
        </style>
        <?php
    }
}