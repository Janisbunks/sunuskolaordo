<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

/**
 * Data for the global inner-page hero (sections.hero → x-ds.page-hero):
 * title, subtitle, breadcrumb trail and optional per-page background image.
 */
class Hero extends Composer
{
    protected static $views = [
        'sections.hero',
    ];

    public function with()
    {
        return [
            'hero' => (object) [
                'title' => $this->title(),
                'subtitle' => $this->subtitle(),
                'trail' => $this->trail(),
                'image' => $this->image(),
                'photo' => is_singular('nodarbibas') ? 'nodarbiba' : 'default',
                'focus' => $this->field('hero_focus') ?: (is_singular('nodarbibas') && ! $this->image() ? '55% 15%' : '55% 22%'),
                // Class pages with key facts: the facts card overlaps the hero bottom.
                'overlap' => is_singular('nodarbibas') && ! empty(get_field('key_facts', get_queried_object_id())),
            ],
        ];
    }

    /** ACF field from the current term or post. */
    protected function field(string $name)
    {
        $object = get_queried_object();

        if ($object instanceof \WP_Term) {
            return get_field($name, $object);
        }

        if (is_home() && ($blog = (int) get_option('page_for_posts'))) {
            return get_field($name, $blog);
        }

        return is_singular() || is_page() ? get_field($name, get_queried_object_id()) : null;
    }

    protected function title(): string
    {
        if ($h1 = $this->field('h1')) {
            return $h1;
        }

        return match (true) {
            is_post_type_archive('produkti') => 'Aprīkojums',
            is_home() => get_the_title(get_option('page_for_posts')) ?: 'Raksti',
            is_tax(), is_category(), is_tag() => single_term_title('', false),
            is_search() => 'Meklēšanas rezultāti',
            is_404() => 'Lapa nav atrasta',
            default => get_the_title(get_queried_object_id()),
        };
    }

    protected function subtitle(): ?string
    {
        if ($subtitle = $this->field('hero_subtitle')) {
            return $subtitle;
        }

        if (is_home()) {
            return 'Noderīgi padomi un informācija par suņu apmācību un uzvedību.';
        }

        if (is_singular('nodarbibas')) {
            return get_field('description', get_queried_object_id()) ?: null;
        }

        if (is_singular('post')) {
            return wp_date('j. F Y', get_post_time('U', true, get_queried_object_id()));
        }

        if (is_tax() || is_category()) {
            return wp_strip_all_tags(term_description()) ?: null;
        }

        return null;
    }

    /**
     * Intermediate crumbs between "Sākums" and the current page.
     *
     * @return array<int, array{label: string, url: string}>
     */
    protected function trail(): array
    {
        $id = get_queried_object_id();

        if (is_page()) {
            return collect(array_reverse(get_post_ancestors($id)))
                ->map(fn ($ancestor) => ['label' => get_the_title($ancestor), 'url' => get_permalink($ancestor)])
                ->all();
        }

        if (is_singular('post') && ($blog = get_option('page_for_posts'))) {
            return [['label' => get_the_title($blog), 'url' => get_permalink($blog)]];
        }

        if (is_singular('nodarbibas')) {
            return [['label' => 'Nodarbības', 'url' => home_url('/#nodarbibas')]];
        }

        if (is_singular('produkti') || is_tax('kategorija')) {
            $crumbs = [['label' => 'Aprīkojums', 'url' => get_post_type_archive_link('produkti')]];

            if (is_singular('produkti') && ($terms = get_the_terms($id, 'kategorija')) && ! is_wp_error($terms)) {
                $crumbs[] = ['label' => $terms[0]->name, 'url' => get_term_link($terms[0])];
            }

            return $crumbs;
        }

        return [];
    }

    /** Optional per-page background (falls back to the default hero photo). */
    protected function image(): ?string
    {
        $image = $this->field('hero_image');

        return $image ? wp_get_attachment_image_url($image, 'full') : null;
    }
}
