<?php
namespace MultiTenant;

/**
 * Layout Loader
 * Header, Footer aur Body classes switch karne ke liye.
 */
class Layout_Loader
{

    private $config;

    public function __construct($config)
    {
        $this->config = $config;
    }

    /**
     * Dynamic Header Render
     */
    public function render_header()
    {
        $style = $this->config['layout']['header_style'] ?? 'header-1';
        $logo = $this->config['logo'] ?? '';
        ?>

        <header class="site-header <?php echo esc_attr($style); ?>">
            <div class="logo">
                <img id="site-logo" src="<?php echo esc_url($logo); ?>" alt="Logo">
            </div>

            <nav class="main-navigation">
                <?php
                // Simple conditional navigation based on header style
                switch ($style) {
                    case 'header-2':
                        echo '<ul><li>Centered Menu</li></ul>';
                        break;
                    case 'header-3':
                        echo '<div class="burger-icon">☰ Burger Menu</div>';
                        break;
                    default:
                        echo '<ul><li>Home</li><li>About</li><li>Contact</li></ul>';
                }
                ?>
            </nav>

            <?php $this->render_tenant_switcher(); ?>
        </header>

        <?php
    }

    /**
     * Dropdown Switcher (Requirement D)
     */
    private function render_tenant_switcher()
    {
        $active = $_COOKIE['active_tenant'] ?? 'default';
        $tenants = [
            'default' => 'Default Theme',
            'tenant1' => 'Tech Corp (Blue)',
            'tenant2' => 'Cyber Night (Dark)'
        ];
        ?>
        <div class="switcher-box">
            <select id="t-select" class="tenant-dropdown">
                <?php foreach ($tenants as $val => $label): ?>
                    <option value="<?php echo $val; ?>" <?php selected($active, $val); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }

    /**
     * Get Dynamic Classes for Body Tag
     */
    public function get_body_class()
    {
        $l = $this->config['layout'] ?? [];
        $f = $this->config['features'] ?? [];

        $classes = [
            'container-' . ($l['container_type'] ?? 'full-width'),
            'sidebar-' . ($l['sidebar_position'] ?? 'none')
        ];

        if (!empty($f['dark_mode'])) {
            $classes[] = 'dark-mode';
        }

        return implode(' ', array_map('esc_attr', $classes));
    }
}