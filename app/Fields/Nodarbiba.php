<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Class ("Nodarbība") fields. Every block on the class page is optional and only
 * renders when its fields have content (ordo-nodarbibas DESIGN.md). Free text = WP editor.
 */
class Nodarbiba extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $nodarbiba = new FieldsBuilder('nodarbiba', ['title' => 'Nodarbības lapa']);

        $nodarbiba
            ->setLocation('post_type', '==', 'nodarbibas');

        // Homepage card + form
        $nodarbiba
            ->addTab('sakuma_lapa', ['label' => 'Sākuma lapa'])
            ->addText('short_title', [
                'label' => 'Īsais nosaukums (Sākuma Lapas kartītes un pieteikuma forma)',
                'instructions' => 'Ja tukšs, tiek izmantots nodarbības virsraksts.',
            ])
            ->addText('description', [
                'label' => 'Īss apraksts (Sākuma lapas kartīte un lapas apakšvirsraksts)',
            ])
            ->addTextarea('svg', [
                'label' => 'SVG ikonas kods',
                'rows' => 3,
            ])
            ->addRepeater('facts', [
                'label' => 'Galvenie fakti (Sākuma Lapas kartīte)',
                'instructions' => 'Līdz 2 rindām, piem. "Grupā" / "5 kucēni".',
                'layout' => 'table',
                'max' => 2,
                'button_label' => 'Pievienot faktu',
            ])
                ->addText('label', ['label' => 'Nosaukums'])
                ->addText('value', ['label' => 'Vērtība'])
            ->endRepeater()
            ->addText('pricing', [
                'label' => 'Ilgums + Cena (vecais lauks, netiek rādīts)',
            ])
            ->addText('subtitle', [
                'label' => 'Apakšvirsraksts (vecais lauks, netiek rādīts)',
            ]);

        // 1. Facts strip under the hero
        $nodarbiba
            ->addTab('fakti', ['label' => 'Fakti'])
            ->addRepeater('key_facts', [
                'label' => 'Fakti zem virsraksta',
                'instructions' => 'Līdz 4 faktiem, piem. Cena / no 50 EUR.',
                'layout' => 'table',
                'max' => 4,
                'button_label' => 'Pievienot faktu',
            ])
                ->addSelect('icon', [
                    'label' => 'Ikona',
                    'choices' => [
                        'price' => 'Cena',
                        'time' => 'Laiks',
                        'place' => 'Vieta',
                        'calendar' => 'Kalendārs',
                        'group' => 'Grupa',
                        'age' => 'Vecums',
                        'chat' => 'Saruna',
                    ],
                    'wrapper' => ['width' => '20'],
                ])
                ->addText('label', ['label' => 'Nosaukums', 'wrapper' => ['width' => '35']])
                ->addText('value', ['label' => 'Vērtība', 'wrapper' => ['width' => '45']])
            ->endRepeater()
            ->addText('cta_label', [
                'label' => 'Pogas teksts',
                'placeholder' => 'Pieteikties',
            ]);

        // 2. Upcoming groups
        $nodarbiba
            ->addTab('grupas', ['label' => 'Grupas'])
            ->addTrueFalse('is_group', [
                'label' => 'Grupu nodarbība',
                'instructions' => 'Rāda bloku "Tuvākās grupas". Grupas pievieno Options → "Tuvākās nodarbības". Ja nav plānotu grupu, rāda aicinājumu pieteikties gaidīšanas sarakstam.',
                'ui' => 1,
            ]);

        // 3. Checklist + commands
        $nodarbiba
            ->addTab('saraksts', ['label' => 'Saraksts'])
            ->addText('checklist_eyebrow', [
                'label' => 'Virsraksta etiķete',
                'placeholder' => 'Kam tā paredzēta',
                'wrapper' => ['width' => '40'],
            ])
            ->addText('checklist_title', [
                'label' => 'Virsraksts',
                'wrapper' => ['width' => '60'],
            ])
            ->addRepeater('commands', [
                'label' => 'Komandas (neobligāti)',
                'layout' => 'table',
                'button_label' => 'Pievienot komandu',
            ])
                ->addText('text', ['label' => 'Komanda'])
            ->endRepeater()
            ->addRepeater('checklist_items', [
                'label' => 'Saraksta punkti',
                'layout' => 'table',
                'button_label' => 'Pievienot punktu',
            ])
                ->addText('text', ['label' => 'Teksts'])
            ->endRepeater()
            ->addTextarea('checklist_note', [
                'label' => 'Piezīme zem saraksta',
                'instructions' => 'Atļauts HTML, piem. <a href="#kontakti">Uzraksti man</a>.',
                'rows' => 2,
                'new_lines' => '',
            ]);

        // 4. Sidebar booking card
        $nodarbiba
            ->addTab('sanjosla', ['label' => 'Sānjosla'])
            ->addText('sidebar_title', [
                'label' => 'Kartītes virsraksts',
                'placeholder' => 'Pieteikties',
            ])
            ->addRepeater('price_rows', [
                'label' => 'Cenu rindas',
                'layout' => 'table',
                'button_label' => 'Pievienot rindu',
            ])
                ->addText('label', ['label' => 'Nosaukums'])
                ->addText('value', ['label' => 'Cena'])
            ->endRepeater()
            ->addText('price_note', [
                'label' => 'Piezīme',
            ]);

        // 5. Steps
        $nodarbiba
            ->addTab('norise', ['label' => 'Norise'])
            ->addText('steps_eyebrow', [
                'label' => 'Virsraksta etiķete',
                'placeholder' => 'Norise',
                'wrapper' => ['width' => '40'],
            ])
            ->addText('steps_heading', [
                'label' => 'Virsraksts',
                'placeholder' => 'Kā notiek nodarbība',
                'wrapper' => ['width' => '60'],
            ])
            ->addRepeater('steps', [
                'label' => 'Soļi',
                'instructions' => 'Rāda, ja ir vismaz 2 soļi.',
                'layout' => 'block',
                'collapsed' => 'title',
                'button_label' => 'Pievienot soli',
            ])
                ->addText('number', ['label' => 'Numurs', 'placeholder' => '1.', 'wrapper' => ['width' => '15']])
                ->addText('meta', ['label' => 'Papildinfo', 'placeholder' => 'Online · 1,5–2 h', 'wrapper' => ['width' => '35']])
                ->addText('title', ['label' => 'Virsraksts', 'wrapper' => ['width' => '50']])
                ->addTextarea('summary', ['label' => 'Īss apraksts', 'rows' => 2])
                ->addTextarea('details', ['label' => 'Garāks teksts (zem "Lasīt vairāk")', 'rows' => 4])
            ->endRepeater();

        // 6. Price cards
        $nodarbiba
            ->addTab('cenas', ['label' => 'Cenu kartītes'])
            ->addText('price_cards_title', [
                'label' => 'Virsraksts',
                'placeholder' => 'Izvēlies sev ērtāko veidu',
            ])
            ->addRepeater('price_cards', [
                'label' => 'Cenu kartītes',
                'instructions' => 'Rāda, ja ir vismaz 2 kartītes. Ja cena ir viena, norādi to tikai sānjoslā.',
                'layout' => 'block',
                'collapsed' => 'badge',
                'max' => 3,
                'button_label' => 'Pievienot kartīti',
            ])
                ->addText('badge', ['label' => 'Etiķete', 'wrapper' => ['width' => '40']])
                ->addText('amount', ['label' => 'Summa', 'wrapper' => ['width' => '20']])
                ->addText('currency', ['label' => 'Valūta', 'default_value' => 'EUR', 'wrapper' => ['width' => '15']])
                ->addTrueFalse('highlight', ['label' => 'Izcelt', 'ui' => 1, 'wrapper' => ['width' => '25']])
                ->addText('description', ['label' => 'Apraksts', 'wrapper' => ['width' => '60']])
                ->addText('button_label', ['label' => 'Pogas teksts', 'placeholder' => 'Pieteikties', 'wrapper' => ['width' => '40']])
            ->endRepeater()
            ->addText('price_cards_note', [
                'label' => 'Piezīme zem kartītēm',
            ]);

        // 7. Format cards
        $nodarbiba
            ->addTab('formats', ['label' => 'Formāts'])
            ->addText('format_title', [
                'label' => 'Formāta virsraksts',
                'placeholder' => 'Grupā vai individuāli',
            ])
            ->addRepeater('format_cards', [
                'label' => 'Formāta kartītes',
                'instructions' => 'Rāda, ja ir vismaz 2 kartītes.',
                'layout' => 'block',
                'collapsed' => 'title',
                'button_label' => 'Pievienot kartīti',
            ])
                ->addText('title', ['label' => 'Virsraksts'])
                ->addTextarea('text', ['label' => 'Teksts', 'rows' => 3])
            ->endRepeater();

        return $nodarbiba->build();
    }
}
