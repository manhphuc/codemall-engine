<?php

declare(strict_types=1);

namespace Yivic\Codemall_Engine\App\Support\Traits;

use Yivic\Codemall_Engine\App\WP\Codemall_Engine_WP_Plugin;

trait Codemall_Engine_Trans_Trait {
	// phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
	protected function __( $untranslated_message ): string {
		// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
		return __( $untranslated_message, 'codemall-engine' );
	}
}
