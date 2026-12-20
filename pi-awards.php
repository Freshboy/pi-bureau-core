<?php
/**
 * Awards Nomination Form & Management
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register Nominations custom post type (admin only, not public)
 */
function pib_register_nomination_cpt() {
    $labels = array(
        'name'               => 'Nominations',
        'singular_name'      => 'Nomination',
        'menu_name'          => 'Nominations',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Nomination',
        'edit_item'          => 'Review Nomination',
        'view_item'          => 'View Nomination',
        'search_items'       => 'Search Nominations',
        'not_found'          => 'No nominations found',
    );

    register_post_type( 'pib_nomination', array(
        'labels'          => $labels,
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-awards',
        'supports'        => array( 'title', 'editor' ),
        'capability_type' => 'post',
    ) );
}
add_action( 'init', 'pib_register_nomination_cpt' );

/**
 * Shortcode: [pib_nomination_form]
 */
function pib_nomination_form_shortcode() {
    $message = '';

    if ( isset( $_POST['pib_nom_submit'] ) && wp_verify_nonce( $_POST['pib_nom_nonce'], 'pib_nom_submit' ) ) {
        $nominee  = sanitize_text_field( $_POST['pib_nominee'] ?? '' );
        $category = sanitize_text_field( $_POST['pib_category'] ?? '' );
        $company  = sanitize_text_field( $_POST['pib_company'] ?? '' );
        $email    = sanitize_email( $_POST['pib_email'] ?? '' );
        $reason   = sanitize_textarea_field( $_POST['pib_reason'] ?? '' );

        if ( $nominee && $category && $email ) {
            $post_id = wp_insert_post( array(
                'post_type'    => 'pib_nomination',
                'post_status'  => 'pending',
                'post_title'   => $nominee . ' — ' . $category,
                'post_content' => $reason,
                'meta_input'   => array(
                    '_pib_nominee'  => $nominee,
                    '_pib_category' => $category,
                    '_pib_company'  => $company,
                    '_pib_email'    => $email,
                ),
            ) );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                $message = '<div class="pib-notice pib-success">Thank you — your nomination has been submitted for review.</div>';
            } else {
                $message = '<div class="pib-notice pib-error">Something went wrong. Please try again.</div>';
            }
        } else {
            $message = '<div class="pib-notice pib-error">Please fill in all required fields (Nominee, Category, Email).</div>';
        }
    }

    ob_start();
    echo $message;
    ?>
    <form method="post" class="pib-nomination-form">
        <?php wp_nonce_field( 'pib_nom_submit', 'pib_nom_nonce' ); ?>
        <p>
            <label>Nominee Name *</label>
            <input type="text" name="pib_nominee" required>
        </p>
        <p>
            <label>Award Category *</label>
            <select name="pib_category" required>
                <option value="">Select a category…</option>
                <option>Best New Developer</option>
                <option>Investor of the Year</option>
                <option>Rising Star</option>
                <option>Property Educator of the Year</option>
            </select>
        </p>
        <p>
            <label>Company</label>
            <input type="text" name="pib_company">
        </p>
        <p>
            <label>Your Email *</label>
            <input type="email" name="pib_email" required>
        </p>
        <p>
            <label>Why should they win? *</label>
            <textarea name="pib_reason" rows="4" required></textarea>
        </p>
        <p>
            <button type="submit" name="pib_nom_submit" class="pib-btn">Submit Nomination</button>
        </p>
    </form>
    <style>
        .pib-nomination-form { max-width: 600px; background: #1C1F26; padding: 28px; border-radius: 14px; border: 1px solid rgba(212,175,55,0.25); }
        .pib-nomination-form label { display: block; color: #F5F5F0; font-weight: 600; margin-bottom: 6px; }
        .pib-nomination-form input, .pib-nomination-form select, .pib-nomination-form textarea { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(212,175,55,0.3); background: #0B132B; color: #F5F5F0; }
        .pib-nomination-form .pib-btn { background: #D4AF37; color: #0B132B; border: none; padding: 12px 24px; border-radius: 999px; font-weight: 700; cursor: pointer; }
        .pib-notice { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .pib-success { background: rgba(212,175,55,0.15); color: #D4AF37; }
        .pib-error { background: rgba(255,0,0,0.15); color: #ff8080; }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode( 'pib_nomination_form', 'pib_nomination_form_shortcode' );

/**
 * Show nomination details in admin edit screen
 */
function pib_nomination_meta_box() {
    add_meta_box( 'pib_nom_details', 'Nomination Details', function( $post ) {
        $fields = array(
            'Nominee'  => get_post_meta( $post->ID, '_pib_nominee', true ),
            'Category' => get_post_meta( $post->ID, '_pib_category', true ),
            'Company'  => get_post_meta( $post->ID, '_pib_company', true ),
            'Email'    => get_post_meta( $post->ID, '_pib_email', true ),
        );
        echo '<table style="width:100%;">';
        foreach ( $fields as $label => $value ) {
            echo '<tr><td style="font-weight:600;padding:6px 0;">' . esc_html( $label ) . '</td><td>' . esc_html( $value ) . '</td></tr>';
        }
        echo '</table>';
    }, 'pib_nomination', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'pib_nomination_meta_box' );