<?php
/**
 * Plugin Name: EzyWe LMS (Headless CMS)
 * Description: Course management, SEO/schema, enquiries and the REST API that powers the EzyWe React frontend.
 * Version:     1.0.0
 * Author:      EzyWe
 * Text Domain: ezywe-lms
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'EZL_VERSION', '1.0.0' );
define( 'EZL_DIR', plugin_dir_path( __FILE__ ) );
define( 'EZL_URL', plugin_dir_url( __FILE__ ) );

require_once EZL_DIR . 'includes/post-types.php';
require_once EZL_DIR . 'includes/course-fields.php';
require_once EZL_DIR . 'includes/batch-schedule.php';
require_once EZL_DIR . 'includes/cache.php';
require_once EZL_DIR . 'includes/settings.php';
require_once EZL_DIR . 'includes/page-fields.php';
require_once EZL_DIR . 'includes/data.php';
require_once EZL_DIR . 'includes/menu-fields.php';
require_once EZL_DIR . 'includes/post-fields.php';
require_once EZL_DIR . 'includes/seo.php';
require_once EZL_DIR . 'includes/api.php';
require_once EZL_DIR . 'includes/enquiries.php';
require_once EZL_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, function () {
	ezl_register_types();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
