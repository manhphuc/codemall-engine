<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\Jobs;

use Yivic\Codemall_Engine\App\Controllers\Codemall_Engine_Api_Controller;
use Yivic_Base\Foundation\Support\Executable_Trait;
use Illuminate\Support\Facades\Route;

class Register_Codemall_Engine_Api_Routes {
	use Executable_Trait;

	public function handle(): void {
		Route::get( 'codemall-engine', [ Codemall_Engine_Api_Controller::class, 'hello' ] );
	}
}
