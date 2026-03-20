<?php
/**
 * OCBox Sitemap - English Language
 */

// Heading
$_['heading_title']          = 'OCBox Sitemap';
$_['text_home']              = 'Home';

// Text
$_['text_extension']         = 'Extensions';
$_['text_success']           = 'Settings saved!';
$_['text_edit']              = 'OCBox Sitemap Settings';
$_['text_enabled']           = 'Enabled';
$_['text_disabled']          = 'Disabled';
$_['text_yes']               = 'Yes';
$_['text_no']                = 'No';
$_['text_open']                = 'Open';

// Changefreq
$_['text_always']            = 'Always';
$_['text_hourly']            = 'Hourly';
$_['text_daily']             = 'Daily';
$_['text_weekly']            = 'Weekly';
$_['text_monthly']           = 'Monthly';
$_['text_yearly']            = 'Yearly';
$_['text_never']             = 'Never';

// Tabs
$_['tab_general']            = 'General';
$_['tab_entities']           = 'URL Types';
$_['tab_home']               = 'Home';
$_['tab_products']           = 'Products';
$_['tab_categories']         = 'Categories';
$_['tab_information']        = 'Information';
$_['tab_manufacturers']      = 'Manufacturers';
$_['tab_blog']               = 'Blog';
$_['tab_hreflang']           = 'Hreflang';
$_['tab_cron']               = 'Cron';
$_['tab_exclude']            = 'Exclusions';
$_['tab_stats']              = 'Statistics';

// Entity table
$_['text_entity']            = 'Entity';
$_['text_extra']             = 'Extra';

// Entry
$_['entry_status']           = 'Status';
$_['entry_priority']         = 'Priority';
$_['entry_changefreq']       = 'Change Frequency';
$_['entry_images']           = 'Include Images';
$_['entry_image_width']      = 'Image Width';
$_['entry_image_height']     = 'Image Height';
$_['entry_hreflang_status']  = 'Enable hreflang';
$_['entry_hreflang_default'] = 'Default Language (x-default)';
$_['entry_max_urls']         = 'Max URLs per file';
$_['entry_sitemap_url']      = 'Sitemap URL';
$_['entry_exclude_products'] = 'Exclude Products';
$_['entry_exclude_categories'] = 'Exclude Categories';
$_['entry_exclude_informations'] = 'Exclude Pages';
$_['entry_exclude_manufacturers'] = 'Exclude Manufacturers';

// Help
$_['help_priority']          = 'Page priority from 0.0 to 1.0. Higher value = more important page for search engines.';
$_['help_changefreq']        = 'How often content is updated. This is a hint for search engines, not a guarantee.';
$_['help_images']            = 'Add images to sitemap for Google Images indexing.';
$_['help_image_size']        = 'Image dimensions for sitemap. 0 = auto (largest from theme settings: popup).';
$_['help_hreflang']          = 'Add alternate links for different language versions of pages.';
$_['help_hreflang_default']  = 'Language for x-default (shown to users without a defined language).';
$_['help_max_urls']          = 'Maximum 50000 URLs per file according to standard. If exceeded, a sitemap index will be created.';

// Button
$_['button_save']            = 'Save';
$_['button_cancel']          = 'Cancel';
$_['button_generate']        = 'Generate Sitemap';
$_['button_warmup']          = 'Warmup Cache';

// Stats
$_['text_total_urls']        = 'Total URLs';
$_['text_last_generated']    = 'Last Generated';
$_['text_sitemap_files']     = 'Sitemap Files';
$_['text_sitemap_static']    = 'Static Sitemap';
$_['text_sitemap_dynamic']   = 'Dynamic Sitemap';
$_['text_file']              = 'file';
$_['text_route']             = 'route';
$_['text_never_generated']   = 'Not generated yet';
$_['text_generate_success']  = 'Sitemap generated successfully! Total URLs: %d, Files: %d';
$_['text_warmup_success']    = 'Image cache warmed up! Cached: %d of %d';

// SEO Engine
$_['text_seo_engine']           = 'SEO Engine';
$_['text_seo_languages']        = 'Configured languages';
$_['text_supported_languages']  = 'Supported languages';
$_['text_seolang_detected']     = 'SEOLang (Langmark) detected!';
$_['text_seolang_detected_desc'] = 'Module automatically generates hreflang links based on language settings.';
$_['text_seopro_detected']      = 'ocStore SEO Pro detected!';
$_['text_seopro_detected_desc'] = 'Module automatically generates hreflang links with language prefixes (ua/, ru/).';
$_['text_exclude_coming_soon']  = 'Exclusion feature will be available in the next version.';

// Home & Blog
$_['text_home_info']            = 'Home page is always added first in sitemap with highest priority.';
$_['text_blog_detected']        = 'ocStore Blog detected! Blog articles and categories will be added to sitemap.';
$_['text_platform']             = 'Platform';
$_['text_blog_status']          = 'Blog';
$_['text_blog_available']       = 'Available';
$_['text_blog_not_available']   = 'Not installed';

// Cron
$_['text_cron_constructor']     = 'Cron Command Constructor';
$_['text_cron_token']           = 'Security Token';
$_['text_generate_token']       = 'Generate new token';
$_['text_cron_command']         = 'Cron Command';
$_['text_copy']                 = 'Copy';
$_['text_cron_help']            = 'Copy command and run in SSH terminal';
$_['text_cron_instruction_title'] = 'How to setup automatic generation';
$_['text_cron_instruction_desc'] = 'Copy the command below and run it in your server SSH terminal. "Add" command adds task to crontab, "Remove" - removes it.';
$_['text_cron_add_label']       = 'Command to ADD to cron (copy → run in SSH)';
$_['text_cron_remove_label']    = 'Command to REMOVE from cron (copy → run in SSH)';
$_['text_cron_manage']          = 'Cron Management';
$_['text_cron_add']             = 'Add to Cron';
$_['text_cron_remove']          = 'Remove from Cron';
$_['text_copied']               = 'Copied';
$_['text_loading']              = 'Loading...';
$_['text_generating']           = 'Generating Sitemap';
$_['text_step_init']            = 'Initializing...';
$_['text_step_home']            = 'Processing home page...';
$_['text_step_products']        = 'Processing products: %d / %d';
$_['text_step_categories']      = 'Processing categories...';
$_['text_step_information']     = 'Processing information pages...';
$_['text_step_manufacturers']   = 'Processing manufacturers...';
$_['text_step_blog']            = 'Processing blog...';
$_['text_no_sitemap']           = 'Sitemap not generated';
$_['text_click_generate']       = 'Click "Generate" to create';
$_['text_cron_add_instruction'] = 'Command copied! Run it in SSH terminal to add to crontab.';
$_['text_cron_remove_instruction'] = 'Command copied! Run it in SSH terminal to remove from crontab.';
$_['text_cron_schedule']        = 'Schedule';
$_['text_schedule_daily']       = 'Daily';
$_['text_schedule_weekly']      = 'Weekly';
$_['text_schedule_6hours']      = 'Every 6 hours';
$_['text_schedule_12hours']     = 'Every 12 hours';
$_['text_schedule_custom']      = 'Custom';
$_['text_sunday']               = 'Sunday';
$_['text_cron_actions']         = 'Actions on run';
$_['text_cron_generate']        = 'Generate sitemap';
$_['text_cron_audit']           = 'URL Audit';
$_['text_cron_ping']            = 'Ping search engines';
$_['text_ping_settings']        = 'Ping Settings';
$_['text_indexnow_placeholder'] = 'IndexNow API key (optional)';
$_['text_indexnow_help']        = 'IndexNow works with Bing, Seznam and others. Get key at indexnow.org';
$_['text_cron_history']         = 'Run History';
$_['text_date']                 = 'Date';
$_['text_action']               = 'Action';
$_['text_status']               = 'Status';
$_['text_time']                 = 'Time';
$_['text_success']              = 'Success';
$_['text_error']                = 'Error';
$_['text_no_cron_history']      = 'Run history is empty';

// Warmup
$_['text_cron_warmup']          = 'Image cache warmup';
$_['text_warmup_settings']      = 'Warmup Settings';
$_['text_warmup_batch']         = 'Batch size';
$_['text_warmup_timeout']       = 'Request timeout';
$_['text_warmup_help']          = 'Cache warmup pre-generates image thumbnails for faster display in search engines';
$_['text_last_warmup']          = 'Last warmup';
$_['text_images_cached']        = 'Images cached';

// Cron Status
$_['text_cron_status']          = 'Cron Status';
$_['text_exec_status']          = 'Server exec()';
$_['text_cron_installed']       = 'Cron task';
$_['text_last_run']             = 'Last run';
$_['text_cron_run_now']         = 'Run Now';
$_['text_refresh']              = 'Refresh';
$_['text_available']            = 'Available';
$_['text_not_available']        = 'Not available';
$_['text_installed']            = 'Installed';
$_['text_not_installed']        = 'Not installed';
$_['text_never']                = 'Never';
$_['text_cron_installed_msg']   = 'Cron task installed successfully';
$_['text_cron_removed']         = 'Cron task removed successfully';
$_['text_cron_remove_confirm']  = 'Are you sure you want to remove cron task?';
$_['text_cron_executed']        = 'Cron executed successfully';

// Help Tab
$_['tab_help']                  = 'Help';
$_['text_help_title']           = 'User Guide';
$_['text_help_quickstart']      = 'Quick Start';
$_['text_help_step1']           = 'Enable the module and configure entity settings (Products, Categories, etc.)';
$_['text_help_step2']           = 'Click "Generate Sitemap" button to create sitemap.xml';
$_['text_help_step3']           = 'Add sitemap URL to Google Search Console and other search engines';
$_['text_help_step4']           = 'Set up CRON for automatic updates (recommended: daily)';
$_['text_help_features']        = 'Key Features';
$_['text_help_feature_cron']    = 'Background Generation';
$_['text_help_feature_cron_desc'] = 'Generate sitemap via CRON without slowing down your store';
$_['text_help_feature_chunks']  = 'Auto Chunking';
$_['text_help_feature_chunks_desc'] = 'Automatic split into 50,000 URL files for large stores';
$_['text_help_feature_hreflang'] = 'Hreflang Support';
$_['text_help_feature_hreflang_desc'] = 'Multilingual alternate links according to Google standards';
$_['text_help_feature_images']  = 'Google Images';
$_['text_help_feature_images_desc'] = 'Include product images for indexing in Google Images';
$_['text_help_feature_seo']     = 'SEO Compatibility';
$_['text_help_feature_seo_desc'] = 'Works with SEO Pro, SEOLang (Langmark) and standard OpenCart URLs';
$_['text_help_urls']            = 'Sitemap URLs';
$_['text_help_static_file']     = 'Static file';
$_['text_help_dynamic_route']   = 'Dynamic route';
$_['text_help_urls_hint']       = 'Use static file URL for search engines. Dynamic route generates sitemap on-the-fly if file is missing.';
$_['text_about']                = 'About Module';
$_['text_support']              = 'Support';
$_['text_support_desc']         = 'Questions or suggestions? Contact us via Telegram or OpenCart Forum.';

// FAQ
$_['text_faq_title']            = 'Frequently Asked Questions (FAQ)';
$_['text_faq_q1']               = 'Why is the sitemap empty (0 URLs)?';
$_['text_faq_a1']               = 'Check that the module is enabled (Status = Enabled) and at least one entity is active (Products, Categories, etc.). Also verify that your store has active products/categories.';
$_['text_faq_q2']               = 'How does CRON generation work?';
$_['text_faq_a2']               = 'CRON runs the CLI script cli/oc_box_sitemap.php which generates the sitemap in the background. This doesn\'t load the site during visitor activity. We recommend setting up daily generation at 03:00.';
$_['text_faq_q3']               = 'Is multilingual support available?';
$_['text_faq_a3']               = 'Yes! The module supports hreflang for multilingual stores. Enable the "Hreflang" option and select the default language (x-default). Works with SEO Pro, SEOLang and standard URLs.';
$_['text_faq_q4']               = 'How many URLs can a sitemap contain?';
$_['text_faq_a4']               = 'Google standard limits 50,000 URLs per file. The module automatically splits large sitemaps into parts (sitemap-1.xml, sitemap-2.xml...) and creates sitemap-index.xml.';
$_['text_faq_q5']               = 'How to verify sitemap in Google?';
$_['text_faq_a5']               = 'Add the sitemap.xml URL to Google Search Console (Indexing → Sitemaps). Google will verify the file and show indexing statistics.';

// Error
$_['error_permission']          = 'You do not have permission to modify this module!';
$_['error_generate']            = 'Error generating sitemap!';
$_['error_exec_disabled']       = 'exec() function is disabled on this server';
$_['error_cron_token_empty']    = 'Cron token is empty. Generate it first and save settings.';
$_['error_cron_install_failed'] = 'Failed to install cron task';
$_['error_cron_remove_failed']  = 'Failed to remove cron task';
$_['error_cron_not_found']      = 'Cron task not found';
$_['error_cron_file_not_found'] = 'Cron file not found: %s';
$_['error_cron_exec_failed']    = 'Cron execution failed (code %s): %s';
