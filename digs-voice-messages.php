<?php
/**
 * Plugin Name:       DIGS Voice Messages
 * Plugin URI:        https://digsapps.com/voice-messages
 * Description:       Let visitors leave you a voice message from any page. Each message arrives with a written transcript.
 * Version:           1.0.1
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            DIGS LLC
 * Author URI:        https://digsapps.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       digs-voice-messages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIGS_VM_ORIGIN', 'https://voice-messages.ike-kennedy-474.workers.dev' );

function digs_vm_options() {
	$o = get_option( 'digs_vm_options', array() );
	return is_array( $o ) ? $o : array();
}

/** The site ID from the owner's digsapps.com account, or '' when not set. */
function digs_vm_site_id() {
	$o  = digs_vm_options();
	$id = isset( $o['site_id'] ) ? (string) $o['site_id'] : '';
	return preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $id ) ? $id : '';
}

/** Loads the DIGS widget script once, with the site ID it needs. */
function digs_vm_enqueue() {
	if ( ! wp_script_is( 'digs-voice-messages', 'enqueued' ) ) {
		wp_enqueue_script( 'digs-voice-messages', DIGS_VM_ORIGIN . '/widget.js', array(), '1.0.1', array( 'strategy' => 'async', 'in_footer' => true ) );
	}
}

add_filter( 'wp_script_attributes', function ( $attrs ) {
	if ( isset( $attrs['id'] ) && 'digs-voice-messages-js' === $attrs['id'] ) {
		$attrs['data-digs-site'] = digs_vm_site_id();
	}
	return $attrs;
} );

/** Shortcode [digs_voice_messages]: shows the recorder where it is placed. */
add_shortcode( 'digs_voice_messages', function () {
	if ( ! digs_vm_site_id() ) {
		return current_user_can( 'manage_options' ) ? '<p>' . esc_html__( 'Add your DIGS site ID under Settings to show this here.', 'digs-voice-messages' ) . '</p>' : '';
	}
	digs_vm_enqueue();
	return '<voice-messages></voice-messages>';
} );

/** The floating button on every page, if the owner turned it on. */
add_action( 'wp_footer', function () {
	$o = digs_vm_options();
	if ( ! empty( $o['floating'] ) && digs_vm_site_id() ) {
		digs_vm_enqueue();
		echo '<voice-messages-button></voice-messages-button>';
	}
} );

/** Lets digsapps.com confirm this site is yours when you press "Check my site" (nothing is sent anywhere). */
add_action( 'wp_head', function () {
	if ( digs_vm_site_id() ) {
		echo '<meta name="digs-site" content="' . esc_attr( digs_vm_site_id() ) . '">' . "\n";
	}
} );

/* Settings page: Settings > DIGS Voice Messages. */
add_action( 'admin_menu', function () {
	add_options_page( 'DIGS Voice Messages', 'DIGS Voice Messages', 'manage_options', 'digs-voice-messages', 'digs_vm_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'digs-voice-messages', 'digs_vm_options', array( 'type' => 'array', 'sanitize_callback' => 'digs_vm_sanitize', 'default' => array() ) );
	add_settings_section( 'digs_vm_main', '', '__return_false', 'digs-voice-messages' );
	add_settings_field( 'digs_vm_site_id', __( 'DIGS site ID', 'digs-voice-messages' ), function () {
		$o = digs_vm_options();
		printf( '<input type="text" class="regular-text code" name="digs_vm_options[site_id]" value="%s" placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx">', esc_attr( isset( $o['site_id'] ) ? $o['site_id'] : '' ) );
		/* translators: %s: link to the DIGS account page. */
		echo '<p class="description">' . wp_kses_post( sprintf( __( 'Sign in at <a href="%s" target="_blank" rel="noopener">digsapps.com</a>, add this website, and copy its site ID.', 'digs-voice-messages' ), 'https://digsapps.com/account' ) ) . '</p>';
	}, 'digs-voice-messages', 'digs_vm_main' );
	add_settings_field( 'digs_vm_floating', __( 'Floating button', 'digs-voice-messages' ), function () {
		$o = digs_vm_options();
		printf( '<label><input type="checkbox" name="digs_vm_options[floating]" value="1" %s> %s</label>', checked( ! empty( $o['floating'] ), true, false ), esc_html__( 'Show a round record button in the corner of every page', 'digs-voice-messages' ) );
	}, 'digs-voice-messages', 'digs_vm_main' );
} );

function digs_vm_sanitize( $in ) {
	$out = array();
	$id  = isset( $in['site_id'] ) ? strtolower( trim( sanitize_text_field( $in['site_id'] ) ) ) : '';
	if ( '' !== $id && ! preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $id ) ) {
		add_settings_error( 'digs_vm_options', 'site_id', __( 'That doesn\'t look like a DIGS site ID. Copy it from your digsapps.com account.', 'digs-voice-messages' ) );
		$id = '';
	}
	$out['site_id'] = $id;
	$out['floating'] = empty( $in['floating'] ) ? 0 : 1;
	return $out;
}

function digs_vm_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html( get_admin_page_title() ) . '</h1>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'digs-voice-messages' );
	do_settings_sections( 'digs-voice-messages' );
	submit_button();
	echo '</form>';
	/* translators: %s: link to the DIGS dashboard. */
	echo '<p>' . wp_kses_post( sprintf( __( 'Place <code>[digs_voice_messages]</code> on any page or post to show the recorder there. Manage messages from your <a href="%s" target="_blank" rel="noopener">DIGS dashboard</a>.', 'digs-voice-messages' ), 'https://digsapps.com/account' ) ) . '</p>';
	echo '</div>';
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=digs-voice-messages' ) ) . '">' . esc_html__( 'Settings', 'digs-voice-messages' ) . '</a>' );
	return $links;
} );
