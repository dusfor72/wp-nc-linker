<?php
/**
 * Development only: trust the system CA store, which contains the development CA, and allow the
 * development Nextcloud on its internal Docker address.
 *
 * TLS verification stays on; only the trusted CA bundle is changed.
 *
 * @package WpNcLinker
 */

declare(strict_types=1);

add_filter(
	'wpncl_ca_bundle',
	static fn (): string => '/etc/ssl/certs/ca-certificates.crt'
);

// The development Nextcloud (nextcloud.test) has a private Docker network address.
add_filter( 'wpncl_allow_internal_nextcloud', '__return_true' );
