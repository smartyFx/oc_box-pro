<?php
/**
 * OcBox Sitemap
 *
 * @package    OcBox Sitemap
 * @author     OcBox Team
 * @copyright  Copyright (c) 2025-2026, ocbox.com.ua
 * @license    OcBox Commercial License
 * @link       https://ocbox.com.ua
 * @link       https://opencartforum.com/profile/28634-ocbox/
 * @version    1.0.3
 */
class ControllerExtensionModuleOcBoxSitemap extends Controller {
    
    private $error = array();
    
    
    public function index() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $this->document->setTitle($this->language->get('heading_title'));
        
        // Version-aware token (2.3 = token, 3.x = user_token)
        if (version_compare(VERSION, '3.0.0.0', '>=')) {
            $token_param = 'user_token=' . $this->session->data['user_token'];
            $token_value = $this->session->data['user_token'];
        } else {
            $token_param = 'token=' . $this->session->data['token'];
            $token_value = $this->session->data['token'];
        }
        
        $this->document->addStyle('view/stylesheet/oc_box_sitemap/oc_box_sitemap.css');
        $this->document->addScript('view/javascript/oc_box_sitemap/oc_box_sitemap.js');
        
        $this->load->model('setting/setting');
        $this->load->model('extension/module/oc_box_sitemap');
        
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('module_oc_box_sitemap', $this->request->post);
            
            $this->session->data['success'] = $this->language->get('text_success');
            
            $this->response->redirect($this->url->link('extension/module/oc_box_sitemap', $token_param, true));
        }
        
        
        $data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
        
        
        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];
            unset($this->session->data['success']);
        } else {
            $data['success'] = '';
        }
        
        
        $data['breadcrumbs'] = array();
        
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', $token_param, true)
        );
        
        // Extension list URL (2.3 = extension/extension, 3.x = marketplace/extension)
        if (version_compare(VERSION, '3.0.0.0', '>=')) {
            $extension_url = $this->url->link('marketplace/extension', $token_param . '&type=module', true);
        } else {
            $extension_url = $this->url->link('extension/extension', $token_param . '&type=module', true);
        }
        
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_extension'),
            'href' => $extension_url
        );
        
        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/module/oc_box_sitemap', $token_param, true)
        );
        
        
        $data['action'] = $this->url->link('extension/module/oc_box_sitemap', $token_param, true);
        $data['cancel'] = $extension_url;
        $data['generate'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/generate', $token_param, true));
        $data['generate_step'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/generateStep', $token_param, true));
        $data['warmup'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/warmup', $token_param, true));
        $data['cron_status_url'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/cronStatus', $token_param, true));
        $data['cron_install_url'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/cronInstall', $token_param, true));
        $data['cron_remove_url'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/cronRemove', $token_param, true));
        $data['cron_run_url'] = str_replace('&amp;', '&', $this->url->link('extension/module/oc_box_sitemap/cronRunNow', $token_param, true));
        
        
        $settings = array(
            'module_oc_box_sitemap_status',
            'module_oc_box_sitemap_image_width',
            'module_oc_box_sitemap_image_height',
            'module_oc_box_sitemap_product_status',
            'module_oc_box_sitemap_product_priority',
            'module_oc_box_sitemap_product_changefreq',
            'module_oc_box_sitemap_product_images',
            'module_oc_box_sitemap_category_status',
            'module_oc_box_sitemap_category_priority',
            'module_oc_box_sitemap_category_changefreq',
            'module_oc_box_sitemap_category_images',
            'module_oc_box_sitemap_information_status',
            'module_oc_box_sitemap_information_priority',
            'module_oc_box_sitemap_information_changefreq',
            'module_oc_box_sitemap_manufacturer_status',
            'module_oc_box_sitemap_manufacturer_priority',
            'module_oc_box_sitemap_manufacturer_changefreq',
            'module_oc_box_sitemap_manufacturer_images',
            'module_oc_box_sitemap_home_status',
            'module_oc_box_sitemap_home_priority',
            'module_oc_box_sitemap_home_changefreq',
            'module_oc_box_sitemap_blog_status',
            'module_oc_box_sitemap_blog_priority',
            'module_oc_box_sitemap_blog_changefreq',
            'module_oc_box_sitemap_blog_images',
            'module_oc_box_sitemap_hreflang_status',
            'module_oc_box_sitemap_hreflang_default',
            'module_oc_box_sitemap_max_urls',
            'module_oc_box_sitemap_exclude_products',
            'module_oc_box_sitemap_exclude_categories',
            'module_oc_box_sitemap_exclude_informations',
            'module_oc_box_sitemap_exclude_manufacturers',
            
            'module_oc_box_sitemap_cron_token',
            'module_oc_box_sitemap_cron_schedule',
            'module_oc_box_sitemap_cron_generate',
            'module_oc_box_sitemap_cron_audit',
            'module_oc_box_sitemap_cron_ping',
            'module_oc_box_sitemap_ping_google',
            'module_oc_box_sitemap_ping_bing',
            'module_oc_box_sitemap_indexnow_key',
            
            'module_oc_box_sitemap_cron_warmup',
        );
        
        
        $defaults = array(
            'module_oc_box_sitemap_status' => 0,
            'module_oc_box_sitemap_image_width' => 0,
            'module_oc_box_sitemap_image_height' => 0,
            'module_oc_box_sitemap_home_status' => 1,
            'module_oc_box_sitemap_home_priority' => '1.0',
            'module_oc_box_sitemap_home_changefreq' => 'daily',
            'module_oc_box_sitemap_product_status' => 1,
            'module_oc_box_sitemap_product_priority' => '0.8',
            'module_oc_box_sitemap_product_changefreq' => 'weekly',
            'module_oc_box_sitemap_product_images' => 1,
            'module_oc_box_sitemap_category_status' => 1,
            'module_oc_box_sitemap_category_priority' => '0.7',
            'module_oc_box_sitemap_category_changefreq' => 'weekly',
            'module_oc_box_sitemap_category_images' => 1,
            'module_oc_box_sitemap_information_status' => 1,
            'module_oc_box_sitemap_information_priority' => '0.5',
            'module_oc_box_sitemap_information_changefreq' => 'monthly',
            'module_oc_box_sitemap_manufacturer_status' => 1,
            'module_oc_box_sitemap_manufacturer_priority' => '0.6',
            'module_oc_box_sitemap_manufacturer_changefreq' => 'weekly',
            'module_oc_box_sitemap_manufacturer_images' => 1,
            'module_oc_box_sitemap_blog_status' => 1,
            'module_oc_box_sitemap_blog_priority' => '0.7',
            'module_oc_box_sitemap_blog_changefreq' => 'weekly',
            'module_oc_box_sitemap_blog_images' => 1,
            'module_oc_box_sitemap_hreflang_status' => 0,
            'module_oc_box_sitemap_hreflang_default' => '',
            'module_oc_box_sitemap_max_urls' => 50000,
            'module_oc_box_sitemap_exclude_products' => array(),
            'module_oc_box_sitemap_exclude_categories' => array(),
            'module_oc_box_sitemap_exclude_informations' => array(),
            'module_oc_box_sitemap_exclude_manufacturers' => array(),
            
            'module_oc_box_sitemap_cron_token' => '',
            'module_oc_box_sitemap_cron_schedule' => '0 3 * * *',
            'module_oc_box_sitemap_cron_generate' => 1,
            'module_oc_box_sitemap_cron_audit' => 1,
            'module_oc_box_sitemap_cron_ping' => 1,
            'module_oc_box_sitemap_ping_google' => 1,
            'module_oc_box_sitemap_ping_bing' => 1,
            'module_oc_box_sitemap_indexnow_key' => '',
            
            'module_oc_box_sitemap_cron_warmup' => 0,
        );
        
        foreach ($settings as $setting) {
            if (isset($this->request->post[$setting])) {
                $data[$setting] = $this->request->post[$setting];
            } elseif ($this->config->get($setting) !== null) {
                $data[$setting] = $this->config->get($setting);
            } else {
                $data[$setting] = isset($defaults[$setting]) ? $defaults[$setting] : '';
            }
        }
        
        
        $data['changefreqs'] = array(
            'always'  => $this->language->get('text_always'),
            'hourly'  => $this->language->get('text_hourly'),
            'daily'   => $this->language->get('text_daily'),
            'weekly'  => $this->language->get('text_weekly'),
            'monthly' => $this->language->get('text_monthly'),
            'yearly'  => $this->language->get('text_yearly'),
            'never'   => $this->language->get('text_never'),
        );
        
        
        $data['priorities'] = array();
        for ($i = 0; $i <= 10; $i++) {
            $data['priorities'][] = number_format($i / 10, 1);
        }
        
        
        $this->load->model('localisation/language');
        $data['languages'] = $this->model_localisation_language->getLanguages();
        
        
        $data['sitemap_stats'] = $this->model_extension_module_oc_box_sitemap->getStats();
        
        
        $data['sitemap_url'] = HTTPS_CATALOG . 'sitemap.xml';
        $data['sitemap_route_url'] = HTTPS_CATALOG . 'index.php?route=extension/module/oc_box_sitemap';
        $data['store_url'] = HTTPS_CATALOG;
        
        
        $data['user_token'] = $token_value;
        
        
        $data['heading_title'] = $this->language->get('heading_title');
        $data['text_edit'] = $this->language->get('text_edit');
        $data['text_enabled'] = $this->language->get('text_enabled');
        $data['text_disabled'] = $this->language->get('text_disabled');
        $data['text_yes'] = $this->language->get('text_yes');
        $data['text_no'] = $this->language->get('text_no');
        $data['text_open'] = $this->language->get('text_open');
        $data['text_total_urls'] = $this->language->get('text_total_urls');
        $data['text_sitemap_files'] = $this->language->get('text_sitemap_files');
        $data['text_sitemap_static'] = $this->language->get('text_sitemap_static');
        $data['text_sitemap_dynamic'] = $this->language->get('text_sitemap_dynamic');
        $data['text_file'] = $this->language->get('text_file');
        $data['text_route'] = $this->language->get('text_route');
        $data['text_entity'] = $this->language->get('text_entity');
        $data['text_extra'] = $this->language->get('text_extra');
        
        
        $data['tab_general'] = $this->language->get('tab_general');
        $data['tab_entities'] = $this->language->get('tab_entities');
        $data['tab_home'] = $this->language->get('tab_home');
        $data['tab_products'] = $this->language->get('tab_products');
        $data['tab_categories'] = $this->language->get('tab_categories');
        $data['tab_information'] = $this->language->get('tab_information');
        $data['tab_manufacturers'] = $this->language->get('tab_manufacturers');
        $data['tab_blog'] = $this->language->get('tab_blog');
        $data['tab_hreflang'] = $this->language->get('tab_hreflang');
        $data['tab_cron'] = $this->language->get('tab_cron');
        $data['tab_help'] = $this->language->get('tab_help');
        
        $data['text_help_title'] = $this->language->get('text_help_title');
        $data['text_help_quickstart'] = $this->language->get('text_help_quickstart');
        $data['text_help_step1'] = $this->language->get('text_help_step1');
        $data['text_help_step2'] = $this->language->get('text_help_step2');
        $data['text_help_step3'] = $this->language->get('text_help_step3');
        $data['text_help_step4'] = $this->language->get('text_help_step4');
        $data['text_help_features'] = $this->language->get('text_help_features');
        $data['text_help_feature_cron'] = $this->language->get('text_help_feature_cron');
        $data['text_help_feature_cron_desc'] = $this->language->get('text_help_feature_cron_desc');
        $data['text_help_feature_chunks'] = $this->language->get('text_help_feature_chunks');
        $data['text_help_feature_chunks_desc'] = $this->language->get('text_help_feature_chunks_desc');
        $data['text_help_feature_hreflang'] = $this->language->get('text_help_feature_hreflang');
        $data['text_help_feature_hreflang_desc'] = $this->language->get('text_help_feature_hreflang_desc');
        $data['text_help_feature_images'] = $this->language->get('text_help_feature_images');
        $data['text_help_feature_images_desc'] = $this->language->get('text_help_feature_images_desc');
        $data['text_help_feature_seo'] = $this->language->get('text_help_feature_seo');
        $data['text_help_feature_seo_desc'] = $this->language->get('text_help_feature_seo_desc');
        $data['text_help_urls'] = $this->language->get('text_help_urls');
        $data['text_help_static_file'] = $this->language->get('text_help_static_file');
        $data['text_help_dynamic_route'] = $this->language->get('text_help_dynamic_route');
        $data['text_help_urls_hint'] = $this->language->get('text_help_urls_hint');
        $data['text_about'] = $this->language->get('text_about');
        $data['text_support'] = $this->language->get('text_support');
        $data['text_support_desc'] = $this->language->get('text_support_desc');
        
        // FAQ
        $data['text_faq_title'] = $this->language->get('text_faq_title');
        $data['text_faq_q1'] = $this->language->get('text_faq_q1');
        $data['text_faq_a1'] = $this->language->get('text_faq_a1');
        $data['text_faq_q2'] = $this->language->get('text_faq_q2');
        $data['text_faq_a2'] = $this->language->get('text_faq_a2');
        $data['text_faq_q3'] = $this->language->get('text_faq_q3');
        $data['text_faq_a3'] = $this->language->get('text_faq_a3');
        $data['text_faq_q4'] = $this->language->get('text_faq_q4');
        $data['text_faq_a4'] = $this->language->get('text_faq_a4');
        $data['text_faq_q5'] = $this->language->get('text_faq_q5');
        $data['text_faq_a5'] = $this->language->get('text_faq_a5');
        
        
        $data['entry_status'] = $this->language->get('entry_status');
        $data['entry_priority'] = $this->language->get('entry_priority');
        $data['entry_changefreq'] = $this->language->get('entry_changefreq');
        $data['entry_images'] = $this->language->get('entry_images');
        $data['entry_image_width'] = $this->language->get('entry_image_width');
        $data['entry_image_height'] = $this->language->get('entry_image_height');
        $data['entry_hreflang_status'] = $this->language->get('entry_hreflang_status');
        $data['entry_hreflang_default'] = $this->language->get('entry_hreflang_default');
        $data['entry_max_urls'] = $this->language->get('entry_max_urls');
        $data['entry_sitemap_url'] = $this->language->get('entry_sitemap_url');
        $data['entry_exclude_products'] = $this->language->get('entry_exclude_products');
        $data['entry_exclude_categories'] = $this->language->get('entry_exclude_categories');
        $data['entry_exclude_informations'] = $this->language->get('entry_exclude_informations');
        $data['entry_exclude_manufacturers'] = $this->language->get('entry_exclude_manufacturers');
        
        
        $data['help_priority'] = $this->language->get('help_priority');
        $data['help_changefreq'] = $this->language->get('help_changefreq');
        $data['help_images'] = $this->language->get('help_images');
        $data['help_image_size'] = $this->language->get('help_image_size');
        $data['help_hreflang'] = $this->language->get('help_hreflang');
        $data['help_hreflang_default'] = $this->language->get('help_hreflang_default');
        $data['help_max_urls'] = $this->language->get('help_max_urls');
        
        
        $data['button_save'] = $this->language->get('button_save');
        $data['button_cancel'] = $this->language->get('button_cancel');
        $data['button_generate'] = $this->language->get('button_generate');
        $data['button_warmup'] = $this->language->get('button_warmup');
        
        
        $data['text_total_urls'] = $this->language->get('text_total_urls');
        $data['text_last_generated'] = $this->language->get('text_last_generated');
        $data['text_sitemap_files'] = $this->language->get('text_sitemap_files');
        $data['text_never'] = $this->language->get('text_never_generated');
        
        
        $data['text_seo_engine'] = $this->language->get('text_seo_engine');
        $data['text_seo_languages'] = $this->language->get('text_seo_languages');
        $data['text_supported_languages'] = $this->language->get('text_supported_languages');
        $data['text_seolang_detected'] = $this->language->get('text_seolang_detected');
        $data['text_seolang_detected_desc'] = $this->language->get('text_seolang_detected_desc');
        $data['text_seopro_detected'] = $this->language->get('text_seopro_detected');
        $data['text_seopro_detected_desc'] = $this->language->get('text_seopro_detected_desc');
        $data['text_exclude_coming_soon'] = $this->language->get('text_exclude_coming_soon');
        
        
        $data['text_home_info'] = $this->language->get('text_home_info');
        $data['text_blog_detected'] = $this->language->get('text_blog_detected');
        $data['text_platform'] = $this->language->get('text_platform');
        $data['text_blog_status'] = $this->language->get('text_blog_status');
        $data['text_blog_available'] = $this->language->get('text_blog_available');
        $data['text_blog_not_available'] = $this->language->get('text_blog_not_available');
        
        
        $data['tab_cron'] = $this->language->get('tab_cron');
        $data['text_cron_constructor'] = $this->language->get('text_cron_constructor');
        $data['text_cron_token'] = $this->language->get('text_cron_token');
        $data['text_generate_token'] = $this->language->get('text_generate_token');
        $data['text_cron_command'] = $this->language->get('text_cron_command');
        $data['text_copy'] = $this->language->get('text_copy');
        $data['text_cron_help'] = $this->language->get('text_cron_help');
        $data['text_cron_instruction_title'] = $this->language->get('text_cron_instruction_title');
        $data['text_cron_instruction_desc'] = $this->language->get('text_cron_instruction_desc');
        $data['text_cron_add_label'] = $this->language->get('text_cron_add_label');
        $data['text_cron_remove_label'] = $this->language->get('text_cron_remove_label');
        $data['text_cron_manage'] = $this->language->get('text_cron_manage');
        $data['text_cron_add'] = $this->language->get('text_cron_add');
        $data['text_cron_remove'] = $this->language->get('text_cron_remove');
        $data['text_cron_remove_confirm'] = $this->language->get('text_cron_remove_confirm');
        $data['text_copied'] = $this->language->get('text_copied');
        $data['text_loading'] = $this->language->get('text_loading');
        $data['text_generating'] = $this->language->get('text_generating');
        $data['text_step_init'] = $this->language->get('text_step_init');
        $data['text_step_home'] = $this->language->get('text_step_home');
        $data['text_step_products'] = $this->language->get('text_step_products');
        $data['text_step_categories'] = $this->language->get('text_step_categories');
        $data['text_step_information'] = $this->language->get('text_step_information');
        $data['text_step_manufacturers'] = $this->language->get('text_step_manufacturers');
        $data['text_step_blog'] = $this->language->get('text_step_blog');
        $data['text_no_sitemap'] = $this->language->get('text_no_sitemap');
        $data['text_click_generate'] = $this->language->get('text_click_generate');
        $data['text_cron_add_instruction'] = $this->language->get('text_cron_add_instruction');
        $data['text_cron_remove_instruction'] = $this->language->get('text_cron_remove_instruction');
        $data['text_cron_schedule'] = $this->language->get('text_cron_schedule');
        $data['text_schedule_daily'] = $this->language->get('text_schedule_daily');
        $data['text_schedule_weekly'] = $this->language->get('text_schedule_weekly');
        $data['text_schedule_6hours'] = $this->language->get('text_schedule_6hours');
        $data['text_schedule_12hours'] = $this->language->get('text_schedule_12hours');
        $data['text_schedule_custom'] = $this->language->get('text_schedule_custom');
        $data['text_sunday'] = $this->language->get('text_sunday');
        $data['text_cron_actions'] = $this->language->get('text_cron_actions');
        $data['text_cron_generate'] = $this->language->get('text_cron_generate');
        $data['text_cron_audit'] = $this->language->get('text_cron_audit');
        $data['text_cron_ping'] = $this->language->get('text_cron_ping');
        $data['text_ping_settings'] = $this->language->get('text_ping_settings');
        $data['text_indexnow_placeholder'] = $this->language->get('text_indexnow_placeholder');
        $data['text_indexnow_help'] = $this->language->get('text_indexnow_help');
        
        
        $data['text_cron_warmup'] = $this->language->get('text_cron_warmup');
        $data['text_warmup_help'] = $this->language->get('text_warmup_help');
        
        
        $data['text_cron_status'] = $this->language->get('text_cron_status');
        $data['text_exec_status'] = $this->language->get('text_exec_status');
        $data['text_cron_installed'] = $this->language->get('text_cron_installed');
        $data['text_last_run'] = $this->language->get('text_last_run');
        $data['text_cron_run_now'] = $this->language->get('text_cron_run_now');
        $data['text_refresh'] = $this->language->get('text_refresh');
        $data['text_available'] = $this->language->get('text_available');
        $data['text_not_available'] = $this->language->get('text_not_available');
        $data['text_installed'] = $this->language->get('text_installed');
        $data['text_not_installed'] = $this->language->get('text_not_installed');
        $data['text_never'] = $this->language->get('text_never');
        
        
        $php_binary = $this->findPhpCli();
        $data['php_path'] = $php_binary;
        $data['cron_path'] = str_replace('/admin', '', DIR_APPLICATION) . 'cli/oc_box_sitemap.php';
        
        $popup_width = (int)$this->config->get('theme_default_image_popup_width');
        $popup_height = (int)$this->config->get('theme_default_image_popup_height');
        if (!$popup_width) {
            $popup_width = (int)$this->config->get('theme_default_image_product_width');
        }
        if (!$popup_height) {
            $popup_height = (int)$this->config->get('theme_default_image_product_height');
        }
        if (!$popup_width) {
            $popup_width = 800;
        }
        if (!$popup_height) {
            $popup_height = 800;
        }
        $data['placeholder_image_width'] = $popup_width;
        $data['placeholder_image_height'] = $popup_height;
        
        $token = isset($data['module_oc_box_sitemap_cron_token']) ? $data['module_oc_box_sitemap_cron_token'] : '';
        $schedule = isset($data['module_oc_box_sitemap_cron_schedule']) ? $data['module_oc_box_sitemap_cron_schedule'] : '0 3 * * *';
        $data['cron_command'] = $schedule . ' ' . $php_binary . ' ' . $data['cron_path'] . ' --action=all --token=' . $token . ' > /dev/null 2>&1';
        $data['cron_add_command'] = "(crontab -l 2>/dev/null | grep -v 'oc_box_sitemap'; echo '" . $data['cron_command'] . "') | crontab -";
        $data['cron_remove_command'] = "crontab -l 2>/dev/null | grep -v 'oc_box_sitemap' | crontab -";
        
        
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
        
        // Version-aware view (2.3 = .tpl, 3.x = .twig)
        if (version_compare(VERSION, '3.0.0.0', '>=')) {
            $this->response->setOutput($this->load->view('extension/module/oc_box_sitemap', $data));
        } else {
            $this->response->setOutput($this->load->view('extension/module/oc_box_sitemap.tpl', $data));
        }
    }
    
    
    public function generate() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $json = array();
        
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            $json['error'] = $this->language->get('error_permission');
        } else {
            // Get or generate token
            $token = $this->config->get('module_oc_box_sitemap_cron_token');
            
            if (empty($token)) {
                // Generate token if not exists (PHP 5.6 compatible)
                $token = md5(uniqid(mt_rand(), true) . microtime(true));
                $this->load->model('setting/setting');
                $this->model_setting_setting->editSettingValue('module_oc_box_sitemap', 'module_oc_box_sitemap_cron_token', $token);
            }
            
            // Build catalog URL for generation
            // Remove /admin/ from current URL to get catalog URL
            $catalog_url = preg_replace('#/admin/?$#', '/', HTTPS_SERVER);
            $generate_url = $catalog_url . 'index.php?route=extension/module/oc_box_sitemap/generate&token=' . $token;
            
            try {
                // Make HTTP request to catalog endpoint
                $context = stream_context_create(array(
                    'http' => array(
                        'method' => 'GET',
                        'timeout' => 300, // 5 minutes timeout for large sitemaps
                        'ignore_errors' => true
                    ),
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false
                    )
                ));
                
                $response = @file_get_contents($generate_url, false, $context);
                
                if ($response === false) {
                    // Try with curl if file_get_contents fails
                    if (function_exists('curl_init')) {
                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL, $generate_url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 300);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                        $response = curl_exec($ch);
                        $curl_error = curl_error($ch);
                        curl_close($ch);
                        
                        if ($response === false) {
                            throw new Exception('HTTP request failed: ' . $curl_error);
                        }
                    } else {
                        throw new Exception('Cannot make HTTP request. Enable allow_url_fopen or curl.');
                    }
                }
                
                $result = json_decode($response, true);
                
                if (!$result) {
                    throw new Exception('Invalid response from catalog: ' . substr($response, 0, 200));
                }
                
                if (isset($result['error'])) {
                    throw new Exception($result['error']);
                }
                
                $json['success'] = sprintf(
                    $this->language->get('text_generate_success'),
                    $result['total_urls'],
                    $result['files_count']
                );
                $json['stats'] = $result;
                
            } catch (Exception $e) {
                $json['error'] = $e->getMessage();
            }
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function warmup() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $json = array();
        
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            $json['error'] = $this->language->get('error_permission');
        } else {
            $this->load->model('extension/module/oc_box_sitemap');
            
            try {
                $result = $this->model_extension_module_oc_box_sitemap->warmupImageCache();
                
                $json['success'] = sprintf(
                    $this->language->get('text_warmup_success'),
                    $result['cached'],
                    $result['total']
                );
                $json['stats'] = $result;
            } catch (Exception $e) {
                $json['error'] = $e->getMessage();
            }
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function autocompleteProduct() {
        $json = array();
        
        if (!$this->user->hasPermission('access', 'extension/module/oc_box_sitemap')) {
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        if (isset($this->request->get['filter_name']) || isset($this->request->get['filter_model'])) {
            $this->load->model('catalog/product');
            
            $filter_data = array(
                'filter_name'  => isset($this->request->get['filter_name']) ? $this->request->get['filter_name'] : '',
                'filter_model' => isset($this->request->get['filter_model']) ? $this->request->get['filter_model'] : '',
                'start'        => 0,
                'limit'        => 5
            );
            
            $products = $this->model_catalog_product->getProducts($filter_data);
            
            foreach ($products as $product) {
                $json[] = array(
                    'product_id' => $product['product_id'],
                    'name'       => strip_tags(html_entity_decode($product['name'], ENT_QUOTES, 'UTF-8')),
                    'model'      => $product['model']
                );
            }
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function autocompleteCategory() {
        $json = array();
        
        if (!$this->user->hasPermission('access', 'extension/module/oc_box_sitemap')) {
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        if (isset($this->request->get['filter_name'])) {
            $this->load->model('catalog/category');
            
            $filter_data = array(
                'filter_name' => $this->request->get['filter_name'],
                'start'       => 0,
                'limit'       => 5
            );
            
            $categories = $this->model_catalog_category->getCategories($filter_data);
            
            foreach ($categories as $category) {
                $json[] = array(
                    'category_id' => $category['category_id'],
                    'name'        => strip_tags(html_entity_decode($category['name'], ENT_QUOTES, 'UTF-8'))
                );
            }
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        
        return !$this->error;
    }
    
    
    public function install() {
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            return;
        }
        
        $this->load->model('extension/module/oc_box_sitemap');
        $this->model_extension_module_oc_box_sitemap->install();
    }
    
    
    public function uninstall() {
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            return;
        }
        
        $this->load->model('extension/module/oc_box_sitemap');
        $this->model_extension_module_oc_box_sitemap->uninstall();
    }
    
    
    public function cronStatus() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $json = array(
            'exec_available' => false,
            'cron_installed' => false,
            'cron_entries' => array(),
            'last_run' => null,
            'error' => ''
        );
        
        
        if (function_exists('exec') && !in_array('exec', array_map('trim', explode(',', ini_get('disable_functions'))))) {
            $json['exec_available'] = true;
            
            
            $output = array();
            $return_var = 0;
            
            // Use timeout to prevent hanging
            @exec('timeout 5 crontab -l 2>/dev/null || crontab -l 2>/dev/null', $output, $return_var);
            
            $cron_file = DIR_APPLICATION . '../cli/oc_box_sitemap.php';
            
            foreach ($output as $line) {
                if (strpos($line, 'oc_box_sitemap') !== false || strpos($line, 'cli/oc_box_sitemap.php') !== false) {
                    $json['cron_installed'] = true;
                    $json['cron_entries'][] = $line;
                }
            }
            
            
            $last_run_file = DIR_APPLICATION . '../cron/sitemap/.last_run';
            if (file_exists($last_run_file)) {
                $json['last_run'] = date('Y-m-d H:i:s', filemtime($last_run_file));
            }
        } else {
            $json['error'] = $this->language->get('error_exec_disabled');
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function cronInstall() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $json = array('success' => false, 'error' => '');
        
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            $json['error'] = $this->language->get('error_permission');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        if (!function_exists('exec') || in_array('exec', array_map('trim', explode(',', ini_get('disable_functions'))))) {
            $json['error'] = $this->language->get('error_exec_disabled');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        $schedule = $this->config->get('module_oc_box_sitemap_cron_schedule');
        if (empty($schedule)) {
            $schedule = '0 3 * * *';
        }
        
        $token = $this->config->get('module_oc_box_sitemap_cron_token');
        $php_path = $this->findPhpCli();
        $cron_file = DIR_APPLICATION . '../cli/oc_box_sitemap.php';
        
        if (!$token) {
            $json['error'] = $this->language->get('error_cron_token_empty');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        if (!file_exists($cron_file)) {
            $json['error'] = $this->language->get('error_cron_file_not_found');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        $cron_line = $schedule . ' ' . $php_path . ' ' . $cron_file . ' --action=all --token=' . $token . ' > /dev/null 2>&1 # oc_box_sitemap';
        
        $output = array();
        exec('crontab -l 2>&1', $output);
        
        $new_crontab = array();
        foreach ($output as $line) {
            if (strpos($line, 'no crontab') !== false) {
                continue;
            }
            if (strpos($line, 'oc_box_sitemap') === false && strpos($line, 'cli/oc_box_sitemap.php') === false) {
                $new_crontab[] = $line;
            }
        }
        
        $new_crontab[] = $cron_line;
        
        $temp_file = tempnam(sys_get_temp_dir(), 'cron');
        if (!$temp_file || file_put_contents($temp_file, implode("\n", $new_crontab) . "\n") === false) {
            $json['error'] = $this->language->get('error_cron_install_failed');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        $output2 = array();
        $return_var = 0;
        exec('crontab ' . escapeshellarg($temp_file) . ' 2>&1', $output2, $return_var);
        @unlink($temp_file);
        
        if ($return_var === 0) {
            $json['success'] = true;
            $json['message'] = $this->language->get('text_cron_installed');
        } else {
            $json['error'] = $this->language->get('error_cron_install_failed');
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function cronRemove() {
        $this->load->language('extension/module/oc_box_sitemap');
        
        $json = array('success' => false, 'error' => '');
        
        if (!$this->user->hasPermission('modify', 'extension/module/oc_box_sitemap')) {
            $json['error'] = $this->language->get('error_permission');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        if (!function_exists('exec') || in_array('exec', array_map('trim', explode(',', ini_get('disable_functions'))))) {
            $json['error'] = $this->language->get('error_exec_disabled');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        $cron_file = DIR_APPLICATION . '../cli/oc_box_sitemap.php';
        
        
        $output = array();
        @exec('crontab -l 2>/dev/null', $output);
        
        
        $new_crontab = array();
        $found = false;
        foreach ($output as $line) {
            if (strpos($line, 'oc_box_sitemap') === false && strpos($line, $cron_file) === false) {
                $new_crontab[] = $line;
            } else {
                $found = true;
            }
        }
        
        if (!$found) {
            $json['error'] = $this->language->get('error_cron_not_found');
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($json));
            return;
        }
        
        
        $temp_file = tempnam(sys_get_temp_dir(), 'cron');
        file_put_contents($temp_file, implode("\n", $new_crontab) . "\n");
        
        $return_var = 0;
        @exec('crontab ' . escapeshellarg($temp_file) . ' 2>&1', $output, $return_var);
        unlink($temp_file);
        
        if ($return_var === 0) {
            $json['success'] = true;
            $json['message'] = $this->language->get('text_cron_removed');
        } else {
            $json['error'] = $this->language->get('error_cron_remove_failed');
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    public function cronRunNow() {
        // Just call the same generate method - single source of truth
        $this->generate();
    }
    
    /**
     * Find PHP CLI binary path (not php-fpm)
     * 
     * @return string Path to php CLI or 'php' as fallback
     */
    protected function findPhpCli() {
        // First try PHP_BINDIR - same version as web server
        $php_bindir = PHP_BINDIR . '/php';
        if (is_executable($php_bindir)) {
            return $php_bindir;
        }
        
        // Try php-cli variant
        $php_cli = PHP_BINDIR . '/php-cli';
        if (is_executable($php_cli)) {
            return $php_cli;
        }
        
        // Try common CLI paths
        $possible_paths = array(
            '/opt/php82/bin/php',
            '/opt/php81/bin/php',
            '/opt/php80/bin/php',
            '/opt/php74/bin/php',
            '/opt/php73/bin/php',
            '/opt/php82/bin/php-cli',
            '/opt/php81/bin/php-cli',
            '/opt/php80/bin/php-cli',
            '/opt/php74/bin/php-cli',
            '/opt/php73/bin/php-cli',
            '/usr/bin/php8.2',
            '/usr/bin/php8.1',
            '/usr/bin/php8.0',
            '/usr/bin/php7.4',
            '/usr/bin/php7.3',
            '/usr/local/bin/php',
            '/usr/bin/php',
        );
        
        foreach ($possible_paths as $path) {
            if (is_executable($path)) {
                return $path;
            }
        }
        
        // Try `which php`
        $which_output = array();
        @exec('which php 2>/dev/null', $which_output);
        if (!empty($which_output[0]) && is_executable($which_output[0])) {
            return $which_output[0];
        }
        
        // Fallback
        return 'php';
    }
}
