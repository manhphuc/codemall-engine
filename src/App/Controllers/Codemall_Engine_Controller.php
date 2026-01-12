<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\Controllers;

use Yivic\Codemall_Engine\App\WP\Codemall_Engine_WP_Plugin;
use Yivic_Base\Foundation\Http\Base_Controller;

class Codemall_Engine_Controller extends Base_Controller {
	public function hello( Codemall_Engine_WP_Plugin $codemall_engine_wp_plugin ) {
		return $codemall_engine_wp_plugin->view( 'codemall-engine/hello' );
	}
}
