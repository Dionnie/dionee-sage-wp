<?php

/**
 * Theme hooks.
 */

namespace App;

function redirect_not_logged_in()
{
    if(is_login()){
        return;
    }
    if (! is_user_logged_in() && !is_page(wc_get_page_id('myaccount'))) {
        $url = add_query_arg(
            'redirect_to',
            $_SERVER['REQUEST_URI'],
            site_url('/my-account/') // your my account url
        );
        wp_redirect(site_url($url));
        exit;
    }
}
add_action('template_redirect', '\App\redirect_not_logged_in');