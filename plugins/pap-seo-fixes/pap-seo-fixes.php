<?php
/**
 * Plugin Name: PAP SEO Fixes
 * Description: Samakan og:url dengan canonical Yoast (halaman paginasi /page/N/) dan sajikan file kunci IndexNow untuk Ahrefs. Dibuat 2026-11-05.
 * Version: 1.1.2
 * Author: Pandawa Amerta
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'wpseo_opengraph_url', function ( $url, $presentation = null ) {
	if ( is_object( $presentation ) && ! empty( $presentation->canonical ) ) {
		return $presentation->canonical;
	}
	return $url;
}, 10, 2 );

// Kunci IndexNow dari Ahrefs (publik menurut desain IndexNow): https://pandawaamerta.co.id/<kunci>.txt
add_action( 'init', function () {
	$keys = array( 'z15643j8u6qxyjxqze6tajufu5vh4gfh', 'x8v7reutvssr5v7cr5g843ns1zz91wtb' );
	$path = strtok( $_SERVER['REQUEST_URI'] ?? '', '?' );
	foreach ( $keys as $k ) {
		if ( '/' . $k . '.txt' === $path ) {
			header( 'Content-Type: text/plain; charset=utf-8' );
			header( 'X-Robots-Tag: noindex' );
			echo $k;
			exit;
		}
	}
}, 0 );
