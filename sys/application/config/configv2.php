<?php
if(!function_exists('sys_app_config_configv2')) {
    function sys_app_config_configv2()
    {
        $configs = [
            'BASE_URL'=>'/sys',
            'SESSION_CACHE_EXPIRE'=>60,
			'PHP_AUTH_USER'=>'0918431567',
			'PHP_AUTH_PW'=>'mk123456',
        ];
        $custom = [];
        return ['config' => $configs, 'custom' => $custom];
    }
}
return sys_app_config_configv2();