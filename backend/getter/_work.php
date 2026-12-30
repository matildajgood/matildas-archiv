<?php

// -> Alle Angaben einer Arbeit in der Form, die das Frontend braucht
function get_work(int $id): array
{
    $field = fn (string $name) => is_carbon_fields_active() ? carbon_get_post_meta($id, $name) : '';
    $types = get_the_terms($id, 'work_type') ?: [];
    $companies = get_the_terms($id, 'work_company') ?: [];
    $date = $field('date') ? strtotime($field('date')) : false;
    $type = $types[0]->slug ?? '';
    // Mappe, in der die Arbeit liegt: Farbe (und Sprungmarke) und Name
    $folders = [
        'produktion' => ['key' => 'produktionen', 'label' => 'Produktionen'],
        'social-media' => ['key' => 'social-media', 'label' => 'Social Media'],
        'journalismus' => ['key' => 'journalismus', 'label' => 'Journalismus'],
    ];

    return [
        'id' => $id,
        'slug' => get_post_field('post_name', $id),
        'title' => get_the_title($id),
        'url' => get_permalink($id),
        'folder' => $folders[$type] ?? $folders['produktion'],
        'company' => implode(', ', wp_list_pluck($companies, 'name')),
        'date' => $date ? gmdate($field('date_year_only') ? 'Y' : 'd.m.Y', $date) : '',
        'image' => $field('preview_image') ? get_media_by_id($field('preview_image'), 'l') : false,
        'credit' => $field('photo_credit'),
        'role' => $field('role'),
        'text' => $field('text'),
        'link' => $field('original_link'),
        'link_label' => $type === 'journalismus' ? 'Artikel lesen' : 'Original ansehen',
    ];
}

// -> Alle Arbeiten eines Typs, sortiert nach dem Feld «Reihenfolge»,
//    bei gleicher Zahl kommt die neuste Arbeit zuerst
function get_works_by_type(int $term_id): array
{
    if (!$term_id) {
        return [];
    }
    $ids = get_posts([
        'post_type' => 'work',
        'numberposts' => -1,
        'fields' => 'ids',
        'meta_key' => '_date',
        'orderby' => ['menu_order' => 'ASC', 'meta_value' => 'DESC'],
        'tax_query' => [['taxonomy' => 'work_type', 'terms' => $term_id]],
    ]);
    return array_map('get_work', $ids);
}
