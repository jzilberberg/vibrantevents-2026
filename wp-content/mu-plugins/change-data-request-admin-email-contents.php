<?php
/**
 * MU-Plugin Name: Complianz Data Request — Admin Email Enhancer
 * Description: Adds requester name/email to the admin notification email. Optional subject-body cleanup and subject annotation.
 */

defined( 'ABSPATH' ) || exit;

/** ==============================
 * CONFIG
 * ============================== */
// Remove the subject line from the email body (Complianz prepends it)
$cmplz_remove_subject_from_body = false;

// Append requester info to the admin notification email body
$cmplz_append_requester_to_admin_email = true;

// Also append requester email to the SUBJECT (e.g. “… — user@example.com”)
$cmplz_append_requester_to_subject = false;

// (Optional) customize the admin notification subject/message texts via gettext
$cmplz_customize_texts = false;

/** ==============================
 * OPTIONAL: Customize subject/message strings via gettext
 * ============================== */
if ( $cmplz_customize_texts ) {
    add_filter( 'gettext', function( $translated, $text, $domain ) {
        if ( $domain === 'complianz-gdpr' ) {
            if ( $text === 'You have received a new data request on %s' ) {
                return 'New data request received on %s';
            }
            if ( $text === 'Please check the data request on %s' ) {
                return 'Please review the data request at %s';
            }
        }
        return $translated;
    }, 20, 3 );
}

/** ==============================
 * Capture requester data when the Complianz REST endpoint is called
 * We store it briefly in transients to use moments later in wp_mail.
 * ============================== */
add_filter( 'rest_request_before_callbacks', function( $response, $server, $request ) {
    $route  = $request->get_route();
    $method = $request->get_method();

    // Matches /complianz/v1/datarequests (with or without trailing slash)
    if ( strtoupper($method) === 'POST' && preg_match('#^/complianz/v1/datarequests/?$#', $route) ) {
        $params = $request->get_json_params();

        $requester_email = isset($params['cmplz_datarequest_email']) ? sanitize_email($params['cmplz_datarequest_email']) : '';
        $requester_name  = isset($params['cmplz_datarequest_name'])  ? sanitize_text_field($params['cmplz_datarequest_name']) : '';
        $region          = isset($params['cmplz_datarequest_region'])? sanitize_title($params['cmplz_datarequest_region']) : 'us';

        if ( $requester_email ) {
            set_transient( 'cmplz_last_requester_email', $requester_email, 10 * MINUTE_IN_SECONDS );
            set_transient( 'cmplz_last_requester_name',  $requester_name,  10 * MINUTE_IN_SECONDS );
            set_transient( 'cmplz_last_requester_region',$region,          10 * MINUTE_IN_SECONDS );

            // Build a human-readable list of selected actions
            $selected = array();
            $option_keys = array(
                'global_optout','cross_context','limit_sensitive',
                'request_for_access','right_to_be_forgotten','right_to_data_portability'
            );
            foreach ( $option_keys as $key ) {
                if ( isset($params['cmplz_datarequest_'.$key]) && intval($params['cmplz_datarequest_'.$key]) === 1 ) {
                    $selected[] = $key;
                }
            }
            set_transient( 'cmplz_last_requester_selected', $selected, 10 * MINUTE_IN_SECONDS );
        }
    }
    return $response;
}, 10, 3 );

/** ==============================
 * Modify the outgoing admin notification email
 * ============================== */
add_filter( 'wp_mail', function( $args ) use (
    $cmplz_remove_subject_from_body,
    $cmplz_append_requester_to_admin_email,
    $cmplz_append_requester_to_subject
) {
    if ( empty($args['subject']) || empty($args['message']) ) {
        return $args;
    }

    $subject_lc = strtolower( $args['subject'] );

    // Heuristic: apply only to Complianz admin notification emails
    $is_cmplz_admin_notice =
        // Original or customized subject usually contains "data request"
        ( strpos( $subject_lc, 'data request' ) !== false )
        // and commonly the body contains "Please check/review the data request"
        || ( strpos( strtolower($args['message']), 'data request' ) !== false );

    if ( ! $is_cmplz_admin_notice ) {
        return $args;
    }

    // Optionally remove the subject line that Complianz prepends in the message body
    if ( $cmplz_remove_subject_from_body ) {
        // Remove "<subject><br />" at start if present
        $subject = $args['subject'];
        $args['message'] = preg_replace(
            '#^\s*' . preg_quote($subject, '#') . '\s*<br\s*/?>#i',
            '',
            $args['message'],
            1
        );
    }

    // Append requester details (captured from REST) to the email body
    if ( $cmplz_append_requester_to_admin_email ) {
        $req_email   = get_transient( 'cmplz_last_requester_email' );
        $req_name    = get_transient( 'cmplz_last_requester_name' );
        $req_region  = get_transient( 'cmplz_last_requester_region' );
        $req_actions = get_transient( 'cmplz_last_requester_selected' );

        if ( $req_email ) {
            // Build actions list from slugs to pretty labels (fallback: slug)
            $labels = array(
                'global_optout'             => 'Global opt-out',
                'cross_context'             => 'Do not sell my info',
                'limit_sensitive'           => 'Limit sensitive data',
                'request_for_access'        => 'Request for access',
                'right_to_be_forgotten'     => 'Right to be Forgotten',
                'right_to_data_portability' => 'Right to Data Portability',
            );
            $actions_html = '';
            if ( is_array($req_actions) && !empty($req_actions) ) {
                $items = array();
                foreach ( $req_actions as $slug ) {
                    $items[] = esc_html( isset($labels[$slug]) ? $labels[$slug] : $slug );
                }
                $actions_html = '<strong>Requested actions: </strong>'.implode('</li><li>', $items);
            }

            $block  = '<br /><br /><hr /><br />';
            $block .= '<strong>Requester details:</strong><br />';
            if ( $req_name )   { $block .= '<strong>Name:</strong> '.esc_html($req_name).'<br />'; }
            $block .= '<strong>Email:</strong> '.esc_html($req_email).'<br />';
            if ( $req_region ) { $block .= '<strong>Region:</strong> '.esc_html($req_region).'<br />'; }
            $block .= $actions_html;

            // Append block at the end of the message
            $args['message'] .= $block;

            // Optionally annotate the SUBJECT too
            if ( $cmplz_append_requester_to_subject && strpos($args['subject'], $req_email) === false ) {
                $args['subject'] .= ' — ' . $req_email;
            }
        }
    }

    return $args;
}, 10, 1 );