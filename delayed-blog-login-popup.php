<?php
/*
Plugin Name: Delayed Blog Login Popup
Description: Forces users to login/register after 5 seconds to continue reading blog posts.
Version: 4.0
Author: Purna Deb Paul
Author URI: www.linkedin.com/in/purna-deb-paul-sanju

*/

if (!defined('ABSPATH')) exit;

/* ===============================
   Enqueue Script
=================================*/
function dblp_enqueue_scripts() {
    if (is_single() && !is_user_logged_in()) {

        wp_enqueue_script('jquery');

        wp_add_inline_script('jquery', '
            jQuery(document).ready(function($) {

                setTimeout(function(){

                    // Show popup with fadeIn and display:flex
                    $("#dblp-overlay").fadeIn("fast", function() {
                        $(this).css("display","flex");
                    });

                    // Lock scroll
                    $("body").addClass("dblp-locked");

                }, 5000); // 5 seconds delay

            });
        ');
    }
}
add_action('wp_enqueue_scripts', 'dblp_enqueue_scripts');

/* ===============================
   Force Redirect After Login
=================================*/
function dblp_force_login_redirect($redirect_to, $request, $user) {

    if (!is_wp_error($user) && isset($_POST["redirect_to"]) && !empty($_POST["redirect_to"])) {
        return esc_url($_POST["redirect_to"]);
    }

    return $redirect_to;
}
add_filter('login_redirect', 'dblp_force_login_redirect', 9999, 3);

/* ===============================
   Popup HTML
=================================*/
function dblp_popup_html() {

    if (is_single() && !is_user_logged_in()) {

        $current_url = get_permalink();
        ?>

        <div id="dblp-overlay">
            <div id="dblp-popup">

                <h3 style="font-size : 34px !important">Login or Register to Continue Reading</h3>

                <?php
                wp_login_form(array(
                    'redirect' => $current_url
                ));
                ?>

                <input type="hidden" name="redirect_to" value="<?php echo esc_url($current_url); ?>" form="loginform" />

                <p style="margin-top:15px;">
                    Not registered?
                    <a href="<?php echo wp_registration_url(); ?>?redirect_to=<?php echo urlencode($current_url); ?>" style="color: #A05525;">
                        Register Here
                    </a>
                </p>

            </div>
        </div>

        <?php
    }
}
add_action('wp_footer', 'dblp_popup_html');

/* ===============================
   Styling
=================================*/
function dblp_styles() {

    if (is_single() && !is_user_logged_in()) {
        ?>

         <style>
            /* Overlay */
            #dblp-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0,0,0,0.8); /* Dark overlay */
                z-index: 999999;
                display: none; /* Start hidden */
                justify-content: center;
                align-items: center;
                padding: 15px; /* Small padding for mobile */
                box-sizing: border-box;
            }

            /* Popup Box */
            #dblp-popup {
                background: #ffffff;
                padding: 30px 25px;
                width: 420px;
                max-width: 100%; /* Full width on mobile */
                border-radius: 14px;
                text-align: center;
                box-shadow: 0 20px 50px rgba(0,0,0,0.4);
                animation: dblpFadeIn 0.3s ease-in-out;
                box-sizing: border-box;
            }

            @keyframes dblpFadeIn {
                from {
                    transform: scale(0.9);
                    opacity: 0;
                }
                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            /* Headings */
            #dblp-popup h3 {
                font-size: 28px;
                margin-bottom: 20px;
            }

            /* Inputs */
            #dblp-popup input[type="text"],
            #dblp-popup input[type="password"] {
                width: 100%;
                padding: 12px;
                margin-bottom: 15px;
                border: 1px solid #ddd;
                border-radius: 6px;
                font-size: 16px;
                box-sizing: border-box;
            }

            #dblp-popup input[type="submit"] {
                width: 100%;
                padding: 12px;
                background: #A05525;
                color: #fff;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-weight: 600;
                font-size: 16px;
                box-sizing: border-box;
            }

            #dblp-popup input[type="submit"]:hover {
                background: #A05525;
            }

            /* Links */
            #dblp-popup a {
                word-break: break-word;
            }

            /* Lock Scroll */
            body.dblp-locked {
                overflow: hidden !important;
            }

            /* Responsive adjustments */
            @media (max-width: 480px) {
                #dblp-popup {
                    padding: 25px 20px;
                    width: 100%;
                    max-width: 95%;
                }

                #dblp-popup h3 {
                    font-size: 22px;
                }

                #dblp-popup input[type="text"],
                #dblp-popup input[type="password"],
                #dblp-popup input[type="submit"] {
                    font-size: 14px;
                    padding: 10px;
                }

                #dblp-popup p {
                    font-size: 14px;
                }
            }
        </style>

        <?php
    }
}
add_action('wp_head', 'dblp_styles');
