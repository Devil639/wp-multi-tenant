<?php
namespace MultiTenant;

class JSON_Loader {
   public function load_config($slug) {
    $default_path = get_template_directory() . "/configs/default.json";
    $tenant_path  = get_template_directory() . "/configs/{$slug}.json";

    $default_data = file_exists($default_path) ? json_decode(file_get_contents($default_path), true) : [];
    $tenant_data  = ($slug !== 'default' && file_exists($tenant_path)) ? json_decode(file_get_contents($tenant_path), true) : [];

    // Intelligent Merge: Tenant data overrides Default data
    $final_config = array_replace_recursive($default_data, $tenant_data);

    return $final_config ?: [];
}
}