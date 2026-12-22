<?php
// Run with php -d zend.assertions=1 -d assert.exception=1 .github/test-csv.php
if ( 'cli' !== PHP_SAPI || '1' !== ini_get( 'zend.assertions' ) || ! ini_get( 'assert.exception' ) ) {
	exit( 1 );
}
define( 'ABSPATH', dirname( __DIR__ ) . '/' );
require ABSPATH . 'includes/class-khrlscm-mailer.php';

function khrlscm_parse_sample( $text ) {
	$path = tempnam( sys_get_temp_dir(), 'csv' );
	try {
		file_put_contents( $path, $text );
		return KHRLSCM_Mailer::read( $path );
	} finally {
		unlink( $path );
	}
}

$body     = "name,email,email_status\r\nTest,user@example.invalid,sent\r\n\r\nOther,next@example.invalid,\r\n";
$baseline = khrlscm_parse_sample( $body );
assert( 1 === $baseline['email'] && 2 === $baseline['status'] && 2 === count( $baseline['rows'] ) );
foreach ( [ "\n", "\r\n\r\n", "\xEF\xBB\xBF\r\n", "\xEF\xBB\xBF" ] as $prefix ) {
	assert( khrlscm_parse_sample( $prefix . $body ) === $baseline );
}
assert( null === khrlscm_parse_sample( "\n\r\n" ) );
assert( null === khrlscm_parse_sample( '' ) );
assert( "one\n\ntwo" === khrlscm_parse_sample( "name,email\n\"one\n\ntwo\",user@example.invalid\n" )['rows'][0][0] );
assert( [ [ '', '' ] ] === khrlscm_parse_sample( "name,email\n,\n" )['rows'] );
echo PHP_VERSION, " PASS\n";
