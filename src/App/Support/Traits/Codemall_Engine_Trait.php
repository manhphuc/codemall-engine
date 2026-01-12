<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\Support\Traits;

use Yivic\Codemall_Engine\App\WP\Codemall_Engine_WP_Plugin;
use Illuminate\Contracts\Container\BindingResolutionException;

trait Codemall_Engine_Trait {
	/**
	 *
	 * @return Codemall_Engine_WP_Plugin
	 * @throws BindingResolutionException
	 */
	public function codemall_engine_wp_plugin(): Codemall_Engine_WP_Plugin {
		return Codemall_Engine_WP_Plugin::wp_app_instance();
	}
}
