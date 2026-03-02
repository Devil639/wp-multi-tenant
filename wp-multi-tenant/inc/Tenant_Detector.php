<?php
namespace MultiTenant;

class Tenant_Detector {
    public function get_current_tenant() {
        // Query param detection: ?tenant=tenant1
        if (isset($_GET['tenant'])) {
            $t = sanitize_text_field($_GET['tenant']);
            setcookie('active_tenant', $t, time() + 86400, "/");
            return $t;
        }

        // Cookie detection
        if (isset($_COOKIE['active_tenant'])) {
            return sanitize_text_field($_COOKIE['active_tenant']);
        }

        return 'default';
    }
}