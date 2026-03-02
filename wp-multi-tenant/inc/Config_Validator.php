<?php
namespace MultiTenant;

class Config_Validator {
    public function validate_and_merge($data) {
        // Simple Validation: Agar data empty hai toh default config uthao
        if (empty($data) || !isset($data['tenant_name'])) {
            $default_path = get_template_directory() . "/configs/default.json";
            return json_decode(file_get_contents($default_path), true);
        }

        // Color Validation (Assignment requirement)
        if (isset($data['colors'])) {
            foreach ($data['colors'] as $key => $hex) {
                if (!$this->is_valid_hex($hex)) {
                    $data['colors'][$key] = '#000000'; // Fallback to black
                }
            }
        }
        return $data;
    }

    private function is_valid_hex($color) {
        return preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $color);
    }
}