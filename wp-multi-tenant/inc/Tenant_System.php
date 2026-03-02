<?php
namespace MultiTenant;

/**
 * Main Tenant System Class
 * Ye class saara JSON loading aur Dynamic updates handle karti hai.
 */
class Tenant_System
{

    public $config;

    public function __construct()
    {
        // Tenant detect karke config load karo
        $this->load_tenant_config();

        // WP Hooks aur Actions
        add_action('wp_enqueue_scripts', [$this, 'load_assets']);
        add_action('wp_head', [$this, 'inject_css_vars']);
        add_filter('pre_get_document_title', [$this, 'dynamic_seo_title']);

        // AJAX Handlers
        add_action('wp_ajax_switch_tenant', [$this, 'handle_tenant_switch']);
        add_action('wp_ajax_nopriv_switch_tenant', [$this, 'handle_tenant_switch']);
    }

    /**
     * JSON load karne ka logic with caching
     */
    private function load_tenant_config()
    {
        $tenant = isset($_COOKIE['active_tenant']) ? sanitize_text_field($_COOKIE['active_tenant']) : 'default';
        $cache_key = 'tenant_cache_' . $tenant;

        // Try getting from cache first (Requirement F)
        $this->config = get_transient($cache_key);

        if (false === $this->config) {
            $path = get_template_directory() . "/configs/{$tenant}.json";
            $default_path = get_template_directory() . "/configs/default.json";

            $default_data = file_exists($default_path) ? json_decode(file_get_contents($default_path), true) : [];
            $tenant_data = file_exists($path) ? json_decode(file_get_contents($path), true) : [];

            // Intelligent Merging (Requirement I)
            $this->config = array_replace_recursive($default_data, (array) $tenant_data);

            // Save to transient for 1 hour
            set_transient($cache_key, $this->config, HOUR_IN_SECONDS);
        }
    }

    public function load_assets()
    {
        wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css', [], time());

        // Dynamic Google Fonts load ho raha hai
        $font = $this->config['typography']['font_family'] ?? 'Arial';
        $font_url = "https://fonts.googleapis.com/css2?family=" . str_replace(' ', '+', $font) . ":wght@400;700&display=swap";
        wp_enqueue_style('tenant-font', $font_url);

        wp_enqueue_script('switcher-js', get_template_directory_uri() . '/assets/js/switcher.js', ['jquery'], time(), true);

        wp_localize_script('switcher-js', 't_data', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('t_nonce')
        ]);
    }

    public function inject_css_vars()
    {
        $c = $this->config['colors'] ?? [];
        $r = $this->config['layout']['border_radius'] ?? '4px';
        $f = $this->config['typography']['font_family'] ?? 'Arial';

        echo "<style id='dynamic-tenant-css'>
            :root {
                --p: " . esc_attr($c['primary'] ?? '#000') . ";
                --s: " . esc_attr($c['secondary'] ?? '#ccc') . ";
                --t: " . esc_attr($c['text'] ?? '#333') . ";
                --r: " . esc_attr($r) . ";
                --font-family: '" . esc_attr($f) . "', sans-serif;
            }
            body { font-family: var(--font-family); }
        </style>";
    }

    public function dynamic_seo_title($title)
    {
        $suffix = $this->config['seo']['title_suffix'] ?? ' | MultiTenant';
        return ($this->config['tenant_name'] ?? 'WP Site') . $suffix;
    }

    public function handle_tenant_switch()
    {
        check_ajax_referer('t_nonce', 'security');

        $t = sanitize_text_field($_POST['tenant']);
        setcookie('active_tenant', $t, time() + (86400 * 30), "/"); // 30 days

        // Clear old cache
        delete_transient('tenant_cache_' . $t);

        // Return fresh config for JS update
        $path = get_template_directory() . "/configs/{$t}.json";
        $data = file_exists($path) ? json_decode(file_get_contents($path), true) : [];

        wp_send_json_success($data);
    }
}