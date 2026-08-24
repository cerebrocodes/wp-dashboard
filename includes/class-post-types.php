<?php
/**
 * Register custom post type "Tab" and taxonomy "Dashboard"
 *
 * @package WP_Dashboard
 */

class WP_Dashboard_Post_Types {

    /**
     * Hook everything on init.
     */
    public static function register() {
        add_action( 'init', array( __CLASS__, 'register_post_type' ) );
        add_action( 'init', array( __CLASS__, 'register_taxonomy' ) );
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
        add_action( 'save_post_tab', array( __CLASS__, 'save_tab_order' ) );
    }

    /**
     * Register the "Tab" custom post type.
     */
    public static function register_post_type() {
        $labels = array(
            'name'               => _x( 'Tabs', 'post type general name', 'wp-dashboard' ),
            'singular_name'      => _x( 'Tab', 'post type singular name', 'wp-dashboard' ),
            'add_new_item'       => __( 'Add New Tab', 'wp-dashboard' ),
            'edit_item'          => __( 'Edit Tab', 'wp-dashboard' ),
            'new_item'           => __( 'New Tab', 'wp-dashboard' ),
            'view_item'          => __( 'View Tab', 'wp-dashboard' ),
            'search_items'       => __( 'Search Tabs', 'wp-dashboard' ),
            'not_found'          => __( 'No tabs found', 'wp-dashboard' ),
            'not_found_in_trash' => __( 'No tabs found in Trash', 'wp-dashboard' ),
        );

        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'has_archive'         => true,
            'supports'            => array( 'title', 'editor', 'author', 'revisions' ),
            'rewrite'             => array( 'slug' => 'tabs' ),
            'menu_icon'           => 'dashicons-welcome-widgets-menus',  // pick any icon
            'capability_type'     => 'tab',
            'capabilities'        => array(
                'edit_post'          => 'edit_tab',
                'read_post'          => 'read_tab',
                'delete_post'        => 'delete_tab',
                'edit_posts'         => 'edit_tabs',
                'edit_others_posts'  => 'edit_others_tabs',
                'publish_posts'      => 'publish_tabs',
                'read_private_posts' => 'read_private_tabs',
                'create_posts'       => 'edit_tabs',
            ),
            'map_meta_cap'        => true,
            'show_in_rest'        => true,            // enables REST API (Gutenberg)
        );

        register_post_type( 'tab', $args );
    }

    /**
     * Register the "Dashboard" taxonomy.
     */
    public static function register_taxonomy() {
        $labels = array(
            'name'          => _x( 'Dashboards', 'taxonomy general name', 'wp-dashboard' ),
            'singular_name' => _x( 'Dashboard', 'taxonomy singular name', 'wp-dashboard' ),
            'search_items'  => __( 'Search Dashboards', 'wp-dashboard' ),
            'all_items'     => __( 'All Dashboards', 'wp-dashboard' ),
            'edit_item'     => __( 'Edit Dashboard', 'wp-dashboard' ),
            'update_item'   => __( 'Update Dashboard', 'wp-dashboard' ),
            'add_new_item'  => __( 'Add New Dashboard', 'wp-dashboard' ),
            'new_item_name' => __( 'New Dashboard Name', 'wp-dashboard' ),
            'menu_name'     => __( 'Dashboards', 'wp-dashboard' ),
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => true,            // like categories
            'public'            => true,
            'show_in_rest'      => true,
            'rewrite'           => array( 'slug' => 'dashboard' ),
        );

        register_taxonomy( 'dashboard', array( 'tab' ), $args );
    }

    /**
     * Add meta box for tab order.
     */
    public static function add_meta_boxes() {
        add_meta_box(
            'wp_dashboard_tab_order',
            __( 'Order of Appearance', 'wp-dashboard' ),
            array( __CLASS__, 'render_order_meta_box' ),
            'tab',
            'side',
            'default'
        );
    }

    /**
     * Render the order meta box.
     */
    public static function render_order_meta_box( $post ) {
        $order = get_post_meta( $post->ID, '_tab_order', true );
        wp_nonce_field( 'wp_dashboard_tab_order', 'wp_dashboard_tab_order_nonce' );
        ?>
        <p>
            <label for="tab_order"><?php esc_html_e( 'Tab order (lower numbers first)', 'wp-dashboard' ); ?></label>
            <input type="number" id="tab_order" name="tab_order" value="<?php echo esc_attr( $order ); ?>" step="1" min="0" style="width:100%;" />
        </p>
        <?php
    }

    /**
     * Save the tab order meta.
     */
    public static function save_tab_order( $post_id ) {
        if ( ! isset( $_POST['wp_dashboard_tab_order_nonce'] ) ) {
            return;
        }
        if ( ! wp_verify_nonce( $_POST['wp_dashboard_tab_order_nonce'], 'wp_dashboard_tab_order' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_tab', $post_id ) ) {
            return;
        }
        if ( isset( $_POST['tab_order'] ) ) {
            update_post_meta( $post_id, '_tab_order', intval( $_POST['tab_order'] ) );
        } else {
            delete_post_meta( $post_id, '_tab_order' );
        }
    }
}