<?php
defined( 'ABSPATH' ) or die( "you do not have access to this page!" );

/**
 * Change the banner configuration based on the consenttype.
 * @param array $data
 *
 * @return array
 */

function cmplz_change_banner_consenttype_based( $data ) {
    if (COMPLIANZ::$geoip->geoip_enabled()) {
        $consenttype      = COMPLIANZ::$geoip->consenttype();
        if ( $consenttype === 'optout' ) {
            $data['consenttype'] = 'optin';
        }
    }
    return $data;
}
add_filter('cmplz_ajax_loaded_banner_data', 'cmplz_change_banner_consenttype_based');