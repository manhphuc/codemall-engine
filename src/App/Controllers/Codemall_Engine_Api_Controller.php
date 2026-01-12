<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\Controllers;

use Yivic_Base\Foundation\Http\Base_Controller;
use Illuminate\Http\JsonResponse;

class Codemall_Engine_Api_Controller extends Base_Controller {
	public function hello(): JsonResponse {
		return wp_app_response()->json(
			[
				'message' => 'Welcome to Codemall Engine API',
			]
		);
	}
}
