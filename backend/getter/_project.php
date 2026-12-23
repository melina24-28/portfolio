<?php

function get_project_by_id(int $id): array {
    //-> collect data
    $title = get_the_title($id);
    $image_id = carbon_get_post_meta($id, 'image');
    $image = get_media_by_id($image_id);
    $lead = carbon_get_post_meta($id, 'lead');
    $description = carbon_get_post_meta($id, 'description');
    $text = carbon_get_post_meta($id, 'text');
    $year = carbon_get_post_meta($id, 'year');
    $link = get_permalink($id);
    //-> Detailseite: ohne eigene Angaben gelten Titel und Bild des Projekts
    $detail_title = carbon_get_post_meta($id, 'detail_title') ?: $title;
    $detail_image_id = carbon_get_post_meta($id, 'detail_image') ?: $image_id;
    //-> Grosse Bildversion, weil das Bild einen grossen Teil des Bildschirms füllt
    $detail_image = get_media_by_id($detail_image_id, 'xl');
    //-> load project_category (Projekte ohne Kategorie liefern eine leere Liste)
    $terms = get_the_terms($id, 'project_category');
    $project_categories = is_array($terms) ? array_map(function($item) {
        return $item->name;
    }, $terms) : [];
    //-> return data
    return [
        'title' => $title,
        'image' => $image,
        'lead' => $lead,
        'description' => $description,
        'text' => $text,
        'year' => $year,
        'project_categories' => $project_categories,
        'link' => $link,
        'detail_title' => $detail_title,
        'detail_image' => $detail_image,
    ];
}

// -> Alle veröffentlichten Projekte mit ihren Kategorien laden, die neusten zuerst
function get_all_projects(): array {
    $ids = get_posts([
        'post_type' => 'project',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
        'fields' => 'ids',
    ]);
    return array_map(function($id) {
        $terms = get_the_terms($id, 'project_category');
        return [
            'id' => $id,
            // -> z.B. ['fotografie' => 'Fotografie']
            'categories' => is_array($terms) ? array_column($terms, 'name', 'slug') : [],
        ];
    }, $ids);
}
