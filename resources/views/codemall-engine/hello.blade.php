<?php
use Yivic\Codemall_Engine\App\WP\Codemall_Engine_WP_Plugin;
?>@extends('codemall-engine::codemall-engine/layout')

@section('content')
	<p>
		<?php
		echo esc_html(
			sprintf(
				__( 'Hello from %s plugin.', 'yivic-base' ),
				Codemall_Engine_WP_Plugin::wp_app_instance()->get_name(),
			)
		);
		?>
	</p>
@endsection
