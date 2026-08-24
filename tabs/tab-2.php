<?php
/**
 * Tab: Sample
 *
 * This file returns an array with 'title' and 'content'.
 */

return array(
	'title'   => __( 'Paso 2', 'wp-dashboard' ),
	'content' => do_shortcode('[wp-appointment services="servicio"]', 'wp-dashboard' ) . '</p>',
);