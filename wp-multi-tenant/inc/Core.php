<?php
namespace MultiTenant;

/**
 * Core Engine
 * Sabhi components (Styles, SEO, Assets) ko yahan se control kiya gaya hai.
 */
class Core {
    public $config;

    public function __construct() {
        // Init logic
        $this->load_configs();

        // WordPress Hooks
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_head', [$this, 'render_styles'], 10);
        add_action('wp_head', [$this, 'render_seo'], 1);
        add_filter('pre_get_document_title', [$this, 'update_page_title']);

        // AJAX Switcher Hooks
        add_action('wp_ajax_switch_tenant', [$this, 'handle_ajax_switch']);
        add_action('wp_ajax_nopriv_switch_tenant', [$this, 'handle_ajax_switch']);
    }

    public function load_configs() {
        $slug = $_COOKIE['active_tenant'] ?? 'default';
        $cache_key = 'tenant_cfg_' . $slug;

        // Try to get data from cache (Performance)
        $this->config = get_transient($cache_key);
        if ($this->config) return;

        // Load Files
        $dir = get_template_directory() . '/configs/';
        $default = json_decode(@file_get_contents($dir . 'default.json'), true) ?: [];
        $tenant  = json_decode(@file_get_contents($dir . "{$slug}.json"), true) ?: [];

        // Merge Global + Tenant Overrides
        $this->config = array_replace_recursive($default, $tenant);

        // Cache for 1 hour
        set_transient($cache_key, $this->config, HOUR_IN_SECONDS);
    }

    public function enqueue_assets() {
        // Main CSS with dynamic versioning to prevent caching issues
        wp_enqueue_style('theme-style', get_template_directory_uri() . '/assets/css/main.css', [], time());
        
        // Google Fonts dynamically loaded from JSON
        $font = $this->config['typography']['font_family'] ?? 'Roboto';
        $font_url = "https://fonts.googleapis.com/css2?family=" . str_replace(' ', '+', $font) . ":wght@400;700&display=swap";
        wp_enqueue_style('tenant-font', $font_url);

        // JS Switcher
        wp_enqueue_script('tenant-js', get_template_directory_uri() . '/assets/js/switcher.js', ['jquery'], time(), true);
        wp_localize_script('tenant-js', 't_data', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('t_nonce')
        ]);
    }

    public function render_styles() {
        $c = $this->config['colors'] ?? [];
        $l = $this->config['layout'] ?? [];
        $t = $this->config['typography'] ?? [];
        
        ?>
        <style id="tenant-dynamic-css">
            :root {
                --p: <?php echo esc_attr($c['primary'] ?? '#444'); ?>;
                --s: <?php echo esc_attr($c['secondary'] ?? '#eee'); ?>;
                --t: <?php echo esc_attr($c['text'] ?? '#222'); ?>;
                --r: <?php echo esc_attr($l['border_radius'] ?? '4px'); ?>;
                --font-main: '<?php echo esc_attr($t['font_family'] ?? 'Arial'); ?>', sans-serif;
            }
        </style>
        <?php
    }

    public function render_seo() {
        if (!empty($this->config['seo']['favicon'])) {
            echo '<link rel="icon" href="' . esc_url($this->config['seo']['favicon']) . '">';
        }
    }

    public function update_page_title($title) {
        $suffix = $this->config['seo']['title_suffix'] ?? ' | Multi-Tenant';
        return ($this->config['tenant_name'] ?? 'Site') . $suffix;
    }

    public function handle_ajax_switch() {
        check_ajax_referer('t_nonce', 'security');
        
        $tenant = sanitize_text_field($_POST['tenant']);
        setcookie('active_tenant', $tenant, time() + (86400 * 30), "/");
        
        // Flush cache on switch
        delete_transient('tenant_cfg_' . $tenant);

        // Send fresh data back to JS
        $dir = get_template_directory() . '/configs/';
        $default = json_decode(@file_get_contents($dir . 'default.json'), true) ?: [];
        $tenant_data = json_decode(@file_get_contents($dir . "{$tenant}.json"), true) ?: [];
        
        wp_send_json_success(array_replace_recursive($default, $tenant_data));
    }
}