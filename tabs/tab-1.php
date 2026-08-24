<?php
/**
 * Tab: Sample
 *
 * This file returns an array with 'title' and 'content'.
 */

return array(
	'title'   => __( 'Tab 1', 'wp-dashboard' ),
	'content' => do_shortcode( 'Content of the Tab', 'wp-dashboard' ),
);