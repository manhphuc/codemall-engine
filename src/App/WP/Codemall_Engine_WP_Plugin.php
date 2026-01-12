<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\WP;

use Yivic\Codemall_Engine\App\Jobs\Register_Codemall_Engine_Api_Routes;
use Yivic\Codemall_Engine\App\Jobs\Register_Codemall_Engine_Routes;
use Yivic\Codemall_Engine\App\Jobs\Write_Meta_Tag;
use Yivic_Base\Deps\Illuminate\Contracts\Container\BindingResolutionException;
use Yivic_Base\Foundation\WP\WP_Plugin;

class Codemall_Engine_WP_Plugin extends WP_Plugin {
	/**
	 * All hooks should be registered here, inside this method
	 * @return void
	 * @throws BindingResolutionException
	 */
	public function manipulate_hooks(): void {
		add_action( 'wp_head', [ $this, 'add_meta_tag' ] );

		// We must call the methods `register_routes` and `register_api_routes` here
		wp_app()->register_routes( [ $this, 'register_routes' ] );
		wp_app()->register_api_routes( [ $this, 'register_api_routes' ] );
	}

	public function get_name(): string {
		return 'Codemall Engine';
	}

	public function get_version(): string {
		return CODEMALL_ENGINE_VERSION;
	}

	public function add_meta_tag(): void {
		// We use this class in the method body to avoid the loading of the class to the memory
		//  the job class is only loaded when the hook actually fires
		Write_Meta_Tag::execute_now(
			[
				'version' => CODEMALL_ENGINE_VERSION,
			]
		);
	}

	public function register_routes(): void {
		Register_Codemall_Engine_Routes::execute_now();
	}

	public function register_api_routes(): void {
		Register_Codemall_Engine_Api_Routes::execute_now();
	}
}
