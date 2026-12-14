<?php
/**
 * XML-RPC server replacement used when the feature is not needed.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * XML-RPC server that rejects every request.
 */
class Dotalix_XMLRPC_Disabled_Server {

	/**
	 * Answer every XML-RPC request with a small 403 response.
	 */
	public function serve_request(): void {
		status_header( 403 );
		header( 'Content-Type: text/plain; charset=UTF-8' );
		echo 'XML-RPC is disabled.';
		exit;
	}
}
