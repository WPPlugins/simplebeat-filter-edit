<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    die('uninstall file error');
}

delete_option('simpbeatfe_current_edit');
delete_option('simpbeatfe_status');
delete_option('simpbeatfe_notice_id');
delete_option('simpbeatfe_pr_offset');
