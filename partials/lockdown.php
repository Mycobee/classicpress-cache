<div class="wpsc-card">
<a name='lockdown'></a>
	<fieldset class="options">
	<h4><?php _e( 'Lock Down:', 'classicpress-cache' ); ?> <?php echo $wp_lock_down == '0' ? '<span style="color:red">' . __( 'Disabled', 'classicpress-cache' ) . '</span>' : '<span style="color:green">' . __( 'Enabled', 'classicpress-cache' ) . '</span>'; ?></h4>
	<p><?php _e( 'Prepare your server for an expected spike in traffic by enabling the lock down. When this is enabled, new comments on a post will not refresh the cached static files.', 'classicpress-cache' ); ?></p>
	<p><?php _e( 'Developers: Make your plugin lock down compatible by checking the "WPLOCKDOWN" constant. The following code will make sure your plugin respects the WPLOCKDOWN setting.', 'classicpress-cache' ); ?>
	<blockquote><code>if( defined( 'WPLOCKDOWN' ) && constant( 'WPLOCKDOWN' ) ) {
		&nbsp;&nbsp;&nbsp;&nbsp;echo "<?php _e( 'Sorry. My blog is locked down. Updates will appear shortly', 'classicpress-cache' ); ?>";
		}</code></blockquote>
<?php
if( $wp_lock_down == '1' ) {
	?><p><?php _e( 'ClassicPress is locked down. Super Cache static files will not be deleted when new comments are made.', 'classicpress-cache' ); ?></p><?php
} else {
	?><p><?php _e( 'ClassicPress is not locked down. New comments will refresh Super Cache static files as normal.', 'classicpress-cache' ); ?></p><?php
}
$new_lockdown =  $wp_lock_down == '1' ? '0' : '1';
$new_lockdown_desc =  $wp_lock_down == '1' ? __( 'Disable', 'classicpress-cache' ) : __( 'Enable', 'classicpress-cache' );
echo '<form name="wp_lock_down" action="' . esc_url_raw( add_query_arg( 'tab', 'settings', $admin_url ) . '#lockdown' ) . '" method="post">';
echo "<input type='hidden' name='wp_lock_down' value='{$new_lockdown}' />";
echo '<div class="submit"><input class="button-primary" type="submit" ' . SUBMITDISABLED . ' value="' . esc_attr( $new_lockdown_desc . ' ' . __( 'Lock Down', 'classicpress-cache' ) ) . '" /></div>';
wp_nonce_field( 'wp-cache' );
echo '</form>';

?></fieldset><?php
if( $cache_enabled == true && $super_cache_enabled == true ) {
?><a name='direct'></a>
	<fieldset class="options">
	<h4><?php _e( 'Directly Cached Files', 'classicpress-cache' ); ?></h4><?php

	$cached_direct_pages = wpsc_update_direct_pages();

$readonly = '';
if( !is_writeable_ACLSafe( ABSPATH ) ) {
	$readonly = 'READONLY';
	?><p style='padding:0 8px;color:#9f6000;background-color:#feefb3;border:1px solid #9f6000;'><strong><?php _e( 'Warning!', 'classicpress-cache' ); ?></strong> <?php printf( __( 'You must make %s writable to enable this feature. As this is a security risk, please make it read-only after your page is generated.', 'classicpress-cache' ), ABSPATH ); ?></p><?php
} else {
	$abspath_stat = stat(ABSPATH . '/');
	$abspath_mode = decoct( $abspath_stat[ 'mode' ] & 0777 );
	if ( substr( $abspath_mode, -2 ) == '77' ) {
		?><p style='padding:0 8px;color:#9f6000;background-color:#feefb3;border:1px solid #9f6000;'><strong><?php _e( 'Warning!', 'classicpress-cache' ); ?></strong> <?php printf( __( '%s is writable. Please make it readonly after your page is generated as this is a security risk.', 'classicpress-cache' ), ABSPATH ); ?></p><?php
	}
}
echo '<form name="direct_page" action="' . esc_url_raw( add_query_arg( 'tab', 'settings', $admin_url ) . '#direct' ) . '" method="post">';
if( is_array( $cached_direct_pages ) ) {
	$out = '';
	foreach( $cached_direct_pages as $page ) {
		if( $page == '' )
			continue;
		$generated = '';
		if( is_file( ABSPATH . $page . '/index.html' ) )
			$generated = '<input class="button-secondary" type="Submit" name="deletepage" value="' . $page . '">';
		$out .= "<tr><td><input type='text' $readonly name='direct_pages[]' size='30' value='$page' /></td><td>$generated</td></tr>";
	}
	if( $out != '' ) {
		?><table><tr><th><?php _e( 'Existing direct page', 'classicpress-cache' ); ?></th><th><?php _e( 'Delete cached file', 'classicpress-cache' ); ?></th></tr><?php
		echo "$out</table>";
	}
}

if ( 'READONLY' !== $readonly ) {
	echo esc_html__( 'Add direct page:', 'classicpress-cache' ) . '<input type="text" name="new_direct_page" size="30" value="" />';
}
echo '<p>' . sprintf(
	esc_html__( 'Directly cached files are files created directly off %s where your blog lives. This feature is only useful if you are expecting a major Digg or Slashdot level of traffic to one post or page.', 'classicpress-cache' ),
	esc_attr( ABSPATH )
) . '</p>';
if ( 'READONLY' !== $readonly ) {
	echo '<p>' . sprintf( __( 'For example: to cache <em>%1$sabout/</em>, you would enter %1$sabout/ or /about/. The cached file will be generated the next time an anonymous user visits that page.', 'classicpress-cache' ),
		esc_attr( trailingslashit( get_option( 'home' ) ) )
	) . '</p>';
	echo '<p>' . esc_html__( 'Make the textbox blank to remove it from the list of direct pages and delete the cached file.', 'classicpress-cache' ) . '</p>';

	echo '<div class="submit"><input class="button-primary" type="submit" ' . SUBMITDISABLED . ' value="' . esc_attr__( 'Update Direct Pages', 'classicpress-cache' ) . '" /></div>';
}
wp_nonce_field( 'wp-cache' );
echo '</form>';
?>
	</fieldset>
<?php
} // if $super_cache_enabled
echo '</div>';
