<?php
/**
 * OcBox Sitemap Core Model
 * 
 * Main sitemap generation logic. Used by both admin and catalog.
 *
 * @package    OcBox Sitemap
 * @author     OcBox Team
 * @copyright  Copyright (c) 2025-2026, ocbox.com.ua
 * @license    OcBox Commercial License
 * @link       https://ocbox.com.ua
 * @link       https://opencartforum.com/profile/28634-ocbox/
 * @version    1.0.3
 */

class ModelExtensionModuleOcBoxSitemapCore extends Model {
    
    
    public function install() {
        
        $sitemap_dir = DIR_CATALOG . '../sitemap/';
        if (!is_dir($sitemap_dir)) {
            @mkdir($sitemap_dir, 0755, true);
        }
    }
    
    
    public function uninstall() {
        // Delete all module settings
        $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `code` = 'module_oc_box_sitemap'");
    }
    
    
    public function getStats() {
        $stats = array(
            'total_urls'     => 0,
            'last_generated' => null,
            'files'          => array(),
            'files_count'    => 0,
            'is_ocstore'     => $this->isOcStore(),
            'has_blog'       => $this->hasBlog(),
            'seo_engine'     => array(
                'type'      => 'standard',
                'name'      => 'Standard OpenCart',
                'languages' => array()
            )
        );
        
        
        $sitemap_dir = DIR_CATALOG . '../';
        $files = glob($sitemap_dir . 'sitemap*.xml');
        
        if ($files) {
            foreach ($files as $file) {
                $stats['files'][] = array(
                    'name' => basename($file),
                    'size' => filesize($file),
                    'modified' => date('Y-m-d H:i:s', filemtime($file))
                );
                
                
                $content = file_get_contents($file);
                $stats['total_urls'] += substr_count($content, '<url>');
                
                
                $modified = filemtime($file);
                if (!$stats['last_generated'] || $modified > strtotime($stats['last_generated'])) {
                    $stats['last_generated'] = date('Y-m-d H:i:s', $modified);
                }
            }
            $stats['files_count'] = count($files);
        }
        
        
        $engine = $this->detectSeoEngine();
        $stats['seo_engine']['type'] = $engine;
        
        switch ($engine) {
            case 'seolang':
                $stats['seo_engine']['name'] = 'SEOLang (Langmark)';
                $configs = $this->getSeolangLanguageConfigs();
                foreach ($configs as $lang_id => $config) {
                    $stats['seo_engine']['languages'][] = array(
                        'language_id' => $lang_id,
                        'code'        => $config['code'],
                        'hreflang'    => $config['hreflang'],
                        'base_url'    => $config['base_url'],
                        'is_default'  => $config['is_default']
                    );
                }
                break;
                
            case 'seopro':
                $stats['seo_engine']['name'] = 'ocStore SEO Pro';
                
                $this->load->model('localisation/language');
                $languages = $this->model_localisation_language->getLanguages();
                $default_lang_id = (int)$this->config->get('config_language_id');
                
                foreach ($languages as $lang) {
                    if ($lang['status']) {
                        $prefix = ($lang['language_id'] == $default_lang_id) ? '' : substr($lang['code'], 0, 2) . '/';
                        $stats['seo_engine']['languages'][] = array(
                            'language_id' => $lang['language_id'],
                            'code'        => $lang['code'],
                            'hreflang'    => $this->getHreflangCode($lang['code']),
                            'base_url'    => HTTPS_CATALOG . $prefix,
                            'is_default'  => ($lang['language_id'] == $default_lang_id)
                        );
                    }
                }
                break;
                
            default:
                $stats['seo_engine']['name'] = 'Standard OpenCart';
                break;
        }
        
        return $stats;
    }
    
    
    /**
     * URL generator callback (set by controller)
     */
    protected $url_generator = null;
    
    
    /**
     * Set URL generator callback
     */
    public function setUrlGenerator($callback) {
        $this->url_generator = $callback;
    }
    
    
    public function generateSitemap($url_generator = null) {
        // Store URL generator if provided
        if ($url_generator) {
            $this->url_generator = $url_generator;
        }
        
        $start_time = microtime(true);
        
        $total_urls = 0;
        $files = array();
        $max_urls = (int)$this->config->get('module_oc_box_sitemap_max_urls') ?: 50000;
        
        
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        $hreflang_default = $this->config->get('module_oc_box_sitemap_hreflang_default');
        
        
        $urls = array();
        
        
        if ($this->config->get('module_oc_box_sitemap_home_status')) {
            $home_urls = $this->getHomeUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $home_urls);
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_product_status')) {
            $product_urls = $this->getProductUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $product_urls);
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_category_status')) {
            $category_urls = $this->getCategoryUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $category_urls);
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_information_status')) {
            $information_urls = $this->getInformationUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $information_urls);
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_manufacturer_status')) {
            $manufacturer_urls = $this->getManufacturerUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $manufacturer_urls);
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_blog_status') && $this->hasBlog()) {
            $blog_urls = $this->getBlogUrls($languages, $hreflang_status);
            $urls = array_merge($urls, $blog_urls);
        }
        
        $total_urls = count($urls);
        
        
        if ($total_urls > $max_urls) {
            $chunks = array_chunk($urls, $max_urls);
            $files_count = count($chunks);
            
            foreach ($chunks as $index => $chunk) {
                $filename = 'sitemap-' . ($index + 1) . '.xml';
                $this->writeSitemapFile($filename, $chunk, $hreflang_status, $hreflang_default);
                $files[] = $filename;
            }
            
            
            $this->writeSitemapIndex($files);
        } else {
            
            $this->writeSitemapFile('sitemap.xml', $urls, $hreflang_status, $hreflang_default);
            $files[] = 'sitemap.xml';
            $files_count = 1;
        }
        
        $generation_time = microtime(true) - $start_time;
        
        return array(
            'total_urls'      => $total_urls,
            'files_count'     => $files_count,
            'files'           => $files,
            'generation_time' => round($generation_time, 2)
        );
    }
    
    
    protected function getTempFile() {
        return DIR_CACHE . 'sitemap_temp_' . md5(DIR_APPLICATION) . '.json';
    }
    
    
    protected function saveTempData($data) {
        file_put_contents($this->getTempFile(), json_encode($data));
    }
    
    
    protected function loadTempData() {
        $file = $this->getTempFile();
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            return $data ? $data : array('urls' => array());
        }
        return array('urls' => array());
    }
    
    
    protected function clearTempData() {
        $file = $this->getTempFile();
        if (file_exists($file)) {
            unlink($file);
        }
    }
    
    
    public function getCounts() {
        $counts = array(
            'products' => 0,
            'categories' => 0,
            'information' => 0,
            'manufacturers' => 0,
            'blog' => 0,
            'total' => 0
        );
        
        if ($this->config->get('module_oc_box_sitemap_product_status')) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "product WHERE status = 1");
            $counts['products'] = (int)$query->row['total'];
        }
        
        if ($this->config->get('module_oc_box_sitemap_category_status')) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "category WHERE status = 1");
            $counts['categories'] = (int)$query->row['total'];
        }
        
        if ($this->config->get('module_oc_box_sitemap_information_status')) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "information WHERE status = 1");
            $counts['information'] = (int)$query->row['total'];
        }
        
        if ($this->config->get('module_oc_box_sitemap_manufacturer_status')) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "manufacturer");
            $counts['manufacturers'] = (int)$query->row['total'];
        }
        
        if ($this->config->get('module_oc_box_sitemap_blog_status') && $this->hasBlog()) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "blog_article WHERE status = 1");
            $counts['blog'] = (int)$query->row['total'];
        }
        
        $counts['total'] = 1 + $counts['products'] + $counts['categories'] + $counts['information'] + $counts['manufacturers'] + $counts['blog'];
        
        $this->clearTempData();
        $this->saveTempData(array('urls' => array(), 'start_time' => microtime(true)));
        
        return $counts;
    }
    
    
    public function generateStepHome() {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        if ($this->config->get('module_oc_box_sitemap_home_status')) {
            $urls = $this->getHomeUrls($languages, $hreflang_status);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array('count' => count($urls));
    }
    
    
    public function generateStepProducts($offset = 0, $limit = 500) {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        $total = 0;
        
        if ($this->config->get('module_oc_box_sitemap_product_status')) {
            $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "product WHERE status = 1");
            $total = (int)$query->row['total'];
            
            $urls = $this->getProductUrlsBatch($languages, $hreflang_status, $offset, $limit);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array(
            'count' => count($urls),
            'processed' => $offset + count($urls),
            'total' => $total
        );
    }
    
    
    protected function getProductUrlsBatch($languages, $hreflang_status, $offset = 0, $limit = 500) {
        $urls = array();
        
        $priority = $this->config->get('module_oc_box_sitemap_product_priority') ?: '0.8';
        $changefreq = $this->config->get('module_oc_box_sitemap_product_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_product_images');
        
        $exclude_products = $this->config->get('module_oc_box_sitemap_exclude_products');
        if (!is_array($exclude_products)) {
            $exclude_products = array();
        }
        
        $sql = "SELECT p.product_id, p.image, p.date_modified, p.date_added,
                       (SELECT GROUP_CONCAT(pi.image SEPARATOR '|||') 
                        FROM `" . DB_PREFIX . "product_image` pi 
                        WHERE pi.product_id = p.product_id 
                        ORDER BY pi.sort_order LIMIT 10) as images
                FROM " . DB_PREFIX . "product p
                LEFT JOIN " . DB_PREFIX . "product_to_store p2s ON (p.product_id = p2s.product_id)
                WHERE p.status = 1 
                AND p.date_available <= NOW()
                AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "'";
        
        if ($exclude_products) {
            $sql .= " AND p.product_id NOT IN (" . implode(',', array_map('intval', $exclude_products)) . ")";
        }
        
        $sql .= " GROUP BY p.product_id ORDER BY p.product_id ASC LIMIT " . (int)$offset . ", " . (int)$limit;
        
        $query = $this->db->query($sql);
        
        foreach ($query->rows as $product) {
            $url_data = array(
                'type'       => 'product',
                'id'         => $product['product_id'],
                'lastmod'    => $this->formatDate($product['date_modified']),
                'changefreq' => $changefreq,
                'priority'   => $priority,
                'images'     => array(),
                'alternates' => array()
            );
            
            if ($include_images && $product['image']) {
                $img_url = $this->getImageUrl($product['image']);
                if ($img_url) {
                    $url_data['images'][] = $img_url;
                }
                
                if (!empty($product['images'])) {
                    $additional = explode('|||', $product['images']);
                    foreach ($additional as $img) {
                        if ($img) {
                            $img_url = $this->getImageUrl($img);
                            if ($img_url) {
                                $url_data['images'][] = $img_url;
                            }
                        }
                    }
                }
            }
            
            if ($hreflang_status) {
                foreach ($languages as $language) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
            
            $urls[] = $url_data;
        }
        
        return $urls;
    }
    
    
    public function generateStepCategories() {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        if ($this->config->get('module_oc_box_sitemap_category_status')) {
            $urls = $this->getCategoryUrls($languages, $hreflang_status);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array('count' => count($urls));
    }
    
    
    public function generateStepInformation() {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        if ($this->config->get('module_oc_box_sitemap_information_status')) {
            $urls = $this->getInformationUrls($languages, $hreflang_status);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array('count' => count($urls));
    }
    
    
    public function generateStepManufacturers() {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        if ($this->config->get('module_oc_box_sitemap_manufacturer_status')) {
            $urls = $this->getManufacturerUrls($languages, $hreflang_status);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array('count' => count($urls));
    }
    
    
    public function generateStepBlog() {
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        
        $urls = array();
        if ($this->config->get('module_oc_box_sitemap_blog_status') && $this->hasBlog()) {
            $urls = $this->getBlogUrls($languages, $hreflang_status);
        }
        
        $temp = $this->loadTempData();
        $temp['urls'] = array_merge($temp['urls'], $urls);
        $this->saveTempData($temp);
        
        return array('count' => count($urls));
    }
    
    
    public function generateStepFinalize() {
        $temp = $this->loadTempData();
        $urls = isset($temp['urls']) ? $temp['urls'] : array();
        $start_time = isset($temp['start_time']) ? $temp['start_time'] : microtime(true);
        
        $total_urls = count($urls);
        $files = array();
        $max_urls = (int)$this->config->get('module_oc_box_sitemap_max_urls') ?: 50000;
        
        $hreflang_status = $this->config->get('module_oc_box_sitemap_hreflang_status');
        $hreflang_default = $this->config->get('module_oc_box_sitemap_hreflang_default');
        
        if ($total_urls > $max_urls) {
            $chunks = array_chunk($urls, $max_urls);
            $files_count = count($chunks);
            
            foreach ($chunks as $index => $chunk) {
                $filename = 'sitemap-' . ($index + 1) . '.xml';
                $this->writeSitemapFile($filename, $chunk, $hreflang_status, $hreflang_default);
                $files[] = $filename;
            }
            
            $this->writeSitemapIndex($files);
        } else {
            $this->writeSitemapFile('sitemap.xml', $urls, $hreflang_status, $hreflang_default);
            $files[] = 'sitemap.xml';
            $files_count = 1;
        }
        
        $generation_time = microtime(true) - $start_time;
        
        $this->clearTempData();
        
        return array(
            'total_urls'      => $total_urls,
            'files_count'     => $files_count,
            'files'           => $files,
            'generation_time' => round($generation_time, 2)
        );
    }
    
    
    protected function getHomeUrls($languages, $hreflang_status) {
        $urls = array();
        
        $priority = $this->config->get('module_oc_box_sitemap_home_priority') ?: '1.0';
        $changefreq = $this->config->get('module_oc_box_sitemap_home_changefreq') ?: 'daily';
        
        $url_data = array(
            'type'       => 'home',
            'id'         => 0,
            'lastmod'    => date('Y-m-d'),
            'changefreq' => $changefreq,
            'priority'   => $priority,
            'images'     => array(),
            'alternates' => array()
        );
        
        
        if ($hreflang_status) {
            foreach ($languages as $language) {
                if ($language['status']) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
        }
        
        $urls[] = $url_data;
        
        return $urls;
    }
    
    
    protected function getProductUrls($languages, $hreflang_status) {
        $urls = array();
        
        $exclude = $this->config->get('module_oc_box_sitemap_exclude_products');
        if (!is_array($exclude)) {
            $exclude = array();
        }
        
        $priority = $this->config->get('module_oc_box_sitemap_product_priority') ?: '0.8';
        $changefreq = $this->config->get('module_oc_box_sitemap_product_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_product_images');
        
        
        $query = $this->db->query("
            SELECT p.product_id, p.image, p.date_modified,
                   (SELECT GROUP_CONCAT(pi.image SEPARATOR '|||') 
                    FROM `" . DB_PREFIX . "product_image` pi 
                    WHERE pi.product_id = p.product_id 
                    ORDER BY pi.sort_order LIMIT 10) as images
            FROM `" . DB_PREFIX . "product` p
            LEFT JOIN `" . DB_PREFIX . "product_to_store` p2s ON (p.product_id = p2s.product_id)
            WHERE p.status = '1' 
            AND p.date_available <= NOW()
            AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            GROUP BY p.product_id
        ");
        
        foreach ($query->rows as $product) {
            if (in_array($product['product_id'], $exclude)) {
                continue;
            }
            
            $url_data = array(
                'type'       => 'product',
                'id'         => $product['product_id'],
                'lastmod'    => $this->formatDate($product['date_modified']),
                'changefreq' => $changefreq,
                'priority'   => $priority,
                'images'     => array(),
                'alternates' => array()
            );
            
            
            if ($include_images && $product['image']) {
                $url_data['images'][] = $this->getImageUrl($product['image']);
                
                if ($product['images']) {
                    $additional = explode('|||', $product['images']);
                    foreach ($additional as $img) {
                        if ($img) {
                            $url_data['images'][] = $this->getImageUrl($img);
                        }
                    }
                }
            }
            
            
            if ($hreflang_status) {
                foreach ($languages as $language) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
            
            $urls[] = $url_data;
        }
        
        return $urls;
    }
    
    
    protected function getCategoryUrls($languages, $hreflang_status) {
        $urls = array();
        
        $exclude = $this->config->get('module_oc_box_sitemap_exclude_categories');
        if (!is_array($exclude)) {
            $exclude = array();
        }
        
        $priority = $this->config->get('module_oc_box_sitemap_category_priority') ?: '0.7';
        $changefreq = $this->config->get('module_oc_box_sitemap_category_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_category_images');
        
        $query = $this->db->query("
            SELECT c.category_id, c.image, c.date_modified
            FROM `" . DB_PREFIX . "category` c
            LEFT JOIN `" . DB_PREFIX . "category_to_store` c2s ON (c.category_id = c2s.category_id)
            WHERE c.status = '1'
            AND c2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        
        foreach ($query->rows as $category) {
            if (in_array($category['category_id'], $exclude)) {
                continue;
            }
            
            $url_data = array(
                'type'       => 'category',
                'id'         => $category['category_id'],
                'lastmod'    => $this->formatDate($category['date_modified']),
                'changefreq' => $changefreq,
                'priority'   => $priority,
                'images'     => array(),
                'alternates' => array()
            );
            
            if ($include_images && $category['image']) {
                $url_data['images'][] = $this->getImageUrl($category['image']);
            }
            
            if ($hreflang_status) {
                foreach ($languages as $language) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
            
            $urls[] = $url_data;
        }
        
        return $urls;
    }
    
    
    protected function getInformationUrls($languages, $hreflang_status) {
        $urls = array();
        
        $exclude = $this->config->get('module_oc_box_sitemap_exclude_informations');
        if (!is_array($exclude)) {
            $exclude = array();
        }
        
        $priority = $this->config->get('module_oc_box_sitemap_information_priority') ?: '0.5';
        $changefreq = $this->config->get('module_oc_box_sitemap_information_changefreq') ?: 'monthly';
        
        $query = $this->db->query("
            SELECT i.information_id
            FROM `" . DB_PREFIX . "information` i
            LEFT JOIN `" . DB_PREFIX . "information_to_store` i2s ON (i.information_id = i2s.information_id)
            WHERE i.status = '1'
            AND i2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        
        foreach ($query->rows as $information) {
            if (in_array($information['information_id'], $exclude)) {
                continue;
            }
            
            $url_data = array(
                'type'       => 'information',
                'id'         => $information['information_id'],
                'lastmod'    => date('Y-m-d'),
                'changefreq' => $changefreq,
                'priority'   => $priority,
                'images'     => array(),
                'alternates' => array()
            );
            
            if ($hreflang_status) {
                foreach ($languages as $language) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
            
            $urls[] = $url_data;
        }
        
        return $urls;
    }
    
    
    protected function getManufacturerUrls($languages, $hreflang_status) {
        $urls = array();
        
        $exclude = $this->config->get('module_oc_box_sitemap_exclude_manufacturers');
        if (!is_array($exclude)) {
            $exclude = array();
        }
        
        $priority = $this->config->get('module_oc_box_sitemap_manufacturer_priority') ?: '0.6';
        $changefreq = $this->config->get('module_oc_box_sitemap_manufacturer_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_manufacturer_images');
        
        $query = $this->db->query("
            SELECT m.manufacturer_id, m.image
            FROM `" . DB_PREFIX . "manufacturer` m
            LEFT JOIN `" . DB_PREFIX . "manufacturer_to_store` m2s ON (m.manufacturer_id = m2s.manufacturer_id)
            WHERE m2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
        ");
        
        foreach ($query->rows as $manufacturer) {
            if (in_array($manufacturer['manufacturer_id'], $exclude)) {
                continue;
            }
            
            $url_data = array(
                'type'       => 'manufacturer',
                'id'         => $manufacturer['manufacturer_id'],
                'lastmod'    => date('Y-m-d'),
                'changefreq' => $changefreq,
                'priority'   => $priority,
                'images'     => array(),
                'alternates' => array()
            );
            
            if ($include_images && $manufacturer['image']) {
                $url_data['images'][] = $this->getImageUrl($manufacturer['image']);
            }
            
            if ($hreflang_status) {
                foreach ($languages as $language) {
                    $url_data['alternates'][$language['code']] = array(
                        'language_id' => $language['language_id'],
                        'code'        => $language['code']
                    );
                }
            }
            
            $urls[] = $url_data;
        }
        
        return $urls;
    }
    
    
    protected function getBlogUrls($languages, $hreflang_status) {
        $urls = array();
        
        if (!$this->hasBlog()) {
            return $urls;
        }
        
        $priority = $this->config->get('module_oc_box_sitemap_blog_priority') ?: '0.7';
        $changefreq = $this->config->get('module_oc_box_sitemap_blog_changefreq') ?: 'weekly';
        $include_images = $this->config->get('module_oc_box_sitemap_blog_images');
        
        
        $table_check = $this->db->query("SHOW TABLES LIKE '" . DB_PREFIX . "article'");
        
        if ($table_check->num_rows) {
            
            $query = $this->db->query("
                SELECT a.article_id, a.image, a.date_modified
                FROM `" . DB_PREFIX . "article` a
                LEFT JOIN `" . DB_PREFIX . "article_to_store` a2s ON (a.article_id = a2s.article_id)
                WHERE a.status = '1'
                AND a2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
                ORDER BY a.date_modified DESC
            ");
            
            foreach ($query->rows as $article) {
                $url_data = array(
                    'type'       => 'article',
                    'id'         => $article['article_id'],
                    'lastmod'    => $this->formatDate($article['date_modified']),
                    'changefreq' => $changefreq,
                    'priority'   => $priority,
                    'images'     => array(),
                    'alternates' => array()
                );
                
                if ($include_images && !empty($article['image'])) {
                    $url_data['images'][] = $this->getImageUrl($article['image']);
                }
                
                if ($hreflang_status) {
                    foreach ($languages as $language) {
                        if ($language['status']) {
                            $url_data['alternates'][$language['code']] = array(
                                'language_id' => $language['language_id'],
                                'code'        => $language['code']
                            );
                        }
                    }
                }
                
                $urls[] = $url_data;
            }
            
            
            $cat_query = $this->db->query("
                SELECT bc.blog_category_id, bc.image, bc.date_modified
                FROM `" . DB_PREFIX . "blog_category` bc
                LEFT JOIN `" . DB_PREFIX . "blog_category_to_store` bc2s ON (bc.blog_category_id = bc2s.blog_category_id)
                WHERE bc.status = '1'
                AND bc2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            ");
            
            foreach ($cat_query->rows as $blog_category) {
                $url_data = array(
                    'type'       => 'blog_category',
                    'id'         => $blog_category['blog_category_id'],
                    'lastmod'    => $this->formatDate($blog_category['date_modified']),
                    'changefreq' => $changefreq,
                    'priority'   => $priority,
                    'images'     => array(),
                    'alternates' => array()
                );
                
                if ($include_images && !empty($blog_category['image'])) {
                    $url_data['images'][] = $this->getImageUrl($blog_category['image']);
                }
                
                if ($hreflang_status) {
                    foreach ($languages as $language) {
                        if ($language['status']) {
                            $url_data['alternates'][$language['code']] = array(
                                'language_id' => $language['language_id'],
                                'code'        => $language['code']
                            );
                        }
                    }
                }
                
                $urls[] = $url_data;
            }
        }
        
        return $urls;
    }
    
    
    protected function writeSitemapFile($filename, $urls, $hreflang_status, $hreflang_default) {
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<!-- OCBox Sitemap | https://ocbox.com.ua | ' . date('Y-m-d H:i:s') . ' | URLs: ' . count($urls) . ' -->' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        $xml .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
        
        if ($hreflang_status) {
            $xml .= ' xmlns:xhtml="http://www.w3.org/1999/xhtml"';
        }
        
        $xml .= '>' . "\n";
        
        foreach ($urls as $url_data) {
            $xml .= $this->buildUrlElement($url_data, $hreflang_status, $hreflang_default);
        }
        
        $xml .= '</urlset>' . "\n";
        
        $filepath = DIR_CATALOG . '../' . $filename;
        file_put_contents($filepath, $xml);
        
        return true;
    }
    
    
    protected function buildUrlElement($url_data, $hreflang_status, $hreflang_default) {
        
        $xml = '';
        
        // If hreflang enabled and we have alternates - generate separate <url> for each language
        if ($hreflang_status && !empty($url_data['alternates'])) {
            
            // Pre-generate all alternate URLs
            $alternate_urls = array();
            foreach ($url_data['alternates'] as $code => $lang_data) {
                $alternate_urls[$code] = array(
                    'url'      => $this->generateUrlWithLanguageSwitch($url_data['type'], $url_data['id'], $lang_data['language_id']),
                    'hreflang' => $this->getHreflangCode($code)
                );
            }
            
            // Determine x-default URL
            $x_default_url = '';
            if ($hreflang_default && isset($alternate_urls[$hreflang_default])) {
                $x_default_url = $alternate_urls[$hreflang_default]['url'];
            } else {
                // Use first language as default
                $first = reset($alternate_urls);
                $x_default_url = $first['url'];
            }
            
            // Generate separate <url> block for EACH language version
            foreach ($url_data['alternates'] as $code => $lang_data) {
                $loc = $alternate_urls[$code]['url'];
                
                $xml .= "  <url>\n";
                $xml .= "    <loc>" . $this->escapeXml($loc) . "</loc>\n";
                $xml .= "    <lastmod>" . $url_data['lastmod'] . "</lastmod>\n";
                $xml .= "    <changefreq>" . $url_data['changefreq'] . "</changefreq>\n";
                $xml .= "    <priority>" . $url_data['priority'] . "</priority>\n";
                
                // Images only for first language to avoid duplicates
                if ($code == key($url_data['alternates'])) {
                    foreach ($url_data['images'] as $image) {
                        if (!empty($image)) {
                            $xml .= "    <image:image>\n";
                            $xml .= "      <image:loc>" . $this->escapeXml($image) . "</image:loc>\n";
                            $xml .= "    </image:image>\n";
                        }
                    }
                }
                
                // Add hreflang links to ALL language versions (including self)
                foreach ($alternate_urls as $alt_code => $alt_data) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="' . $alt_data['hreflang'] . '" href="' . $this->escapeXml($alt_data['url']) . '"/>' . "\n";
                }
                
                // Add x-default
                $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $this->escapeXml($x_default_url) . '"/>' . "\n";
                
                $xml .= "  </url>\n";
            }
            
        } else {
            // No hreflang - single URL with default language
            $default_language_id = (int)$this->config->get('config_language_id');
            $loc = $this->generateUrlWithLanguageSwitch($url_data['type'], $url_data['id'], $default_language_id);
            
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . $this->escapeXml($loc) . "</loc>\n";
            $xml .= "    <lastmod>" . $url_data['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url_data['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url_data['priority'] . "</priority>\n";
            
            foreach ($url_data['images'] as $image) {
                if (!empty($image)) {
                    $xml .= "    <image:image>\n";
                    $xml .= "      <image:loc>" . $this->escapeXml($image) . "</image:loc>\n";
                    $xml .= "    </image:image>\n";
                }
            }
            
            $xml .= "  </url>\n";
        }
        
        return $xml;
    }
    
    
    protected function generateUrlWithLanguageSwitch($type, $id, $language_id) {
        // Use URL generator callback if set (from controller context)
        if ($this->url_generator && is_callable($this->url_generator)) {
            return call_user_func($this->url_generator, $type, $id, $language_id);
        }
        
        // Fallback: generate URL directly in model (may not work properly for language prefixes)
        // Save original language settings
        $original_language_id = $this->config->get('config_language_id');
        $original_language_code = $this->config->get('config_language');
        $original_session_language = null;
        
        // Check if session exists (may be disabled in CLI)
        $has_session = isset($this->session) && is_object($this->session) && isset($this->session->data);
        if ($has_session) {
            $original_session_language = isset($this->session->data['language']) ? $this->session->data['language'] : null;
        }
        
        // Get language code for switching
        $lang_code = $this->getLanguageCode($language_id);
        
        // Switch language in config AND session (required for url->link() to work properly)
        $this->config->set('config_language_id', $language_id);
        $this->config->set('config_language', $lang_code);
        if ($has_session) {
            $this->session->data['language'] = $lang_code;
        }
        
        // Generate URL using standard OpenCart method
        $url = $this->generateUrl($type, $id);
        
        // Restore original language settings
        $this->config->set('config_language_id', $original_language_id);
        $this->config->set('config_language', $original_language_code);
        if ($has_session && $original_session_language !== null) {
            $this->session->data['language'] = $original_session_language;
        }
        
        return $url;
    }
    
    
    protected function writeSitemapIndex($files) {
        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<!-- OCBox Sitemap | https://ocbox.com.ua | ' . date('Y-m-d H:i:s') . ' | Index -->' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($files as $file) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>" . HTTPS_CATALOG . $file . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }
        
        $xml .= '</sitemapindex>' . "\n";
        
        $filepath = DIR_CATALOG . '../sitemap.xml';
        file_put_contents($filepath, $xml);
        
        return true;
    }
    
    
    protected function generateUrl($type, $id = null) {
        // Use standard OpenCart url->link() method
        // This works correctly in catalog context!
        
        switch ($type) {
            case 'home':
                return $this->url->link('common/home');
                
            case 'product':
                return $this->url->link('product/product', 'product_id=' . $id);
                
            case 'category':
                $path = $this->getCategoryPath($id);
                return $this->url->link('product/category', 'path=' . $path);
                
            case 'information':
                return $this->url->link('information/information', 'information_id=' . $id);
                
            case 'manufacturer':
                return $this->url->link('product/manufacturer/info', 'manufacturer_id=' . $id);
                
            case 'article':
                return $this->url->link('blog/article', 'article_id=' . $id);
                
            case 'blog_category':
                return $this->url->link('blog/category', 'blog_category_id=' . $id);
                
            default:
                return HTTPS_CATALOG;
        }
    }
    
    
    /**
     * Direct URL generation fallback (for CLI context)
     */
    protected function generateUrlDirect($type, $id = null) {
        $language_id = (int)$this->config->get('config_language_id');
        
        switch ($type) {
            case 'home':
                $seo_engine = $this->detectSeoEngine();
                if ($seo_engine == 'seolang') {
                    return $this->getSeolangBaseUrl($language_id);
                }
                return HTTPS_CATALOG;
                
            case 'product':
                $route = 'product/product';
                $param = 'product_id=' . $id;
                $query = "product_id='" . (int)$id . "'";
                break;
                
            case 'category':
                $route = 'product/category';
                $path = $this->getCategoryPath($id);
                $param = 'path=' . $path;
                $query = "category_id='" . (int)$id . "'";
                break;
                
            case 'information':
                $route = 'information/information';
                $param = 'information_id=' . $id;
                $query = "information_id='" . (int)$id . "'";
                break;
                
            case 'manufacturer':
                $route = 'product/manufacturer/info';
                $param = 'manufacturer_id=' . $id;
                $query = "manufacturer_id='" . (int)$id . "'";
                break;
                
            case 'article':
                $route = 'blog/article';
                $param = 'article_id=' . $id;
                $query = "article_id='" . (int)$id . "'";
                break;
                
            case 'blog_category':
                $route = 'blog/category';
                $param = 'blog_category_id=' . $id;
                $query = "blog_category_id='" . (int)$id . "'";
                break;
                
            default:
                return HTTPS_CATALOG;
        }
        
        // Get SEO URL from database
        $seo_keyword = $this->getSeoUrl($type, $id, $language_id);
        
        if ($seo_keyword) {
            return $this->buildSeoUrl($seo_keyword, $language_id);
        }
        
        // Fallback to non-SEO URL
        return HTTPS_CATALOG . 'index.php?route=' . $route . '&' . $param;
    }
    
    
    /**
     * Build SEO URL with proper prefix and postfix
     */
    protected function buildSeoUrl($seo_keyword, $language_id) {
        $base_url = HTTPS_CATALOG;
        $seo_engine = $this->detectSeoEngine();
        
        // Get postfix (.html, etc)
        $postfix = '';
        if ($seo_engine == 'seopro') {
            $postfix = $this->config->get('config_seo_postfix');
            if (!$postfix) {
                $postfix = $this->config->get('seo_postfix');
            }
            if (!$postfix) {
                $postfix = '';
            }
        }
        
        // Add postfix if needed
        if ($postfix && substr($seo_keyword, -strlen($postfix)) !== $postfix) {
            $seo_keyword .= $postfix;
        }
        
        // Handle language prefix
        if ($seo_engine == 'seolang') {
            $prefix = $this->getSeolangPrefix($language_id);
            if ($prefix) {
                return $base_url . $prefix . $seo_keyword;
            }
        } elseif ($seo_engine == 'seopro') {
            $default_language_id = (int)$this->config->get('config_language_id');
            // Note: in generateUrlWithLanguageSwitch we already set config_language_id
            // So we compare with the original default, not current
            // This is handled by the caller
        }
        
        return $base_url . $seo_keyword;
    }
    
    
    protected function detectSeoEngine() {
        static $engine = null;
        
        if ($engine !== null) {
            return $engine;
        }
        
        
        if ($this->isSeolangInstalled()) {
            $engine = 'seolang';
            return $engine;
        }
        
        
        if ($this->isOcStore()) {
            $engine = 'seopro';
            return $engine;
        }
        
        
        $engine = 'standard';
        return $engine;
    }
    
    
    protected function isOcStore() {
        static $is_ocstore = null;
        
        if ($is_ocstore !== null) {
            return $is_ocstore;
        }
        
        // OpenCart 2.x uses url_alias table, 3.x uses seo_url
        if (version_compare(VERSION, '3.0.0.0', '<')) {
            // OpenCart 2.x - check for ocStore by looking for language_id in url_alias
            $query = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "url_alias` LIKE 'language_id'");
            $is_ocstore = ($query->num_rows > 0);
            return $is_ocstore;
        }
        
        // OpenCart 3.x - check seo_url table
        $query = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . "seo_url` LIKE 'language_id'");
        if ($query->num_rows) {
            $is_ocstore = true;
            return true;
        }
        
        $is_ocstore = false;
        return false;
    }
    
    
    protected function hasBlog() {
        static $has_blog = null;
        
        if ($has_blog !== null) {
            return $has_blog;
        }
        
        
        $query = $this->db->query("SHOW TABLES LIKE '" . DB_PREFIX . "article'");
        if ($query->num_rows) {
            $has_blog = true;
            return true;
        }
        
        
        $query = $this->db->query("SHOW TABLES LIKE '" . DB_PREFIX . "blog_article'");
        if ($query->num_rows) {
            $has_blog = true;
            return true;
        }
        
        $has_blog = false;
        return false;
    }
    
    
    protected function buildUrlSeolang($seo_keyword, $language_id) {
        $base_url = $this->getSeolangBaseUrl($language_id);
        return rtrim($base_url, '/') . '/' . $seo_keyword;
    }
    
    
    protected function buildUrlSeoPro($seo_keyword, $language_id) {
        $base_url = HTTPS_CATALOG;
        $default_language_id = (int)$this->config->get('config_language_id');
        
        // Get SEO Pro postfix (.html, .htm, etc.)
        $postfix = $this->getSeoProPostfix();
        
        // Add postfix to keyword if not already present
        if ($postfix && substr($seo_keyword, -strlen($postfix)) !== $postfix) {
            $seo_keyword .= $postfix;
        }
        
        if (!$language_id || $language_id == $default_language_id) {
            return $base_url . $seo_keyword;
        }
        
        
        $lang_code = $this->getLanguageCode($language_id);
        
        
        $prefix = substr($lang_code, 0, 2);
        
        return $base_url . $prefix . '/' . $seo_keyword;
    }
    
    
    /**
     * Get SEO Pro postfix from config
     */
    protected function getSeoProPostfix() {
        static $postfix = null;
        
        if ($postfix === null) {
            // Try different config keys used by SEO Pro
            $postfix = $this->config->get('config_seo_postfix');
            
            if ($postfix === null) {
                $postfix = $this->config->get('seo_postfix');
            }
            
            if ($postfix === null) {
                $postfix = '';
            }
        }
        
        return $postfix;
    }
    
    
    protected function buildUrlStandard($seo_keyword, $language_id) {
        $base_url = HTTPS_CATALOG;
        return $base_url . $seo_keyword;
    }
    
    
    protected function getSeoUrl($type, $id, $language_id = null) {
        
        $id = (int)$id;
        
        $query_map = array(
            'product'       => 'product_id=' . $id,
            'category'      => 'path=' . $this->getCategoryPath($id),
            'information'   => 'information_id=' . $id,
            'manufacturer'  => 'manufacturer_id=' . $id,
            'article'       => 'article_id=' . $id,
            'blog_category' => 'blog_category_id=' . $id
        );
        
        $query_value = isset($query_map[$type]) ? $query_map[$type] : '';
        
        if (!$query_value) {
            return false;
        }
        
        // OpenCart 2.x uses url_alias, 3.x uses seo_url
        if (version_compare(VERSION, '3.0.0.0', '<')) {
            // OpenCart 2.x - url_alias table (no store_id, no language_id)
            $sql = "SELECT keyword FROM `" . DB_PREFIX . "url_alias` 
                    WHERE `query` = '" . $this->db->escape($query_value) . "'
                    LIMIT 1";
        } else {
            // OpenCart 3.x - seo_url table
            $sql = "SELECT keyword FROM `" . DB_PREFIX . "seo_url` 
                    WHERE `query` = '" . $this->db->escape($query_value) . "'
                    AND store_id = '" . (int)$this->config->get('config_store_id') . "'";
            
            if ($language_id) {
                $sql .= " AND language_id = '" . (int)$language_id . "'";
            }
            
            $sql .= " LIMIT 1";
        }
        
        $query = $this->db->query($sql);
        
        if ($query->num_rows) {
            return $query->row['keyword'];
        }
        
        return false;
    }
    
    
    protected function getCategoryPath($category_id) {
        $path = '';
        
        $query = $this->db->query("
            SELECT cp.path_id
            FROM `" . DB_PREFIX . "category_path` cp
            WHERE cp.category_id = '" . (int)$category_id . "'
            ORDER BY cp.level ASC
        ");
        
        $path_ids = array();
        foreach ($query->rows as $row) {
            $path_ids[] = $row['path_id'];
        }
        
        return implode('_', $path_ids);
    }
    
    
    protected function getLanguagePrefix($language_id) {
        if (!$language_id) {
            return '';
        }
        
        
        $seolang_prefix = $this->getSeolangPrefix($language_id);
        if ($seolang_prefix !== false) {
            return $seolang_prefix;
        }
        
        
        $query = $this->db->query("
            SELECT code FROM `" . DB_PREFIX . "language`
            WHERE language_id = '" . (int)$language_id . "'
        ");
        
        if ($query->num_rows) {
            $code = $query->row['code'];
            
            
            if ($language_id != $this->config->get('config_language_id')) {
                return substr($code, 0, 2) . '/';
            }
        }
        
        return '';
    }
    
    
    protected function isSeolangInstalled() {
        static $installed = null;
        
        if ($installed === null) {
            $store_id = (int)$this->config->get('config_store_id');
            $langmark = $this->config->get('asc_langmark_' . $store_id);
            $installed = !empty($langmark['multi']) && !empty($langmark['access']);
        }
        
        return $installed;
    }
    
    
    protected function getSeolangSettings() {
        static $settings = null;
        
        if ($settings === null) {
            $store_id = (int)$this->config->get('config_store_id');
            $settings = $this->config->get('asc_langmark_' . $store_id);
            
            if (empty($settings)) {
                $settings = array();
            }
        }
        
        return $settings;
    }
    
    
    protected function getSeolangPrefix($language_id) {
        if (!$this->isSeolangInstalled()) {
            return false;
        }
        
        $settings = $this->getSeolangSettings();
        
        if (empty($settings['multi'])) {
            return false;
        }
        
        foreach ($settings['multi'] as $region) {
            if (isset($region['language_id']) && $region['language_id'] == $language_id) {
                
                
                $prefix = isset($region['prefix']) ? $region['prefix'] : '';
                
                
                $prefix = preg_replace('#^https?://[^/]+/#', '', $prefix);
                $prefix = ltrim($prefix, '/');
                
                
                
                
                return $prefix ? $prefix : '';
            }
        }
        
        return '';
    }
    
    
    protected function getSeolangBaseUrl($language_id) {
        if (!$this->isSeolangInstalled()) {
            return HTTPS_CATALOG;
        }
        
        $settings = $this->getSeolangSettings();
        
        if (empty($settings['multi'])) {
            return HTTPS_CATALOG;
        }
        
        foreach ($settings['multi'] as $region) {
            if (isset($region['language_id']) && $region['language_id'] == $language_id) {
                $prefix = isset($region['prefix']) ? $region['prefix'] : '';
                
                
                
                
                
                
                if (strpos($prefix, 'http') !== 0) {
                    
                    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') ? 'https://' : 'http://';
                    $prefix = $protocol . $prefix;
                }
                
                return rtrim($prefix, '/') . '/';
            }
        }
        
        return HTTPS_CATALOG;
    }
    
    
    protected function getSeolangLanguageConfigs() {
        $configs = array();
        
        if (!$this->isSeolangInstalled()) {
            return $configs;
        }
        
        $settings = $this->getSeolangSettings();
        
        if (empty($settings['multi'])) {
            return $configs;
        }
        
        
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $lang_codes = array();
        foreach ($languages as $lang) {
            $lang_codes[$lang['language_id']] = $lang['code'];
        }
        
        foreach ($settings['multi'] as $region_name => $region) {
            if (!isset($region['language_id'])) {
                continue;
            }
            
            $language_id = $region['language_id'];
            $prefix = isset($region['prefix']) ? $region['prefix'] : '';
            
            
            if (strpos($prefix, 'http') !== 0) {
                $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') ? 'https://' : 'http://';
                $prefix = $protocol . $prefix;
            }
            
            $base_url = rtrim($prefix, '/') . '/';
            
            
            $code = isset($lang_codes[$language_id]) ? $lang_codes[$language_id] : '';
            
            $configs[$language_id] = array(
                'base_url'    => $base_url,
                'prefix'      => preg_replace('#^https?://[^/]+/?#', '', $prefix),
                'hreflang'    => $this->getHreflangCode($code),
                'code'        => $code,
                'region_name' => $region_name,
                'is_default'  => isset($region['main_prefix_status']) && $region['main_prefix_status'] == 1
            );
        }
        
        return $configs;
    }
    
    
    protected function getLanguageCode($language_id) {
        $query = $this->db->query("
            SELECT code FROM `" . DB_PREFIX . "language`
            WHERE language_id = '" . (int)$language_id . "'
        ");
        
        if ($query->num_rows) {
            return $query->row['code'];
        }
        
        return $this->config->get('config_language');
    }
    
    
    protected function getHreflangCode($code) {
        
        $parts = explode('-', $code);
        
        if (count($parts) == 2) {
            
            if (strtolower($parts[0]) == strtolower($parts[1])) {
                return strtolower($parts[0]);
            }
            
            return strtolower($parts[0]) . '-' . strtoupper($parts[1]);
        }
        
        return strtolower($code);
    }
    
    
    protected function getImageUrl($image, $width = 0, $height = 0) {
        if (empty($image)) {
            return '';
        }
        
        if (strpos($image, 'http') === 0) {
            return $image;
        }
        
        if (!$width || !$height) {
            $width = (int)$this->config->get('module_oc_box_sitemap_image_width');
            $height = (int)$this->config->get('module_oc_box_sitemap_image_height');
        }
        
        if (!$width || !$height) {
            $width = (int)$this->config->get('theme_default_image_popup_width');
            $height = (int)$this->config->get('theme_default_image_popup_height');
        }
        
        if (!$width || !$height) {
            $width = (int)$this->config->get('theme_default_image_product_width');
            $height = (int)$this->config->get('theme_default_image_product_height');
        }
        
        if (!$width) {
            $width = 800;
        }
        if (!$height) {
            $height = 800;
        }
        
        $image_path = DIR_IMAGE . $image;
        if (!file_exists($image_path)) {
            return '';
        }
        
        $info = pathinfo($image);
        $extension = isset($info['extension']) ? $info['extension'] : 'jpg';
        $cache_path = 'cache/' . utf8_substr($image, 0, utf8_strrpos($image, '.')) . '-' . $width . 'x' . $height . '.' . $extension;
        
        if (file_exists(DIR_IMAGE . $cache_path)) {
            return HTTPS_CATALOG . 'image/' . $cache_path;
        }
        
        return HTTPS_CATALOG . 'image/' . $image;
    }
    
    
    protected function escapeXml($string) {
        
        $string = html_entity_decode($string, ENT_QUOTES, 'UTF-8');
        return htmlspecialchars($string, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
    
    
    protected function formatDate($date) {
        
        if (empty($date) || $date == '0000-00-00' || $date == '0000-00-00 00:00:00' || strpos($date, '0000') === 0) {
            return date('Y-m-d');
        }
        
        $timestamp = strtotime($date);
        
        
        if ($timestamp === false || $timestamp <= 0) {
            return date('Y-m-d');
        }
        
        
        $year = (int)date('Y', $timestamp);
        if ($year <= 0 || $year > 9999) {
            return date('Y-m-d');
        }
        
        return date('Y-m-d', $timestamp);
    }
    
    
    public function warmupImageCache() {
        $result = array(
            'total' => 0,
            'cached' => 0,
            'failed' => 0,
            'skipped' => 0,
            'time' => 0
        );
        
        $start_time = microtime(true);
        
        $image_width = (int)$this->config->get('theme_default_image_popup_width');
        $image_height = (int)$this->config->get('theme_default_image_popup_height');
        
        if (!$image_width || !$image_height) {
            $image_width = (int)$this->config->get('theme_default_image_thumb_width');
            $image_height = (int)$this->config->get('theme_default_image_thumb_height');
        }
        
        if (!$image_width || !$image_height) {
            $image_width = (int)$this->config->get('theme_default_image_product_width');
            $image_height = (int)$this->config->get('theme_default_image_product_height');
        }
        
        if (!$image_width) {
            $image_width = 800;
        }
        if (!$image_height) {
            $image_height = 800;
        }
        
        
        $images = array();
        
        
        if ($this->config->get('module_oc_box_sitemap_product_images')) {
            $query = $this->db->query("
                SELECT p.image 
                FROM `" . DB_PREFIX . "product` p
                LEFT JOIN `" . DB_PREFIX . "product_to_store` p2s ON (p.product_id = p2s.product_id)
                WHERE p.status = 1 
                AND p.image != '' 
                AND p.image IS NOT NULL 
                AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            ");
            
            foreach ($query->rows as $row) {
                if (!empty($row['image'])) {
                    $images[] = $row['image'];
                }
            }
            
            
            $query = $this->db->query("
                SELECT pi.image 
                FROM `" . DB_PREFIX . "product_image` pi
                LEFT JOIN `" . DB_PREFIX . "product` p ON (pi.product_id = p.product_id)
                LEFT JOIN `" . DB_PREFIX . "product_to_store` p2s ON (p.product_id = p2s.product_id)
                WHERE p.status = 1 
                AND pi.image != '' 
                AND pi.image IS NOT NULL 
                AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            ");
            
            foreach ($query->rows as $row) {
                if (!empty($row['image'])) {
                    $images[] = $row['image'];
                }
            }
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_category_images')) {
            $query = $this->db->query("
                SELECT c.image 
                FROM `" . DB_PREFIX . "category` c
                LEFT JOIN `" . DB_PREFIX . "category_to_store` c2s ON (c.category_id = c2s.category_id)
                WHERE c.status = 1 
                AND c.image != '' 
                AND c.image IS NOT NULL 
                AND c2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            ");
            
            foreach ($query->rows as $row) {
                if (!empty($row['image'])) {
                    $images[] = $row['image'];
                }
            }
        }
        
        
        if ($this->config->get('module_oc_box_sitemap_manufacturer_images')) {
            $query = $this->db->query("
                SELECT m.image 
                FROM `" . DB_PREFIX . "manufacturer` m
                LEFT JOIN `" . DB_PREFIX . "manufacturer_to_store` m2s ON (m.manufacturer_id = m2s.manufacturer_id)
                WHERE m.image != '' 
                AND m.image IS NOT NULL 
                AND m2s.store_id = '" . (int)$this->config->get('config_store_id') . "'
            ");
            
            foreach ($query->rows as $row) {
                if (!empty($row['image'])) {
                    $images[] = $row['image'];
                }
            }
        }
        
        
        $images = array_unique($images);
        $result['total'] = count($images);
        
        if (empty($images)) {
            $result['time'] = round(microtime(true) - $start_time, 3);
            return $result;
        }
        
        
        $this->load->model('tool/image');
        
        
        foreach ($images as $image) {
            $source_path = DIR_IMAGE . $image;
            
            
            if (!file_exists($source_path)) {
                $result['skipped']++;
                continue;
            }
            
            
            $cache_file = $this->getImageCachePath($image, $image_width, $image_height);
            
            if (file_exists(DIR_IMAGE . $cache_file)) {
                
                $result['cached']++;
                continue;
            }
            
            
            try {
                $this->resizeImage($image, $image_width, $image_height);
                $result['cached']++;
            } catch (Exception $e) {
                $result['failed']++;
            }
        }
        
        $result['time'] = round(microtime(true) - $start_time, 3);
        
        return $result;
    }
    
    
    protected function getImageCachePath($image, $width, $height) {
        $info = pathinfo($image);
        $extension = isset($info['extension']) ? $info['extension'] : 'jpg';
        
        return 'cache/' . utf8_substr($image, 0, utf8_strrpos($image, '.')) . '-' . $width . 'x' . $height . '.' . $extension;
    }
    
    
    protected function resizeImage($image, $width, $height) {
        $source_path = DIR_IMAGE . $image;
        $cache_path = DIR_IMAGE . $this->getImageCachePath($image, $width, $height);
        
        
        $cache_dir = dirname($cache_path);
        if (!is_dir($cache_dir)) {
            mkdir($cache_dir, 0755, true);
        }
        
        $info = pathinfo($image);
        $extension = strtolower($info['extension']);
        
        
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $source = imagecreatefromjpeg($source_path);
                break;
            case 'png':
                $source = imagecreatefrompng($source_path);
                break;
            case 'gif':
                $source = imagecreatefromgif($source_path);
                break;
            case 'webp':
                $source = imagecreatefromwebp($source_path);
                break;
            default:
                return false;
        }
        
        if (!$source) {
            return false;
        }
        
        $orig_width = imagesx($source);
        $orig_height = imagesy($source);
        
        
        $dest = imagecreatetruecolor($width, $height);
        
        
        if ($extension == 'png' || $extension == 'gif') {
            imagealphablending($dest, false);
            imagesavealpha($dest, true);
            $transparent = imagecolorallocatealpha($dest, 255, 255, 255, 127);
            imagefill($dest, 0, 0, $transparent);
        } else {
            $white = imagecolorallocate($dest, 255, 255, 255);
            imagefill($dest, 0, 0, $white);
        }
        
        
        $scale = min($width / $orig_width, $height / $orig_height);
        $new_width = (int)($orig_width * $scale);
        $new_height = (int)($orig_height * $scale);
        $x = (int)(($width - $new_width) / 2);
        $y = (int)(($height - $new_height) / 2);
        
        
        imagecopyresampled($dest, $source, $x, $y, 0, 0, $new_width, $new_height, $orig_width, $orig_height);
        
        
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($dest, $cache_path, 90);
                break;
            case 'png':
                imagepng($dest, $cache_path, 9);
                break;
            case 'gif':
                imagegif($dest, $cache_path);
                break;
            case 'webp':
                imagewebp($dest, $cache_path, 90);
                break;
        }
        
        
        imagedestroy($source);
        imagedestroy($dest);
        
        return true;
    }
}
