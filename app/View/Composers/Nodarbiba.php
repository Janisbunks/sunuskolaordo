<?php

namespace App\View\Composers;

use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;

/**
 * Class page ("Nodarbība", ordo-nodarbibas). Every block is optional: empty
 * collections / nulls mean the block is not rendered.
 */
class Nodarbiba extends Composer
{
    protected static $views = [
        'single-nodarbibas',
        'sections.nodarbiba.*',
    ];

    /** key_facts icon choice → ds icon name. */
    protected const FACT_ICONS = [
        'price' => 'tag',
        'time' => 'clock',
        'place' => 'map-pin',
        'calendar' => 'calendar',
        'group' => 'users',
        'age' => 'cake',
        'chat' => 'chat',
    ];

    /** Built once per request; every section view gets the same object. */
    protected static ?object $classData = null;

    public function with()
    {
        return ['class' => static::$classData ??= $this->build()];
    }

    protected function build(): object
    {
        $id = get_queried_object_id();
        $field = fn (string $name) => get_field($name, $id);

        $steps = $this->rows($field('steps'), 'title');
        $priceCards = $this->rows($field('price_cards'), 'amount');
        $formatCards = $this->rows($field('format_cards'), 'title');

        return (object) [
            'id' => $id,
            'title' => FrontPage::classTitle($id),

            'facts' => $this->rows($field('key_facts'), 'value')
                ->map(fn ($fact) => (object) [
                    'icon' => self::FACT_ICONS[$fact['icon'] ?? ''] ?? 'check',
                    'label' => $fact['label'] ?? '',
                    'value' => $fact['value'],
                ]),
            'ctaLabel' => $field('cta_label') ?: 'Pieteikties',

            'isGroup' => (bool) $field('is_group'),
            'groups' => FrontPage::groups(classId: $id),

            'checklist' => (object) [
                'eyebrow' => $field('checklist_eyebrow') ?: 'Kam tā paredzēta',
                'title' => $field('checklist_title'),
                'commands' => $this->rows($field('commands'), 'text')->pluck('text'),
                'items' => $this->rows($field('checklist_items'), 'text')->pluck('text'),
                'note' => $field('checklist_note'),
            ],

            'sidebar' => (object) [
                'title' => $field('sidebar_title') ?: 'Pieteikties',
                'rows' => $this->rows($field('price_rows'), 'value'),
                'note' => $field('price_note'),
            ],

            'steps' => (object) [
                'eyebrow' => $field('steps_eyebrow') ?: 'Norise',
                'title' => $field('steps_heading') ?: 'Kā notiek nodarbība',
                'items' => $steps->count() >= 2 ? $steps : collect(),
            ],

            'priceCards' => (object) [
                'title' => $field('price_cards_title') ?: 'Izvēlies sev ērtāko veidu',
                'items' => $priceCards->count() >= 2 ? $priceCards : collect(),
                'note' => $field('price_cards_note'),
            ],

            'format' => (object) [
                'title' => $field('format_title') ?: 'Grupā vai individuāli',
                'items' => $formatCards->count() >= 2 ? $formatCards : collect(),
            ],

            'otherClasses' => $this->otherClasses($id),
        ];
    }

    /** Repeater rows that have content in $required. */
    protected function rows($rows, string $required): Collection
    {
        return collect($rows ?: [])
            ->filter(fn ($row) => filled($row[$required] ?? null))
            ->values();
    }

    protected function otherClasses(int $id): Collection
    {
        return collect(get_posts([
            'post_type' => 'nodarbibas',
            'posts_per_page' => -1,
            'post__not_in' => [$id],
            'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
        ]))->map(fn ($post) => (object) [
            'title' => FrontPage::classTitle($post->ID),
            'url' => get_permalink($post),
        ]);
    }
}
