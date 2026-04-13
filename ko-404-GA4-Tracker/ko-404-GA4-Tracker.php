<?php
/**
 * Plugin Name: KO 404 GA4 Tracker
 * Description: Sends a GA4 event called "404_error" with the bad URL and referrer whenever a visitor lands on a 404 page.
 * Version: 1.0.0
 * Author: KO
 */

if ( ! defined( 'ABSPATH' ) ) exit; // No direct access

class KO_404_GA4_Tracker {

    public function __construct() {
        add_action( 'wp_footer', [ $this, 'inject_tracking_script' ] );
    }

    public function inject_tracking_script() {
        if ( is_404() ) {
            $bad_url  = ( is_ssl() ? "https://" : "http://" ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            ?>
            <script>
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
              event: "404_error",
              page_location: "<?php echo esc_js( $bad_url ); ?>",
              page_referrer: document.referrer,
              page_title: "404 Page Not Found"
            });

            // If gtag.js is present, send directly too
            if (typeof gtag === "function") {
              gtag('event', '404_error', {
                'event_category': 'Error',
                'event_label': "<?php echo esc_js( $bad_url ); ?>",
                'page_referrer': document.referrer
              });
            }
            </script>
            <?php
        }
    }
}

new KO_404_GA4_Tracker();