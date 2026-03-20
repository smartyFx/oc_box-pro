/**
 * OCBox Sitemap - Admin JavaScript
 */

var OcBoxSitemap = {
    config: {},
    
    init: function(config) {
        this.config = config;
        this.bindEvents();
        this.updateCronCommand();
        this.loadCronStatus();
        this.restoreActiveTab();
    },
    
    bindEvents: function() {
        var self = this;
        
        // Tab change - save to localStorage
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            var tabId = $(e.target).attr('href');
            localStorage.setItem('oc_box_sitemap_active_tab', tabId);
        });
        
        // Form submit - save tab to hidden input
        $('#form-sitemap').on('submit', function() {
            var activeTab = localStorage.getItem('oc_box_sitemap_active_tab');
            if (activeTab) {
                if (!$('#input-active-tab').length) {
                    $(this).append('<input type="hidden" id="input-active-tab" name="active_tab" value="' + activeTab + '">');
                } else {
                    $('#input-active-tab').val(activeTab);
                }
            }
        });
        
        // Generate sitemap
        $('#button-generate').on('click', function() {
            self.generateSitemap($(this));
        });
        
        // Warmup cache
        $('#button-warmup').on('click', function() {
            self.warmupCache($(this));
        });
        
        // Generate token
        $('#button-generate-token').on('click', function() {
            self.generateToken();
        });
        
        // Copy cron command
        $('#button-copy-cron').on('click', function() {
            self.copyToClipboard($('#input-cron-command').val(), $(this));
        });
        
        // Add to cron
        $('#button-add-cron').on('click', function() {
            self.copyToClipboard($('#cron-add-command').val(), $(this));
        });
        
        // Remove from cron
        $('#button-remove-cron').on('click', function() {
            self.copyToClipboard($('#cron-remove-command').val(), $(this));
        });
        
        // Schedule change
        $('#select-cron-schedule').on('change', function() {
            self.updateCronCommand();
        });
        
        // Token change
        $('#input-cron-token').on('input', function() {
            self.updateCronCommand();
        });
        
        // Cron status buttons
        $('#button-cron-install').on('click', function() {
            self.cronInstall($(this));
        });
        
        $('#button-cron-remove').on('click', function() {
            self.cronRemove($(this));
        });
        
        $('#button-cron-run').on('click', function() {
            self.cronRunNow($(this));
        });
        
        $('#button-cron-refresh').on('click', function() {
            self.loadCronStatus();
        });
    },
    
    loadCronStatus: function() {
        var self = this;
        
        if (!this.config.cronStatusUrl) {
            $('#cron-status-loading').hide();
            $('#cron-status-content').show();
            $('#exec-status').html('<span class="label label-warning">URL not configured</span>');
            return;
        }
        
        $('#cron-status-loading').show();
        $('#cron-status-content').hide();
        
        $.ajax({
            url: this.config.cronStatusUrl,
            type: 'GET',
            dataType: 'json',
            timeout: 10000,
            success: function(json) {
                $('#cron-status-loading').hide();
                $('#cron-status-content').show();
                
                // Exec status
                if (json.exec_available) {
                    $('#exec-status').html('<span class="label label-success"><i class="fa fa-check"></i> ' + self.config.textAvailable + '</span>');
                    $('#button-cron-install').prop('disabled', false);
                    $('#button-cron-remove').prop('disabled', false);
                } else {
                    $('#exec-status').html('<span class="label label-danger"><i class="fa fa-times"></i> ' + self.config.textNotAvailable + '</span>');
                    if (json.error) {
                        $('#exec-status').append('<br><small class="text-muted">' + json.error + '</small>');
                    }
                }
                
                // Cron installed
                if (json.cron_installed) {
                    $('#cron-installed-status').html('<span class="label label-success"><i class="fa fa-check"></i> ' + self.config.textInstalled + '</span>');
                    $('#button-cron-install').hide();
                    $('#button-cron-remove').show();
                } else {
                    $('#cron-installed-status').html('<span class="label label-warning"><i class="fa fa-times"></i> ' + self.config.textNotInstalled + '</span>');
                    $('#button-cron-install').show();
                    $('#button-cron-remove').hide();
                }
                
                // Last run
                if (json.last_run) {
                    $('#cron-last-run').html('<span class="text-success">' + json.last_run + '</span>');
                } else {
                    $('#cron-last-run').html('<span class="text-muted">' + self.config.textNever + '</span>');
                }
            },
            error: function(xhr, status, error) {
                $('#cron-status-loading').hide();
                $('#cron-status-content').show();
                var errMsg = error || status || 'Unknown error';
                if (xhr.responseText) {
                    errMsg += ' - ' + xhr.responseText.substring(0, 100);
                }
                $('#exec-status').html('<span class="label label-danger">Error: ' + errMsg + '</span>');
            }
        });
    },
    
    cronInstall: function(btn) {
        var self = this;
        var originalHtml = btn.html();
        
        // Hide previous error
        $('#cron-error-alert').hide();
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: this.config.cronInstallUrl,
            type: 'POST',
            dataType: 'json',
            success: function(json) {
                btn.html(originalHtml);
                
                if (json.error) {
                    $('#cron-error-message').html(json.error);
                    $('#cron-error-alert').show();
                    btn.prop('disabled', false);
                } else if (json.success) {
                    $('#cron-error-alert').hide();
                    self.showAlert('success', json.message);
                    self.loadCronStatus();
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                $('#cron-error-message').html('AJAX Error: ' + error);
                $('#cron-error-alert').show();
            }
        });
    },
    
    cronRemove: function(btn) {
        var self = this;
        var originalHtml = btn.html();
        
        if (!confirm(this.config.textConfirmRemove)) {
            return;
        }
        
        // Hide previous error
        $('#cron-error-alert').hide();
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
        
        $.ajax({
            url: this.config.cronRemoveUrl,
            type: 'POST',
            dataType: 'json',
            success: function(json) {
                btn.html(originalHtml);
                
                if (json.error) {
                    $('#cron-error-message').html(json.error);
                    $('#cron-error-alert').show();
                    btn.prop('disabled', false);
                } else if (json.success) {
                    $('#cron-error-alert').hide();
                    self.showAlert('success', json.message);
                    self.loadCronStatus();
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                $('#cron-error-message').html('Error: ' + error);
                $('#cron-error-alert').show();
            }
        });
    },
    
    cronRunNow: function(btn) {
        var self = this;
        var originalHtml = btn.html();
        
        $('#cron-error-alert').hide();
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + this.config.textGenerating);
        
        $.ajax({
            url: this.config.cronRunUrl,
            type: 'POST',
            dataType: 'json',
            timeout: 600000,
            success: function(json) {
                btn.prop('disabled', false).html(originalHtml);
                
                if (json.error) {
                    $('#cron-error-message').html(json.error);
                    $('#cron-error-alert').show();
                } else if (json.success) {
                    $('#cron-error-alert').hide();
                    self.showAlert('success', json.success);
                    self.loadCronStatus();
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                $('#cron-error-message').html('AJAX Error: ' + error);
                $('#cron-error-alert').show();
            }
        });
    },
    
    generateSitemap: function(btn) {
        var self = this;
        var originalHtml = btn.html();
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + this.config.textLoading);
        
        $.ajax({
            url: this.config.generateUrl,
            type: 'GET',
            dataType: 'json',
            timeout: 600000,
            success: function(json) {
                btn.prop('disabled', false).html(originalHtml);
                
                if (json.error) {
                    self.showAlert('danger', json.error);
                } else if (json.success) {
                    self.showAlert('success', json.success);
                    if (json.stats) {
                        self.updateStats(json.stats);
                    }
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                self.showAlert('danger', 'Error: ' + error);
            }
        });
    },
    
    warmupCache: function(btn) {
        var self = this;
        var originalHtml = btn.html();
        
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> ' + this.config.textLoading);
        
        $.ajax({
            url: this.config.warmupUrl,
            type: 'GET',
            dataType: 'json',
            success: function(json) {
                btn.prop('disabled', false).html(originalHtml);
                
                if (json.error) {
                    self.showAlert('danger', json.error);
                } else if (json.success) {
                    self.showAlert('success', json.success);
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).html(originalHtml);
                self.showAlert('danger', 'Error: ' + error);
            }
        });
    },
    
    generateToken: function() {
        var chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        var token = '';
        for (var i = 0; i < 32; i++) {
            token += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        $('#input-cron-token').val(token);
        this.updateCronCommand();
    },
    
    updateCronCommand: function() {
        var schedule = $('#select-cron-schedule').val();
        var token = $('#input-cron-token').val();
        
        if (schedule === 'custom') {
            schedule = '* * * * *';
        }
        
        var command = schedule + ' ' + this.config.phpPath + ' ' + this.config.cronPath + ' --action=all --token=' + token + ' > /dev/null 2>&1';
        $('#input-cron-command').val(command);
        $('#cron-command-display').text(command);
        
        // Update add/remove commands
        var addCmd = "(crontab -l 2>/dev/null | grep -v 'oc_box_sitemap'; echo '" + command + "') | crontab -";
        var removeCmd = "crontab -l 2>/dev/null | grep -v 'oc_box_sitemap' | crontab -";
        
        $('#cron-add-command').val(addCmd);
        $('#cron-remove-command').val(removeCmd);
        
        // Update display
        $('#cron-add-display').text(addCmd);
        $('#cron-remove-display').text(removeCmd);
    },
    
    copyToClipboard: function(text, btn) {
        var temp = $('<textarea>');
        $('body').append(temp);
        temp.val(text).select();
        document.execCommand('copy');
        temp.remove();
        
        var originalHtml = btn.html();
        btn.html('<i class="fa fa-check"></i> ' + this.config.textCopied);
        setTimeout(function() {
            btn.html(originalHtml);
        }, 2000);
    },
    
    showAlert: function(type, message) {
        var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible">' +
            '<i class="fa fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' +
            message +
            '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
            '</div>';
        
        $('.obs-content .alert').remove();
        $('.obs-content').prepend(alertHtml);
        
        setTimeout(function() {
            $('.obs-content .alert').fadeOut(function() {
                $(this).remove();
            });
        }, 5000);
    },
    
    updateStats: function(stats) {
        if (stats.total_urls) {
            $('.obs-stats-value').text(stats.total_urls);
        }
    },
    
    restoreActiveTab: function() {
        var activeTab = localStorage.getItem('oc_box_sitemap_active_tab');
        if (activeTab) {
            var tabLink = $('a[href="' + activeTab + '"]');
            if (tabLink.length) {
                tabLink.tab('show');
            }
        }
    }
};
