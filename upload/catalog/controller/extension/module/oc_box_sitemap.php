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
    
    private $languages = array();
    private $default_language = array();
    private $langmark_settings = null;
    private $langmark_multi_map = array();  // language_id => settings_multi
    
    
    /**
     * Generate sitemap via HTTP request (called from admin)
     */
    public function generate() {
        // Verify token
        $token = isset($this->request->get['token']) ? $this->request->get['token'] : '';
        $stored_token = $this->config->get('module_oc_box_sitemap_cron_token');
        
        if (empty($token) || empty($stored_token) || $token !== $stored_token) {
            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode(array('error' => 'Invalid token')));
            return;
        }
        
        try {
            $result = $this->generateSitemap();
            
            $json = array(
                'success' => true,
                'total_urls' => $result['total_urls'],
                'files_count' => $result['files_count'],
                'files' => $result['files'],
                'generation_time' => $result['generation_time']
            );
        } catch (Exception $e) {
            $json = array('error' => $e->getMessage());
        }
        
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
    
    
    /**
     * CLI cron entry point
     * Makes HTTP request to generate endpoint (ensures Langmark is loaded)
     */
    public function cron() {
        if (php_sapi_name() !== 'cli') {
            http_response_code(403);
            die('CLI access only');
        }
        
        $verbose = isset($this->request->get['verbose']);
        
        if ($verbose) {
            echo "[" . date('Y-m-d H:i:s') . "] Loading settings...\n";
        }
        
        // Load settings (not loaded in CLI)
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "setting WHERE store_id = '0'");
        foreach ($query->rows as $setting) {
            if (!$setting['serialized']) {
                $this->config->set($setting['key'], $setting['value']);
            } else {
                $this->config->set($setting['key'], json_decode($setting['value'], true));
            }
        }
        
        // Get token
        $token = $this->config->get('module_oc_box_sitemap_cron_token');
        if (empty($token)) {
            if ($verbose) {
                echo "[" . date('Y-m-d H:i:s') . "] ERROR: Cron token not configured\n";
            }
            exit(1);
        }
        
        // Build URL to generate endpoint
        $generate_url = HTTPS_SERVER . 'index.php?route=extension/module/oc_box_sitemap/generate&token=' . $token;
        
        if ($verbose) {
            echo "[" . date('Y-m-d H:i:s') . "] Calling: " . $generate_url . "\n";
        }
        
        // Make HTTP request (this ensures Langmark and SEO are properly loaded!)
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 600,
                'ignore_errors' => true
            ),
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false
            )
        ));
        
        $response = @file_get_contents($generate_url, false, $context);
        
        if ($response === false) {
            // Try curl
            if (function_exists('curl_init')) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $generate_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 600);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                $response = curl_exec($ch);
                $curl_error = curl_error($ch);
                curl_close($ch);
                
                if ($response === false) {
                    if ($verbose) {
                        echo "[" . date('Y-m-d H:i:s') . "] ERROR: HTTP request failed: " . $curl_error . "\n";
                    }
                    exit(1);
                }
            } else {
                if ($verbose) {
                    echo "[" . date('Y-m-d H:i:s') . "] ERROR: Cannot make HTTP request\n";
                }
                exit(1);
            }
        }
        
        $result = json_decode($response, true);
        
        if (!$result) {
            if ($verbose) {
                echo "[" . date('Y-m-d H:i:s') . "] ERROR: Invalid response: " . substr($response, 0, 200) . "\n";
            }
            exit(1);
        }
        
        if (isset($result['error'])) {
            if ($verbose) {
                echo "[" . date('Y-m-d H:i:s') . "] ERROR: " . $result['error'] . "\n";
            }
            exit(1);
        }
        
        if ($verbose) {
            echo "[" . date('Y-m-d H:i:s') . "] Done!\n";
            echo "  URLs: " . $result['total_urls'] . "\n";
            echo "  Files: " . $result['files_count'] . "\n";
            echo "  Time: " . $result['generation_time'] . "s\n";
        }
        
        exit(0);
    }
    
    
    /**
     * Main sitemap generation
     */
    protected function generateSitemap() {
        $start_time = microtime(true);
        $total_urls = 0;
        
        // Init languages
        $this->initLanguages();
        
        // hreflang only makes sense with Langmark (different URLs per language)
        // Without Langmark all languages have same URL - hreflang is useless
        $hreflang = $this->config->get('module_oc_box_sitemap_hreflang_status');
        if (empty($this->langmark_settings)) {
            $hreflang = false;
        }
        
        // Build XML
        $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $output .= '<!-- OcBox Sitemap | https://ocbox.com.ua | ' . date('Y-m-d H:i:s') . ' -->' . "\n";
        $output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        if ($hreflang) {
            $output .= ' xmlns:xhtml="http://www.w3.org/1999/xhtml"';
        }
        $output .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        
        // Home
        if ($this->config->get('module_oc_box_sitemap_home_status')) {
            $output .= $this->generateHomeUrls($hreflang);
            $total_urls++;
        }
        
        // Categories
        if ($this->config->get('module_oc_box_sitemap_category_status')) {
            $result = $this->generateCategoryUrls($hreflang);
            $output .= $result['xml'];
            $total_urls += $result['count'];
        }
        
        // Products
        if ($this->config->get('module_oc_box_sitemap_product_status')) {
            $result = $this->generateProductUrls($hreflang);
            $output .= $result['xml'];
            $total_urls += $result['count'];
        }
        
        // Manufacturers
        if ($this->config->get('module_oc_box_sitemap_manufacturer_status')) {
            $result = $this->generateManufacturerUrls($hreflang);
            $output .= $result['xml'];
            $total_urls += $result['count'];
        }
        
        // Information pages
        if ($this->config->get('module_oc_box_sitemap_information_status')) {
            $result = $this->generateInformationUrls($hreflang);
            $output .= $result['xml'];
            $total_urls += $result['count'];
        }
        
        $output .= '</urlset>';
        
        // Save
        $filepath = DIR_APPLICATION . '../sitemap.xml';
        file_put_contents($filepath, $output);
        
        return array(
            'total_urls' => $total_urls,
            'files_count' => 1,
            'files' => array('sitemap.xml'),
            'generation_time' => round(microtime(true) - $start_time, 2)
        );
    }
    
    
    /**
     * Init languages array with Langmark support
     */
    protected function initLanguages() {
        $store_id = (int)$this->config->get('config_store_id');
        
        // Try to load Langmark settings
        $this->langmark_settings = $this->config->get('asc_langmark_' . $store_id);
        
        // Build language list from Langmark if available
        if (!empty($this->langmark_settings['multi'])) {
            $this->initLanguagesFromLangmark();
        } else {
            $this->initLanguagesFromOpenCart();
        }
    }
    
    
    /**
     * Init languages from Langmark settings
     */
    protected function initLanguagesFromLangmark() {
        $this->load->model('localisation/language');
        $oc_languages = $this->model_localisation_language->getLanguages();
        
        // Index by language_id
        $languages_by_id = array();
        foreach ($oc_languages as $lang) {
            if ($lang['status']) {
                $languages_by_id[$lang['language_id']] = $lang;
            }
        }
        
        $default_code = $this->config->get('config_language');
        
        foreach ($this->langmark_settings['multi'] as $name => $settings_multi) {
            $language_id = $settings_multi['language_id'];
            
            // Skip if language not active in OpenCart
            if (!isset($languages_by_id[$language_id])) {
                continue;
            }
            
            // Skip if not enabled in hreflang switcher
            if (!isset($settings_multi['hreflang_switcher']) || !$settings_multi['hreflang_switcher']) {
                // Still add to map but not to languages list for hreflang
            }
            
            $oc_lang = $languages_by_id[$language_id];
            
            $lang = array(
                'language_id' => $language_id,
                'code' => $oc_lang['code'],
                'name' => $name,
                'prefix' => isset($settings_multi['prefix']) ? $settings_multi['prefix'] : '',
                'settings_multi' => $settings_multi
            );
            
            // Store in map for switchLanguage
            $this->langmark_multi_map[$language_id] = $settings_multi;
            
            if ($oc_lang['code'] == $default_code) {
                $this->default_language = $lang;
            }
            
            $this->languages[] = $lang;
        }
        
        // Ensure default language is first
        if (!empty($this->default_language)) {
            // Remove default from list if exists
            foreach ($this->languages as $key => $lang) {
                if ($lang['language_id'] == $this->default_language['language_id']) {
                    unset($this->languages[$key]);
                    break;
                }
            }
            // Add to beginning
            array_unshift($this->languages, $this->default_language);
        }
    }
    
    
    /**
     * Init languages from standard OpenCart
     */
    protected function initLanguagesFromOpenCart() {
        $this->load->model('localisation/language');
        $results = $this->model_localisation_language->getLanguages();
        
        $default_code = $this->config->get('config_language');
        
        foreach ($results as $result) {
            if ($result['status']) {
                $lang = array(
                    'language_id' => $result['language_id'],
                    'code' => $result['code'],
                    'name' => $result['name'],
                    'prefix' => '',
                    'settings_multi' => null
                );
                
                if ($result['code'] == $default_code) {
                    $this->default_language = $lang;
                } else {
                    $this->languages[] = $lang;
                }
            }
        }
        
        // Default language first
        if (!empty($this->default_language)) {
            array_unshift($this->languages, $this->default_language);
        }
    }
    
    
    /**
     * Switch language context (with Langmark support)
     */
    protected function switchLanguage($language_id, $code) {
        // Set Langmark multi settings if available
        if (isset($this->langmark_multi_map[$language_id])) {
            $this->registry->set('langmark_multi', $this->langmark_multi_map[$language_id]);
        }
        
        // Standard OpenCart language switch
        $this->config->set('config_language_id', $language_id);
        $this->config->set('config_language', $code);
        $this->session->data['language'] = $code;
    }
    
    
    /**
     * Generate home URL
     */
    protected function generateHomeUrls($hreflang) {
        $xml = '  <url>' . "\n";
        
        // Default language loc
        $this->switchLanguage($this->default_language['language_id'], $this->default_language['code']);
        $xml .= '    <loc>' . htmlspecialchars($this->url->link('common/home'), ENT_XML1) . '</loc>' . "\n";
        $xml .= '    <changefreq>daily</changefreq>' . "\n";
        $xml .= '    <priority>1.0</priority>' . "\n";
        
        // Hreflang
        if ($hreflang) {
            foreach ($this->languages as $lang) {
                $this->switchLanguage($lang['language_id'], $lang['code']);
                $link = $this->url->link('common/home');
                $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang['code'] . '" href="' . htmlspecialchars($link, ENT_XML1) . '"/>' . "\n";
            }
        }
        
        $xml .= '  </url>' . "\n";
        
        return $xml;
    }
    
    
    /**
     * Generate category URLs
     */
    protected function generateCategoryUrls($hreflang) {
        $xml = '';
        $count = 0;
        
        $priority = $this->config->get('module_oc_box_sitemap_category_priority') ?: '0.7';
        $changefreq = $this->config->get('module_oc_box_sitemap_category_changefreq') ?: 'weekly';
        
        $categories = $this->getCategories();
        
        foreach ($categories as $category) {
            $path = $this->getCategoryPath($category['category_id']);
            
            $xml .= '  <url>' . "\n";
            
            // Default language
            $this->switchLanguage($this->default_language['language_id'], $this->default_language['code']);
            $loc = $this->url->link('product/category', 'path=' . $path);
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . date('Y-m-d', strtotime($category['date_modified'])) . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $priority . '</priority>' . "\n";
            
            // Hreflang
            if ($hreflang) {
                foreach ($this->languages as $lang) {
                    $this->switchLanguage($lang['language_id'], $lang['code']);
                    $link = $this->url->link('product/category', 'path=' . $path);
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang['code'] . '" href="' . htmlspecialchars($link, ENT_XML1) . '"/>' . "\n";
                }
            }
            
            $xml .= '  </url>' . "\n";
            $count++;
        }
        
        return array('xml' => $xml, 'count' => $count);
    }
    
    
    /**
     * Generate product URLs
     */
    protected function generateProductUrls($hreflang) {
        $xml = '';
        $count = 0;
        
        $priority = $this->config->get('module_oc_box_sitemap_product_priority') ?: '0.8';
        $changefreq = $this->config->get('module_oc_box_sitemap_product_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_product_images');
        
        $this->load->model('tool/image');
        $products = $this->getProducts();
        
        foreach ($products as $product) {
            $xml .= '  <url>' . "\n";
            
            // Default language
            $this->switchLanguage($this->default_language['language_id'], $this->default_language['code']);
            $loc = $this->url->link('product/product', 'product_id=' . $product['product_id']);
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . date('Y-m-d', strtotime($product['date_modified'])) . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $priority . '</priority>' . "\n";
            
            // Image
            if ($include_images && $product['image']) {
                $image_url = $this->model_tool_image->resize($product['image'], 500, 500);
                $xml .= '    <image:image>' . "\n";
                $xml .= '      <image:loc>' . htmlspecialchars($image_url, ENT_XML1) . '</image:loc>' . "\n";
                if (!empty($product['name'])) {
                    $xml .= '      <image:title>' . htmlspecialchars($product['name'], ENT_XML1) . '</image:title>' . "\n";
                }
                $xml .= '    </image:image>' . "\n";
            }
            
            // Hreflang
            if ($hreflang) {
                foreach ($this->languages as $lang) {
                    $this->switchLanguage($lang['language_id'], $lang['code']);
                    $link = $this->url->link('product/product', 'product_id=' . $product['product_id']);
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang['code'] . '" href="' . htmlspecialchars($link, ENT_XML1) . '"/>' . "\n";
                }
            }
            
            $xml .= '  </url>' . "\n";
            $count++;
        }
        
        return array('xml' => $xml, 'count' => $count);
    }
    
    
    /**
     * Generate manufacturer URLs
     */
    protected function generateManufacturerUrls($hreflang) {
        $xml = '';
        $count = 0;
        
        $priority = $this->config->get('module_oc_box_sitemap_manufacturer_priority') ?: '0.6';
        $changefreq = $this->config->get('module_oc_box_sitemap_manufacturer_changefreq') ?: 'weekly';
        
        $manufacturers = $this->getManufacturers();
        
        foreach ($manufacturers as $manufacturer) {
            $xml .= '  <url>' . "\n";
            
            // Default language
            $this->switchLanguage($this->default_language['language_id'], $this->default_language['code']);
            $loc = $this->url->link('product/manufacturer/info', 'manufacturer_id=' . $manufacturer['manufacturer_id']);
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>' . "\n";
            $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $priority . '</priority>' . "\n";
            
            // Hreflang
            if ($hreflang) {
                foreach ($this->languages as $lang) {
                    $this->switchLanguage($lang['language_id'], $lang['code']);
                    $link = $this->url->link('product/manufacturer/info', 'manufacturer_id=' . $manufacturer['manufacturer_id']);
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang['code'] . '" href="' . htmlspecialchars($link, ENT_XML1) . '"/>' . "\n";
                }
            }
            
            $xml .= '  </url>' . "\n";
            $count++;
        }
        
        return array('xml' => $xml, 'count' => $count);
    }
    
    
    /**
     * Generate information URLs
     */
    protected function generateInformationUrls($hreflang) {
        $xml = '';
        $count = 0;
        
        $priority = $this->config->get('module_oc_box_sitemap_information_priority') ?: '0.5';
        $changefreq = $this->config->get('module_oc_box_sitemap_information_changefreq') ?: 'monthly';
        
        $informations = $this->getInformations();
        
        foreach ($informations as $info) {
            $xml .= '  <url>' . "\n";
            
            // Default language
            $this->switchLanguage($this->default_language['language_id'], $this->default_language['code']);
            $loc = $this->url->link('information/information', 'information_id=' . $info['information_id']);
            $xml .= '    <loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>' . "\n";
            $xml .= '    <changefreq>' . $changefreq . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $priority . '</priority>' . "\n";
            
            // Hreflang
            if ($hreflang) {
                foreach ($this->languages as $lang) {
                    $this->switchLanguage($lang['language_id'], $lang['code']);
                    $link = $this->url->link('information/information', 'information_id=' . $info['information_id']);
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $lang['code'] . '" href="' . htmlspecialchars($link, ENT_XML1) . '"/>' . "\n";
                }
            }
            
            $xml .= '  </url>' . "\n";
            $count++;
        }
        
        return array('xml' => $xml, 'count' => $count);
    }
    
    
    // ==================== DATA QUERIES ====================
    
    protected function getCategories() {
        $query = $this->db->query("
            SELECT c.category_id, c.date_modified
            FROM " . DB_PREFIX . "category c
            LEFT JOIN " . DB_PREFIX . "category_to_store c2s ON (c.category_id = c2s.category_id)
            WHERE c.status = '1'
            AND c2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        return $query->rows;
    }
    
    
    protected function getCategoryPath($category_id) {
        $path = $category_id;
        
        $query = $this->db->query("
            SELECT parent_id FROM " . DB_PREFIX . "category 
            WHERE category_id = '" . (int)$category_id . "'
        ");
        
        if ($query->num_rows && $query->row['parent_id']) {
            $path = $this->getCategoryPath($query->row['parent_id']) . '_' . $path;
        }
        
        return $path;
    }
    
    
    protected function getProducts() {
        $query = $this->db->query("
            SELECT p.product_id, p.image, p.date_modified, pd.name
            FROM " . DB_PREFIX . "product p
            LEFT JOIN " . DB_PREFIX . "product_description pd ON (p.product_id = pd.product_id)
            LEFT JOIN " . DB_PREFIX . "product_to_store p2s ON (p.product_id = p2s.product_id)
            WHERE p.status = '1'
            AND p.date_available <= NOW()
            AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            AND pd.language_id = '" . (int)$this->config->get('config_language_id') . "'
            GROUP BY p.product_id
        ");
        return $query->rows;
    }
    
    
    protected function getManufacturers() {
        $query = $this->db->query("
            SELECT m.manufacturer_id
            FROM " . DB_PREFIX . "manufacturer m
            LEFT JOIN " . DB_PREFIX . "manufacturer_to_store m2s ON (m.manufacturer_id = m2s.manufacturer_id)
            WHERE m2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        return $query->rows;
    }
    
    
    protected function getInformations() {
        $query = $this->db->query("
            SELECT i.information_id
            FROM " . DB_PREFIX . "information i
            LEFT JOIN " . DB_PREFIX . "information_to_store i2s ON (i.information_id = i2s.information_id)
            WHERE i.status = '1'
            AND i2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        return $query->rows;
    }
    
    
    // ==================== SERVE SITEMAP ====================
    
    public function index() {
        $this->serveSitemap('sitemap.xml');
    }
    
    
    protected function serveSitemap($filename) {
        $filepath = DIR_APPLICATION . '../' . $filename;
        
        if (file_exists($filepath)) {
            while (ob_get_level()) {
                ob_end_clean();
            }
            header('Content-Type: application/xml; charset=utf-8');
            readfile($filepath);
            exit;
        }
        
        header('HTTP/1.1 404 Not Found');
        echo 'Sitemap not found. Generate it from admin panel.';
        exit;
    }
}
