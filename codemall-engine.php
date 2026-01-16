<?php
/**
 * Plugin Name: Codemall Engine
 * Plugin URI:  https://yivic.com/wp-plugin-codemall-engine/
 * Description: Codemall Engine plugin use Yivic Base for development
 * Author:      dev@yivic.com, manhphucofficial@yahoo.com
 * Author URI:  https://yivic.com/
 * Version:     1.0.0
 * Text Domain: codemall-engine
 */
use Yivic_Base\App\Support\App_Const;
use Yivic\Codemall_Engine\App\WP\Codemall_Engine_WP_Plugin;
use Yivic\Codemall_Engine\App\Support\Codemall_Engine_Helper;

// Update these constants whenever you bump the version
//  We put this constant here for the convenience when bump the version
defined( 'CODEMALL_ENGINE_VERSION' ) || define( 'CODEMALL_ENGINE_VERSION', '1.0.0' );
defined( 'CODEMALL_ENGINE_SLUG' ) || define( 'CODEMALL_ENGINE_SLUG', 'codemall-engine' );

if ( ! class_exists( Codemall_Engine_WP_Plugin::class ) ) {
	require_once __DIR__ . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
}

/**
| We need to check the plugin mandatory requirements first
 */
// It's better to check the prerequisites using the `plugins_loaded`, low priority,
//  rather than the activation hook because there is a case where this plugin is already
//  enabled but then the mandatory prerequisites are disabled after
// We need to use the hook `plugins_loaded` here rather than put to the WP Plugin class
//  because there is the possibility Yivic Base or WooCommerce not loaded
//  and the WP Plugin use the resources from these 2 therefore it may produce errors
add_action(
	'plugins_loaded',
	function () {
		$error_message = '';
		if ( ! Codemall_Engine_Helper::check_yivic_base_plugin() ) {
			$error_message .= $error_message ? '<br />' : '';
			$error_message .= sprintf( __( 'Plugin <strong>%s</strong> is required.', 'yivic-base' ), 'Yivic Base' );
		}

		if ( $error_message ) {
			add_action(
				'admin_notices',
				function () use ( $error_message ) {
					$error_message = sprintf(
							__( 'Plugin <strong>%s</strong> is disabled.', 'yivic-base' ),
							'Codemall Engine'
						) . '<br />' . $error_message;

					?>
					<div class="notice notice-warning is-dismissible">
						<p><?php echo esc_html( $error_message ); ?></p>
					</div>
					<?php
				}
			);
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
			deactivate_plugins( plugin_basename( __FILE__ ) );
		}

		/**
		| We initiate the plugin later
		 */
		if ( Codemall_Engine_Helper::check_mandatory_prerequisites() ) {
			// We register Codemall_Engine_WP_Plugin as a Service Provider
			add_action(
				App_Const::ACTION_WP_APP_LOADED,
				function () {
					Codemall_Engine_WP_Plugin::init_with_wp_app(
						CODEMALL_ENGINE_SLUG,
						__DIR__,
						plugin_dir_url( __FILE__ )
					);
				}
			);
		}
	},
	-111
);
