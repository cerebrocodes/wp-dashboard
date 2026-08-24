<?php
/**
 * Main class for the WP Dashboard plugin.
 *
 * @package WP_Dashboard
 */

class WP_Dashboard {

    /**
     * Conditional debug logging.
     *
     * @param string $message
     * @param int    $level  1=Errors, 2=Info, 3=Trace.
     */
    private static function debug_log( $message, $level = 2 ) {
        if ( WP_DASHBOARD_DEBUG_LEVEL >= $level && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( 'WP Dashboard: ' . $message );
        }
    }

    /**
     * Shortcode handler.
     *
     * Usage: [wp-dashboard slug="dashboard-slug" style="folder-name"]
     *
     * @param array $atts
     * @return string
     */
    public static function shortcode_output( $atts ) {
        self::debug_log( 'Shortcode [wp-dashboard] called.', 3 );

        $atts = shortcode_atts(
            array(
                'slug'  => '',       // taxonomy slug
                'style' => 'default',
            ),
            $atts,
            'wp-dashboard'
        );

        $style_slug = sanitize_key( $atts['style'] );
        $dashboard_slug = sanitize_title( $atts['slug'] );

        self::debug_log( 'Style: ' . $style_slug . ', Dashboard slug: ' . $dashboard_slug, 3 );

        if ( empty( $dashboard_slug ) ) {
            self::debug_log( 'No dashboard slug specified.', 1 );
            return '<p>' . esc_html__( 'No dashboard specified. Use slug="your-dashboard".', 'wp-dashboard' ) . '</p>';
        }

        // Enqueue assets
        self::enqueue_assets( $style_slug );

        // Query tabs
        $tabs_data = self::get_tabs_by_dashboard( $dashboard_slug );

        if ( empty( $tabs_data ) ) {
            self::debug_log( 'No tabs found for dashboard: ' . $dashboard_slug, 1 );
            return '<p>' . esc_html__( 'No tabs found for this dashboard.', 'wp-dashboard' ) . '</p>';
        }

        return self::render_dashboard( $tabs_data );
    }

    /**
     * Query tabs belonging to a dashboard taxonomy term, ordered by meta.
     *
     * @param string $dashboard_slug
     * @return array  Array of [ 'slug' => unique, 'title' => ..., 'content' => ... ]
     */
    private static function get_tabs_by_dashboard( $dashboard_slug ) {
        $query = new WP_Query( array(
            'post_type'      => 'tab',
            'posts_per_page' => -1,
            'orderby'        => 'meta_value_num',
            'meta_key'       => '_tab_order',
            'order'          => 'ASC',
            'tax_query'      => array(
                array(
                    'taxonomy' => 'dashboard',
                    'field'    => 'slug',
                    'terms'    => $dashboard_slug,
                ),
            ),
            'no_found_rows'  => true,
            'post_status'    => 'publish',
        ) );

        $tabs = array();

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $slug = get_post_field( 'post_name', get_the_ID() );
                $tabs[ $slug ] = array(
                    'title'   => get_the_title(),
                    'content' => apply_filters( 'the_content', get_the_content() ), // full content with filters
                );
            }
            wp_reset_postdata();
        }

        return $tabs;
    }

	/**
	 * Render the full dashboard HTML.
	 *
	 * @param array $tabs_data Associative array of slug => data.
	 * @return string
	 */
    private static function render_dashboard( $tabs_data ) {
        $first_slug = array_key_first( $tabs_data );
        ob_start();
        ?>
        <div class="wp-dashboard" role="tablist" aria-label="<?php esc_attr_e( 'Dashboard Tabs', 'wp-dashboard' ); ?>">
            <ul class="wp-dashboard-tabs">
                <?php foreach ( $tabs_data as $slug => $data ) : ?>
                    <li role="presentation">
                        <button
                            role="tab"
                            aria-selected="<?php echo ( $slug === $first_slug ) ? 'true' : 'false'; ?>"
                            aria-controls="wp-dashboard-tab-<?php echo esc_attr( $slug ); ?>"
                            class="wp-dashboard-tab-btn <?php echo ( $slug === $first_slug ) ? 'active' : ''; ?>"
                            data-tab="<?php echo esc_attr( $slug ); ?>"
                        >
                            <?php echo esc_html( $data['title'] ); ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="wp-dashboard-content">
                <?php foreach ( $tabs_data as $slug => $data ) : ?>
                    <div
                        role="tabpanel"
                        id="wp-dashboard-tab-<?php echo esc_attr( $slug ); ?>"
                        class="wp-dashboard-tab-panel <?php echo ( $slug === $first_slug ) ? 'active' : ''; ?>"
                    >
                        <?php echo $data['content']; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

	/**
	 * Enqueue the CSS and JS for the chosen style.
	 *
	 * Falls back to the default style if the requested folder doesn't exist
	 * or if a file is missing.
	 *
	 * @param string $style_slug The folder name inside /styles/.
	 */
	private static function enqueue_assets( $style_slug ) {
		$style_dir         = WP_DASHBOARD_PATH . 'styles/' . $style_slug . '/';
		$default_style_dir = WP_DASHBOARD_PATH . 'styles/default/';

		// CSS: use custom if exists, otherwise default.
		$css_file = $style_dir . 'style.css';
		if ( file_exists( $css_file ) ) {
			$css_url = WP_DASHBOARD_URL . 'styles/' . $style_slug . '/style.css';
		} else {
			$css_url = WP_DASHBOARD_URL . 'styles/default/style.css';
		}
		wp_enqueue_style( 'wp-dashboard-style', $css_url, array(), WP_DASHBOARD_VERSION );

		// JS: prefer custom, fall back to default.
		$js_file = $style_dir . 'script.js';
		if ( file_exists( $js_file ) ) {
			$js_url = WP_DASHBOARD_URL . 'styles/' . $style_slug . '/script.js';
		} else {
			$js_url = WP_DASHBOARD_URL . 'styles/default/script.js';
		}
		wp_enqueue_script( 'wp-dashboard-script', $js_url, array(), WP_DASHBOARD_VERSION, true );
	}
}