<?php 
/**
 * Main Template File
 * Isme saari dynamic settings JSON config se aa rahi hain.
 */

$core = new \MultiTenant\Core();
$config = $core->config;

// Fallbacks taaki agar JSON mein key missing ho toh error na aaye
$layout   = $config['layout'] ?? [];
$features = $config['features'] ?? [];

wp_head(); 
?>

<body <?php body_class( !empty($features['dark_mode']) ? 'dark-mode' : '' ); ?>>

    <header id="site-header" class="<?php echo esc_attr($layout['header_style'] ?? 'header-1'); ?>">
        <div class="logo">
            <img id="tenant-logo" src="<?php echo esc_url($config['logo'] ?? ''); ?>" alt="Logo" height="40">
        </div>

        <div class="tenant-selector">
            <label>Switch View: </label>
            <select id="t-select">
                <?php 
                $tenants = ['default', 'tenant1', 'tenant2'];
                foreach($tenants as $t): 
                    $active = $_COOKIE['active_tenant'] ?? 'default';
                ?>
                    <option value="<?php echo $t; ?>" <?php selected($active, $t); ?>>
                        <?php echo ucfirst($t); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </header>

    <div id="content-container" class="container-<?php echo esc_attr($layout['container_type'] ?? 'boxed'); ?>">
        
        <div id="layout-grid" class="main-wrapper sidebar-<?php echo esc_attr($layout['sidebar_position'] ?? 'right'); ?>">
            
            <main class="content-area">
                <div class="card">
                    <h1 id="tenant-name"><?php echo esc_html($config['tenant_name'] ?? 'Welcome'); ?></h1>
                    
                    <?php if(!empty($features['blog_enable'])): ?>
                        <div class="feature-box">
                            <p><strong>Blog Feature:</strong> Currently enabled for this tenant.</p>
                        </div>
                    <?php endif; ?>

                    <button class="btn btn-primary">Action Button</button>
                </div>
            </main>

            <?php if(($layout['sidebar_position'] ?? 'none') !== 'none'): ?>
                <aside id="site-sidebar" class="sidebar">
                    <h3>Sidebar</h3>
                    <p>Ye sidebar configuration ke hisaab se move hota hai.</p>
                </aside>
            <?php endif; ?>

        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>