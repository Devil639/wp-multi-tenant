jQuery(document).ready(function($) {
    $('#t-select').on('change', function() {
        let tenant = $(this).val();

        $.post(t_data.ajaxurl, {
            action: 'switch_tenant',
            tenant: tenant,
            security: t_data.nonce
        }, function(res) {
            if(res.success) {
                let d = res.data;
                let root = document.documentElement;

                // 1. Color & Font Variables
                root.style.setProperty('--p', d.colors.primary);
                root.style.setProperty('--s', d.colors.secondary);
                root.style.setProperty('--t', d.colors.text);
                root.style.setProperty('--r', d.layout.border_radius);
                root.style.setProperty('--font', d.typography.font_family);

                // 2. Header & Container Classes (Clean & Switch)
                $('#site-header').attr('class', d.layout.header_style);
                $('#content-container').attr('class', 'container-' + d.layout.container_type);
                $('#layout-grid').attr('class', 'main-wrapper sidebar-' + d.layout.sidebar_position);

                // 3. Text & Images
                $('#tenant-name').text(d.tenant_name);
                $('#tenant-logo').attr('src', d.logo);
                $('#feature-msg').text(d.features.blog_enable ? 'Blog: Enabled' : 'Blog: Disabled');

                // 4. Dark Mode Switch
                if(d.features.dark_mode) $('body').addClass('dark-mode'); 
                else $('body').removeClass('dark-mode');
            }
        });
    });
});