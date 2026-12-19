<?php
/**
 * Plugin Name: PI Bureau Core
 * Description: Custom post types, shortcodes and functionality for Property Investors Bureau.
 * Version: 1.0.0
 * Author: Your Name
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
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'menu_icon'          => 'dashicons-calendar-alt',
        'rewrite'            => array( 'slug' => 'events' ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'pib_event', $args );
}
add_action( 'init', 'pib_register_event_cpt' );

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
        $output .= '<article class="pib-event-card">';
        $output .= '<h3>' . esc_html( get_the_title() ) . '</h3>';
        $output .= '<div>' . wp_kses_post( get_the_excerpt() ) . '</div>';
        $output .= '<a href="' . esc_url( get_permalink() ) . '">Reserve Seat</a>';
        $output .= '</article>';
    }
    $output .= '</div>';
    wp_reset_postdata();

    return $output;
}
add_shortcode( 'pib_events', 'pib_events_shortcode' );