<?php
/**
 * Plugin Name: PI Bureau Core
 * Description: Custom post types, shortcodes and functionality for Property Investors Bureau.
 * Version: 1.0.0
 * Author: Harry Tekena
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pib_register_event_cpt() {
    $labels = array(
        'name'               => 'Events',
        'singular_name'      => 'Event',
        'add_new'            => 'Add New Event',
        'add_new_item'       => 'Add New Event',
        'edit_item'          => 'Edit Event',
        'new_item'           => 'New Event',
        'view_item'          => 'View Event',
        'search_items'       => 'Search Events',
        'not_found'          => 'No events found',
        'not_found_in_trash' => 'No events found in Trash',
        'menu_name'          => 'Events',
    );

    $args = array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-calendar-alt',
        'rewrite'      => array( 'slug' => 'events' ),
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest' => true,
    );

    register_post_type( 'pib_event', $args );
}
add_action( 'init', 'pib_register_event_cpt' );

function pib_event_meta_box() {
    add_meta_box(
        'pib_event_details',
        'Event Details (Date, City, Ticket Price)',
        'pib_event_meta_box_html',
        'pib_event',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'pib_event_meta_box' );

function pib_event_meta_box_html( $post ) {
    $date  = get_post_meta( $post->ID, '_pib_event_date', true );
    $city  = get_post_meta( $post->ID, '_pib_event_city', true );
    $price = get_post_meta( $post->ID, '_pib_event_price', true );
    wp_nonce_field( 'pib_event_save', 'pib_event_nonce' );
    ?>
    <p>
        <label><strong>Date:</strong></label><br>
        <input type="date" name="pib_event_date" value="<?php echo esc_attr( $date ); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong>City:</strong></label><br>
        <input type="text" name="pib_event_city" value="<?php echo esc_attr( $city ); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong>Ticket Price (£):</strong></label><br>
        <input type="number" step="0.01" name="pib_event_price" value="<?php echo esc_attr( $price ); ?>" style="width:100%;">
    </p>
    <?php
}

function pib_event_save_meta( $post_id ) {
    if ( ! isset( $_POST['pib_event_nonce'] ) || ! wp_verify_nonce( $_POST['pib_event_nonce'], 'pib_event_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    if ( isset( $_POST['pib_event_date'] ) ) {
        update_post_meta( $post_id, '_pib_event_date', sanitize_text_field( $_POST['pib_event_date'] ) );
    }
    if ( isset( $_POST['pib_event_city'] ) ) {
        update_post_meta( $post_id, '_pib_event_city', sanitize_text_field( $_POST['pib_event_city'] ) );
    }
    if ( isset( $_POST['pib_event_price'] ) ) {
        update_post_meta( $post_id, '_pib_event_price', sanitize_text_field( $_POST['pib_event_price'] ) );
    }
}
add_action( 'save_post', 'pib_event_save_meta' );

function pib_events_shortcode() {
    $query = new WP_Query( array(
        'post_type'      => 'pib_event',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
    ) );

    if ( ! $query->have_posts() ) {
        return '<p>No upcoming events at this time.</p>';
    }

    $output = '<div class="pib-events-grid">';
    while ( $query->have_posts() ) {
        $query->the_post();
        $date  = get_post_meta( get_the_ID(), '_pib_event_date', true );
        $city  = get_post_meta( get_the_ID(), '_pib_event_city', true );
        $price = get_post_meta( get_the_ID(), '_pib_event_price', true );

        $output .= '<article class="pib-event-card">';
        $output .= '<h3>' . esc_html( get_the_title() ) . '</h3>';
        $output .= '<p><strong>Date:</strong> ' . esc_html( $date ) . '</p>';
        $output .= '<p><strong>City:</strong> ' . esc_html( $city ) . '</p>';
        $output .= '<p><strong>Ticket:</strong> £' . esc_html( $price ) . '</p>';
        $output .= '<a class="pib-btn" href="' . esc_url( get_permalink() ) . '">Reserve Seat</a>';
        $output .= '</article>';
    }
    $output .= '</div>';
    wp_reset_postdata();

    return $output;
}
add_shortcode( 'pib_events', 'pib_events_shortcode' );

function pib_events_styles() {
    echo '<style>
        .pib-events-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin: 24px 0; }
        .pib-event-card { background: #1C1F26; color: #F5F5F0; border: 1px solid rgba(212,175,55,0.25); border-radius: 14px; padding: 24px; }
        .pib-event-card h3 { color: #F5F5F0; margin: 0 0 12px; font-size: 1.15rem; }
        .pib-event-card p { color: #c7c9cf; margin: 4px 0; font-size: 0.9rem; }
        .pib-btn { display: inline-block; margin-top: 14px; padding: 10px 18px; border: 1px solid #D4AF37; border-radius: 999px; color: #D4AF37; text-decoration: none; font-weight: 600; }
        .pib-btn:hover { background: #D4AF37; color: #0B132B; }
    </style>';
}
add_action( 'wp_head', 'pib_events_styles' );
require_once plugin_dir_path( __FILE__ ) . 'pi-awards.php';