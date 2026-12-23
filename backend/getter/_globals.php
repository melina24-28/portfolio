<?php

// todo: Hier die Getter für die Globalen Informationen definieren
function get_globals_logo() {
    $logo_id = carbon_get_theme_option('logo'); 
    $logo = get_media_by_id($logo_id);
    return $logo;
}

function get_globals_socials () {
    $socials = carbon_get_theme_option('socials');   
    return array_map (function($item) {
        $item['icon'] = get_media_by_id($item['icon']);
        return $item;
    }, $socials); 
}

function get_globals_footer(): array {
    return [
        'lettering' => carbon_get_theme_option('footer_lettering'),
        'contact_title' => carbon_get_theme_option('footer_contact_title'),
        'email' => carbon_get_theme_option('email'),
        'socials_title' => carbon_get_theme_option('footer_socials_title'),
    ];
}
