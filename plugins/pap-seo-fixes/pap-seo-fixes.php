<?php
/**
 * Plugin Name: PAP SEO Fixes
 * Description: Samakan og:url dengan canonical Yoast (halaman paginasi /page/N/), sajikan file kunci IndexNow untuk Ahrefs, dan arahkan tautan penulis ke halaman About (arsip penulis dimatikan di Yoast). Dibuat 2026-11-05.
 * Version: 1.2.0
 * Author: Pandawa Amerta
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'wpseo_opengraph_url', function ( $url, $presentation = null ) {
	if ( is_object( $presentation ) && ! empty( $presentation->canonical ) ) {
		return $presentation->canonical;
	}
	return $url;
}, 10, 2 );

// Arsip penulis dimatikan di Yoast (dialihkan 301 ke beranda), jadi tautan "Oleh <penulis>"
// di setiap artikel menjadi tautan redirect. Arahkan ke halaman About agar langsung 200
// dan slug penulis (berasal dari alamat email) tidak tampil di HTML publik.
add_filter( 'author_link', function () {
	return home_url( '/about/' );
}, 20 );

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
