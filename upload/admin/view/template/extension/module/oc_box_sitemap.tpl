<?php echo $header; ?><?php echo $column_left; ?>
<div id="content" class="obs-container">
  
  <!-- Header -->
  <div class="obs-header">
    <h1 class="obs-header-title">
      <i class="fa fa-sitemap"></i> <?php echo $heading_title; ?>
    </h1>
    <div class="obs-header-actions">
      <button type="button" id="button-generate" class="obs-btn obs-btn-success">
        <i class="fa fa-refresh"></i> <?php echo $button_generate; ?>
      </button>
      <button type="button" id="button-warmup" class="obs-btn obs-btn-warning">
        <i class="fa fa-image"></i> <?php echo $button_warmup; ?>
      </button>
      <button type="submit" form="form-sitemap" class="obs-btn obs-btn-primary">
        <i class="fa fa-save"></i> <?php echo $button_save; ?>
      </button>
      <a href="<?php echo $cancel; ?>" class="obs-btn">
        <i class="fa fa-reply"></i> <?php echo $button_cancel; ?>
      </a>
    </div>
  </div>
  
  <!-- Alerts -->
  <?php if ($error_warning) { ?>
  <div class="obs-content" style="padding-bottom: 0;">
    <div class="alert alert-danger alert-dismissible">
      <i class="fa fa-exclamation-circle"></i> <?php echo $error_warning; ?>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
  </div>
  <?php } ?>
  
  <?php if ($success) { ?>
  <div class="obs-content" style="padding-bottom: 0;">
    <div class="alert alert-success alert-dismissible">
      <i class="fa fa-check-circle"></i> <?php echo $success; ?>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
  </div>
  <?php } ?>
  
  <!-- Tabs -->
  <ul class="obs-tabs nav nav-tabs">
    <li class="active"><a href="#tab-general" data-toggle="tab"><i class="fa fa-cog"></i> <?php echo $tab_general; ?></a></li>
    <li><a href="#tab-entities" data-toggle="tab"><i class="fa fa-list"></i> <?php echo $tab_entities; ?></a></li>
    <li><a href="#tab-hreflang" data-toggle="tab"><i class="fa fa-globe"></i> <?php echo $tab_hreflang; ?></a></li>
    <li><a href="#tab-cron" data-toggle="tab"><i class="fa fa-clock-o"></i> <?php echo $tab_cron; ?></a></li>
    <li><a href="#tab-help" data-toggle="tab"><i class="fa fa-question-circle"></i> <?php echo $tab_help; ?></a></li>
  </ul>
  
  <!-- Content -->
  <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form-sitemap">
    <div class="tab-content obs-tab-content">
      
      <!-- General Tab -->
      <div class="tab-pane active" id="tab-general">
        <div class="obs-row">
          <div class="obs-col obs-col-8">
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-cog"></i>
                <h3><?php echo $text_edit; ?></h3>
              </div>
              <div class="obs-card-body">
                <div class="obs-form-group">
                  <label><?php echo $entry_status; ?></label>
                  <div class="obs-toggle" data-toggle="buttons">
                    <label class="btn<?php if ($module_oc_box_sitemap_status) { ?> active<?php } ?>">
                      <input type="radio" name="module_oc_box_sitemap_status" value="1"<?php if ($module_oc_box_sitemap_status) { ?> checked<?php } ?>> <?php echo $text_enabled; ?>
                    </label>
                    <label class="btn<?php if (!$module_oc_box_sitemap_status) { ?> active<?php } ?>">
                      <input type="radio" name="module_oc_box_sitemap_status" value="0"<?php if (!$module_oc_box_sitemap_status) { ?> checked<?php } ?>> <?php echo $text_disabled; ?>
                    </label>
                  </div>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $entry_max_urls; ?></label>
                  <input type="number" name="module_oc_box_sitemap_max_urls" value="<?php echo $module_oc_box_sitemap_max_urls; ?>" class="form-control" min="1000" max="50000" />
                  <p class="help-block"><?php echo $help_max_urls; ?></p>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $entry_image_width; ?> × <?php echo $entry_image_height; ?></label>
                  <div class="obs-input-row">
                    <input type="number" name="module_oc_box_sitemap_image_width" value="<?php echo $module_oc_box_sitemap_image_width; ?>" class="form-control" min="0" max="2000" placeholder="<?php echo $placeholder_image_width; ?>" style="width: 100px; display: inline-block;" />
                    <span style="margin: 0 5px;">×</span>
                    <input type="number" name="module_oc_box_sitemap_image_height" value="<?php echo $module_oc_box_sitemap_image_height; ?>" class="form-control" min="0" max="2000" placeholder="<?php echo $placeholder_image_height; ?>" style="width: 100px; display: inline-block;" />
                    <span style="margin-left: 10px; color: #666;">px</span>
                  </div>
                  <p class="help-block"><?php echo $help_image_size; ?></p>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $text_sitemap_static; ?> <small>(<?php echo $text_file; ?>)</small></label>
                  <div class="obs-input-group">
                    <input type="text" value="<?php echo $sitemap_url; ?>" class="form-control" readonly />
                    <a href="<?php echo $sitemap_url; ?>" target="_blank" class="obs-btn obs-btn-success"><i class="fa fa-external-link"></i></a>
                  </div>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $text_sitemap_dynamic; ?> <small>(<?php echo $text_route; ?>)</small></label>
                  <div class="obs-input-group">
                    <input type="text" value="<?php echo $sitemap_route_url; ?>" class="form-control" readonly />
                    <a href="<?php echo $sitemap_route_url; ?>" target="_blank" class="obs-btn obs-btn-primary"><i class="fa fa-external-link"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="obs-col obs-col-4">
            <?php if ($sitemap_stats['files']) { ?>
            <div class="obs-stats-card">
              <div class="obs-stats-value"><?php echo $sitemap_stats['total_urls']; ?></div>
              <div class="obs-stats-label"><?php echo $text_total_urls; ?></div>
            </div>
            
            <div class="obs-file-list">
              <div class="obs-file-list-title"><?php echo $text_sitemap_files; ?></div>
              <?php foreach ($sitemap_stats['files'] as $file) { ?>
              <a href="<?php echo $store_url; ?><?php echo $file['name']; ?>" target="_blank" class="obs-file-item">
                <i class="fa fa-file-code-o"></i>
                <span class="obs-file-name"><?php echo $file['name']; ?></span>
                <span class="obs-file-meta"><?php echo round($file['size'] / 1024, 1); ?> KB</span>
              </a>
              <?php } ?>
            </div>
            <?php } else { ?>
            <div class="obs-info-box obs-info-warning">
              <i class="fa fa-exclamation-triangle"></i>
              <strong><?php echo $text_no_sitemap; ?></strong><br>
              <small><?php echo $text_click_generate; ?></small>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
      
      
      <!-- Entities Tab -->
      <div class="tab-pane" id="tab-entities">
        <div class="obs-card">
          <div class="obs-card-header">
            <i class="fa fa-list"></i>
            <h3><?php echo $tab_entities; ?></h3>
          </div>
          <div class="obs-card-body">
            <table class="table obs-entities-table">
              <thead>
                <tr>
                  <th style="width: 180px;"><?php echo $text_entity; ?></th>
                  <th style="width: 120px;"><?php echo $entry_status; ?></th>
                  <th style="width: 100px;"><?php echo $entry_priority; ?></th>
                  <th style="width: 140px;"><?php echo $entry_changefreq; ?></th>
                  <th><?php echo $text_extra; ?></th>
                </tr>
              </thead>
              <tbody>
                <!-- Home -->
                <tr>
                  <td><i class="fa fa-home text-muted"></i> <?php echo $tab_home; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_home_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_home_status" value="1"<?php if ($module_oc_box_sitemap_home_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_home_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_home_status" value="0"<?php if (!$module_oc_box_sitemap_home_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_home_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_home_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_home_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_home_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td class="text-muted">—</td>
                </tr>
                <!-- Products -->
                <tr>
                  <td><i class="fa fa-cube text-muted"></i> <?php echo $tab_products; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_product_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_product_status" value="1"<?php if ($module_oc_box_sitemap_product_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_product_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_product_status" value="0"<?php if (!$module_oc_box_sitemap_product_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_product_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_product_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_product_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_product_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons" title="<?php echo $entry_images; ?>">
                      <label class="btn<?php if ($module_oc_box_sitemap_product_images) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_product_images" value="1"<?php if ($module_oc_box_sitemap_product_images) { ?> checked<?php } ?>> <i class="fa fa-image"></i>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_product_images) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_product_images" value="0"<?php if (!$module_oc_box_sitemap_product_images) { ?> checked<?php } ?>> <i class="fa fa-times"></i>
                      </label>
                    </div>
                  </td>
                </tr>
                <!-- Categories -->
                <tr>
                  <td><i class="fa fa-folder text-muted"></i> <?php echo $tab_categories; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_category_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_category_status" value="1"<?php if ($module_oc_box_sitemap_category_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_category_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_category_status" value="0"<?php if (!$module_oc_box_sitemap_category_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_category_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_category_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_category_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_category_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td class="text-muted">—</td>
                </tr>
                <!-- Information -->
                <tr>
                  <td><i class="fa fa-file-text text-muted"></i> <?php echo $tab_information; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_information_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_information_status" value="1"<?php if ($module_oc_box_sitemap_information_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_information_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_information_status" value="0"<?php if (!$module_oc_box_sitemap_information_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_information_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_information_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_information_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_information_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td class="text-muted">—</td>
                </tr>
                <!-- Manufacturers -->
                <tr>
                  <td><i class="fa fa-industry text-muted"></i> <?php echo $tab_manufacturers; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_manufacturer_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_manufacturer_status" value="1"<?php if ($module_oc_box_sitemap_manufacturer_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_manufacturer_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_manufacturer_status" value="0"<?php if (!$module_oc_box_sitemap_manufacturer_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_manufacturer_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_manufacturer_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_manufacturer_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_manufacturer_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td class="text-muted">—</td>
                </tr>
                <!-- Blog -->
                <?php if ($sitemap_stats['has_blog']) { ?>
                <tr>
                  <td><i class="fa fa-newspaper-o text-muted"></i> <?php echo $tab_blog; ?></td>
                  <td>
                    <div class="obs-toggle" data-toggle="buttons">
                      <label class="btn<?php if ($module_oc_box_sitemap_blog_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_blog_status" value="1"<?php if ($module_oc_box_sitemap_blog_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                      </label>
                      <label class="btn<?php if (!$module_oc_box_sitemap_blog_status) { ?> active<?php } ?>">
                        <input type="radio" name="module_oc_box_sitemap_blog_status" value="0"<?php if (!$module_oc_box_sitemap_blog_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                      </label>
                    </div>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_blog_priority" class="form-control">
                      <?php foreach ($priorities as $priority) { ?>
                      <option value="<?php echo $priority; ?>"<?php if ($module_oc_box_sitemap_blog_priority == $priority) { ?> selected<?php } ?>><?php echo $priority; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td>
                    <select name="module_oc_box_sitemap_blog_changefreq" class="form-control">
                      <?php foreach ($changefreqs as $key => $value) { ?>
                      <option value="<?php echo $key; ?>"<?php if ($module_oc_box_sitemap_blog_changefreq == $key) { ?> selected<?php } ?>><?php echo $value; ?></option>
                      <?php } ?>
                    </select>
                  </td>
                  <td class="text-muted">—</td>
                </tr>
                <?php } ?>
              </tbody>
            </table>
            
            <div class="obs-info-box obs-info-primary" style="margin-top: 15px;">
              <i class="fa fa-info-circle"></i> <?php echo $help_priority; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Hreflang Tab -->
      <div class="tab-pane" id="tab-hreflang">
        <div class="obs-card">
          <div class="obs-card-header">
            <i class="fa fa-globe"></i>
            <h3><?php echo $tab_hreflang; ?></h3>
          </div>
          <div class="obs-card-body">
            <?php if ($sitemap_stats['seo_engine']['type'] == 'seolang') { ?>
            <div class="obs-info-box obs-info-success">
              <i class="fa fa-check-circle"></i> <?php echo $text_seolang_detected; ?><br>
              <small><?php echo $text_seolang_detected_desc; ?></small>
            </div>
            <?php } elseif ($sitemap_stats['seo_engine']['type'] == 'seopro') { ?>
            <div class="obs-info-box obs-info-primary">
              <i class="fa fa-check-circle"></i> <?php echo $text_seopro_detected; ?><br>
              <small><?php echo $text_seopro_detected_desc; ?></small>
            </div>
            <?php } ?>
            
            <div class="obs-form-group">
              <label><?php echo $entry_hreflang_status; ?></label>
              <div class="obs-toggle" data-toggle="buttons">
                <label class="btn<?php if ($module_oc_box_sitemap_hreflang_status) { ?> active<?php } ?>">
                  <input type="radio" name="module_oc_box_sitemap_hreflang_status" value="1"<?php if ($module_oc_box_sitemap_hreflang_status) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                </label>
                <label class="btn<?php if (!$module_oc_box_sitemap_hreflang_status) { ?> active<?php } ?>">
                  <input type="radio" name="module_oc_box_sitemap_hreflang_status" value="0"<?php if (!$module_oc_box_sitemap_hreflang_status) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                </label>
              </div>
              <p class="help-block"><?php echo $help_hreflang; ?></p>
            </div>
            
            <div class="obs-form-group">
              <label><?php echo $entry_hreflang_default; ?></label>
              <select name="module_oc_box_sitemap_hreflang_default" class="form-control">
                <?php foreach ($languages as $language) { ?>
                <option value="<?php echo $language['code']; ?>"<?php if ($module_oc_box_sitemap_hreflang_default == $language['code']) { ?> selected<?php } ?>><?php echo $language['name']; ?></option>
                <?php } ?>
              </select>
              <p class="help-block"><?php echo $help_hreflang_default; ?></p>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Cron Tab -->
      <div class="tab-pane" id="tab-cron">
        <div class="obs-row">
          <div class="obs-col obs-col-6">
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-terminal"></i>
                <h3><?php echo $text_cron_constructor; ?></h3>
              </div>
              <div class="obs-card-body">
                <div class="obs-form-group">
                  <label><?php echo $text_cron_token; ?></label>
                  <div class="obs-input-group">
                    <input type="text" name="module_oc_box_sitemap_cron_token" value="<?php echo $module_oc_box_sitemap_cron_token; ?>" class="form-control" id="input-cron-token" />
                    <button type="button" class="obs-btn obs-btn-primary" id="button-generate-token">
                      <i class="fa fa-refresh"></i>
                    </button>
                  </div>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $text_cron_schedule; ?></label>
                  <select name="module_oc_box_sitemap_cron_schedule" class="form-control" id="select-cron-schedule">
                    <option value="0 3 * * *"<?php if ($module_oc_box_sitemap_cron_schedule == '0 3 * * *') { ?> selected<?php } ?>><?php echo $text_schedule_daily; ?> (03:00)</option>
                    <option value="0 3 * * 0"<?php if ($module_oc_box_sitemap_cron_schedule == '0 3 * * 0') { ?> selected<?php } ?>><?php echo $text_schedule_weekly; ?> (<?php echo $text_sunday; ?> 03:00)</option>
                    <option value="0 */6 * * *"<?php if ($module_oc_box_sitemap_cron_schedule == '0 */6 * * *') { ?> selected<?php } ?>><?php echo $text_schedule_6hours; ?></option>
                    <option value="0 */12 * * *"<?php if ($module_oc_box_sitemap_cron_schedule == '0 */12 * * *') { ?> selected<?php } ?>><?php echo $text_schedule_12hours; ?></option>
                    <option value="custom"<?php if (!in_array($module_oc_box_sitemap_cron_schedule, array('0 3 * * *', '0 3 * * 0', '0 */6 * * *', '0 */12 * * *'))) { ?> selected<?php } ?>><?php echo $text_schedule_custom; ?></option>
                  </select>
                </div>
                
                <div class="obs-form-group">
                  <label><?php echo $text_cron_command; ?></label>
                  <div class="obs-cron-box">
                    <code id="cron-command-display"><?php echo $cron_command; ?></code>
                    <button type="button" class="obs-copy-btn" id="button-copy-cron">
                      <i class="fa fa-clipboard"></i>
                    </button>
                  </div>
                  <input type="hidden" value="<?php echo $cron_command; ?>" id="input-cron-command" />
                </div>
                
                <!-- Інструкція -->
                <div class="obs-info-box obs-info-primary" style="margin-bottom: 20px;">
                  <i class="fa fa-info-circle"></i>
                  <strong><?php echo $text_cron_instruction_title; ?></strong><br>
                  <small><?php echo $text_cron_instruction_desc; ?></small>
                </div>
                
                <!-- Команда для ДОДАВАННЯ в cron -->
                <div class="obs-form-group">
                  <label><i class="fa fa-plus text-success"></i> <?php echo $text_cron_add_label; ?></label>
                  <div class="obs-cron-box">
                    <code id="cron-add-display"><?php echo $cron_add_command; ?></code>
                    <button type="button" class="obs-copy-btn" id="button-add-cron">
                      <i class="fa fa-clipboard"></i>
                    </button>
                  </div>
                  <input type="hidden" id="cron-add-command" value="<?php echo $cron_add_command; ?>" />
                </div>
                
                <!-- Команда для ВИДАЛЕННЯ з cron -->
                <div class="obs-form-group">
                  <label><i class="fa fa-minus text-danger"></i> <?php echo $text_cron_remove_label; ?></label>
                  <div class="obs-cron-box">
                    <code id="cron-remove-display"><?php echo $cron_remove_command; ?></code>
                    <button type="button" class="obs-copy-btn" id="button-remove-cron">
                      <i class="fa fa-clipboard"></i>
                    </button>
                  </div>
                  <input type="hidden" id="cron-remove-command" value="<?php echo $cron_remove_command; ?>" />
                </div>
              </div>
            </div>
          </div>
          
          <div class="obs-col obs-col-6">
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-cogs"></i>
                <h3><?php echo $text_cron_actions; ?></h3>
              </div>
              <div class="obs-card-body">
                <div class="obs-row">
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label><?php echo $text_cron_generate; ?></label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_cron_generate) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_generate" value="1"<?php if ($module_oc_box_sitemap_cron_generate) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_cron_generate) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_generate" value="0"<?php if (!$module_oc_box_sitemap_cron_generate) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label><?php echo $text_cron_audit; ?></label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_cron_audit) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_audit" value="1"<?php if ($module_oc_box_sitemap_cron_audit) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_cron_audit) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_audit" value="0"<?php if (!$module_oc_box_sitemap_cron_audit) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label><?php echo $text_cron_ping; ?></label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_cron_ping) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_ping" value="1"<?php if ($module_oc_box_sitemap_cron_ping) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_cron_ping) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_ping" value="0"<?php if (!$module_oc_box_sitemap_cron_ping) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label><?php echo $text_cron_warmup; ?></label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_cron_warmup) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_warmup" value="1"<?php if ($module_oc_box_sitemap_cron_warmup) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_cron_warmup) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_cron_warmup" value="0"<?php if (!$module_oc_box_sitemap_cron_warmup) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <p class="help-block"><?php echo $text_warmup_help; ?></p>
              </div>
            </div>
            
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-bell"></i>
                <h3><?php echo $text_ping_settings; ?></h3>
              </div>
              <div class="obs-card-body">
                <div class="obs-row">
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label>Google</label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_ping_google) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_ping_google" value="1"<?php if ($module_oc_box_sitemap_ping_google) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_ping_google) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_ping_google" value="0"<?php if (!$module_oc_box_sitemap_ping_google) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="obs-col" style="width: 50%;">
                    <div class="obs-form-group">
                      <label>Bing / Yahoo</label>
                      <div class="obs-toggle" data-toggle="buttons">
                        <label class="btn<?php if ($module_oc_box_sitemap_ping_bing) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_ping_bing" value="1"<?php if ($module_oc_box_sitemap_ping_bing) { ?> checked<?php } ?>> <?php echo $text_yes; ?>
                        </label>
                        <label class="btn<?php if (!$module_oc_box_sitemap_ping_bing) { ?> active<?php } ?>">
                          <input type="radio" name="module_oc_box_sitemap_ping_bing" value="0"<?php if (!$module_oc_box_sitemap_ping_bing) { ?> checked<?php } ?>> <?php echo $text_no; ?>
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="obs-form-group">
                  <label>IndexNow Key</label>
                  <input type="text" name="module_oc_box_sitemap_indexnow_key" value="<?php echo $module_oc_box_sitemap_indexnow_key; ?>" class="form-control" placeholder="<?php echo $text_indexnow_placeholder; ?>" />
                  <p class="help-block"><?php echo $text_indexnow_help; ?></p>
                </div>
              </div>
            </div>
            
            <!-- Cron Status & Controls -->
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-server"></i>
                <h3><?php echo $text_cron_status; ?></h3>
              </div>
              <div class="obs-card-body">
                <div id="cron-status-panel">
                  <div class="obs-info-box obs-info-primary" id="cron-status-loading">
                    <i class="fa fa-spinner fa-spin"></i> <?php echo $text_loading; ?>
                  </div>
                  
                  <div id="cron-status-content" style="display: none;">
                    <!-- Exec Status -->
                    <div class="obs-form-group">
                      <label><?php echo $text_exec_status; ?></label>
                      <div id="exec-status"></div>
                    </div>
                    
                    <!-- Cron Installed -->
                    <div class="obs-form-group">
                      <label><?php echo $text_cron_installed; ?></label>
                      <div id="cron-installed-status"></div>
                    </div>
                    
                    <!-- Last Run -->
                    <div class="obs-form-group">
                      <label><?php echo $text_last_run; ?></label>
                      <div id="cron-last-run">—</div>
                    </div>
                    
                    <!-- Cron Error Alert -->
                    <div id="cron-error-alert" class="alert alert-danger" style="display: none; margin-top: 15px;">
                      <i class="fa fa-exclamation-triangle"></i> <span id="cron-error-message"></span>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="obs-form-group" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="obs-btn obs-btn-success" id="button-cron-install" disabled>
                          <i class="fa fa-plus"></i> <?php echo $text_cron_add; ?>
                        </button>
                        <button type="button" class="obs-btn obs-btn-danger" id="button-cron-remove" disabled>
                          <i class="fa fa-minus"></i> <?php echo $text_cron_remove; ?>
                        </button>
                        <button type="button" class="obs-btn obs-btn-primary" id="button-cron-run">
                          <i class="fa fa-play"></i> <?php echo $text_cron_run_now; ?>
                        </button>
                        <button type="button" class="obs-btn" id="button-cron-refresh">
                          <i class="fa fa-refresh"></i> <?php echo $text_refresh; ?>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Tab Help -->
      <div class="tab-pane" id="tab-help">
        <div class="obs-grid">
          <div class="obs-col obs-col-12">
            <div class="obs-card">
              <div class="obs-card-header">
                <i class="fa fa-book"></i> <?php echo $text_help_title; ?>
              </div>
              <div class="obs-card-body">
                <div class="obs-grid">
                  <div class="obs-col obs-col-8">
                    <h4><i class="fa fa-rocket"></i> <?php echo $text_help_quickstart; ?></h4>
                    <ol class="obs-help-list">
                      <li><?php echo $text_help_step1; ?></li>
                      <li><?php echo $text_help_step2; ?></li>
                      <li><?php echo $text_help_step3; ?></li>
                      <li><?php echo $text_help_step4; ?></li>
                    </ol>
                    
                    <hr style="margin: 20px 0; border-color: #e5e7eb;">
                    
                    <h4><i class="fa fa-cogs"></i> <?php echo $text_help_features; ?></h4>
                    <ul class="obs-help-list">
                      <li><strong><?php echo $text_help_feature_cron; ?></strong> — <?php echo $text_help_feature_cron_desc; ?></li>
                      <li><strong><?php echo $text_help_feature_chunks; ?></strong> — <?php echo $text_help_feature_chunks_desc; ?></li>
                      <li><strong><?php echo $text_help_feature_hreflang; ?></strong> — <?php echo $text_help_feature_hreflang_desc; ?></li>
                      <li><strong><?php echo $text_help_feature_images; ?></strong> — <?php echo $text_help_feature_images_desc; ?></li>
                      <li><strong><?php echo $text_help_feature_seo; ?></strong> — <?php echo $text_help_feature_seo_desc; ?></li>
                    </ul>
                    
                    <hr style="margin: 20px 0; border-color: #e5e7eb;">
                    
                    <h4><i class="fa fa-link"></i> <?php echo $text_help_urls; ?></h4>
                    <table class="table table-bordered" style="margin-top: 10px;">
                      <tr>
                        <td style="width: 150px;"><strong><?php echo $text_help_static_file; ?></strong></td>
                        <td><code style="color: #dc2626;"><?php echo $sitemap_url; ?></code></td>
                      </tr>
                      <tr>
                        <td><strong><?php echo $text_help_dynamic_route; ?></strong></td>
                        <td><code style="color: #dc2626;"><?php echo $sitemap_route_url; ?></code></td>
                      </tr>
                    </table>
                    <p class="help-block"><?php echo $text_help_urls_hint; ?></p>
                    
                    <hr style="margin: 20px 0; border-color: #e5e7eb;">
                    
                    <h4><i class="fa fa-question-circle"></i> <?php echo $text_faq_title; ?></h4>
                    <div class="obs-faq">
                      <div class="obs-faq-item">
                        <strong><?php echo $text_faq_q1; ?></strong>
                        <p><?php echo $text_faq_a1; ?></p>
                      </div>
                      <div class="obs-faq-item">
                        <strong><?php echo $text_faq_q2; ?></strong>
                        <p><?php echo $text_faq_a2; ?></p>
                      </div>
                      <div class="obs-faq-item">
                        <strong><?php echo $text_faq_q3; ?></strong>
                        <p><?php echo $text_faq_a3; ?></p>
                      </div>
                      <div class="obs-faq-item">
                        <strong><?php echo $text_faq_q4; ?></strong>
                        <p><?php echo $text_faq_a4; ?></p>
                      </div>
                      <div class="obs-faq-item">
                        <strong><?php echo $text_faq_q5; ?></strong>
                        <p><?php echo $text_faq_a5; ?></p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="obs-col obs-col-4" style="text-align: center; border-left: 1px solid #e5e7eb; padding-left: 30px;">
                    <div style="font-size: 48px; color: #3b82f6; margin-bottom: 10px;">
                      <i class="fa fa-sitemap"></i>
                    </div>
                    <h3 style="margin: 0 0 5px;">OcBox Sitemap</h3>
                    <p style="color: #6b7280; margin: 0 0 15px;">v1.0.1</p>
                    
                    <p style="font-weight: 600; margin-bottom: 5px;">OcBox Team</p>
                    <p style="color: #6b7280; font-style: italic; margin-bottom: 20px;">With assistance of Magister Yoda</p>
                    
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                      <a href="https://ocbox.com.ua" target="_blank" class="obs-btn obs-btn-primary" style="width: 100%;">
                        <i class="fa fa-globe"></i> ocbox.com.ua
                      </a>
                      <a href="https://opencartforum.com/profile/28634-ocbox/" target="_blank" class="obs-btn" style="width: 100%;">
                        <i class="fa fa-comments"></i> OpenCart Forum
                      </a>
                      <a href="https://t.me/godfatheryoda" target="_blank" class="obs-btn" style="width: 100%;">
                        <i class="fa fa-telegram"></i> @godfatheryoda
                      </a>
                    </div>
                    
                    <hr style="margin: 20px 0; border-color: #e5e7eb;">
                    
                    <p style="margin: 0; color: #6b7280; font-size: 13px;"><?php echo $text_support_desc; ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </form>
  
</div>

<!-- Initialize JS -->
<script type="text/javascript">
(function waitForOcBoxSitemap() {
    if (typeof OcBoxSitemap !== 'undefined') {
        OcBoxSitemap.init({
            generateUrl: '<?php echo addslashes($generate); ?>',
            generateStepUrl: '<?php echo addslashes($generate_step); ?>',
            warmupUrl: '<?php echo addslashes($warmup); ?>',
            cronStatusUrl: '<?php echo addslashes($cron_status_url); ?>',
            cronInstallUrl: '<?php echo addslashes($cron_install_url); ?>',
            cronRemoveUrl: '<?php echo addslashes($cron_remove_url); ?>',
            cronRunUrl: '<?php echo addslashes($cron_run_url); ?>',
            phpPath: '<?php echo addslashes($php_path); ?>',
            cronPath: '<?php echo addslashes($cron_path); ?>',
            textLoading: '<?php echo addslashes($text_loading); ?>',
            textGenerating: '<?php echo addslashes($text_generating); ?>',
            textCopied: '<?php echo addslashes($text_copied); ?>',
            textCronAddInstruction: '<?php echo addslashes($text_cron_add_instruction); ?>',
            textCronRemoveInstruction: '<?php echo addslashes($text_cron_remove_instruction); ?>',
            textYes: '<?php echo addslashes($text_yes); ?>',
            textNo: '<?php echo addslashes($text_no); ?>',
            textAvailable: '<?php echo addslashes($text_available); ?>',
            textNotAvailable: '<?php echo addslashes($text_not_available); ?>',
            textInstalled: '<?php echo addslashes($text_installed); ?>',
            textNotInstalled: '<?php echo addslashes($text_not_installed); ?>',
            textNever: '<?php echo addslashes($text_never); ?>',
            textConfirmRemove: '<?php echo addslashes($text_cron_remove_confirm); ?>'
        });
    } else {
        setTimeout(waitForOcBoxSitemap, 50);
    }
})();
</script>
<?php echo $footer; ?>
