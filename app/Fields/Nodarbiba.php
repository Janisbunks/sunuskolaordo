<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Nodarbiba extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $nodarbiba = new FieldsBuilder('nodarbiba');

        $nodarbiba
            ->setLocation('post_type', '==', 'nodarbibas');

        $nodarbiba
            ->addText('short_title', [
                'label' => 'Īsais nosaukums (Sākuma Lapas kartītes un pieteikuma forma)',
                'instructions' => 'Ja tukšs, tiek izmantots nodarbības virsraksts.',
            ])
            ->addText('pricing', [
                'label' => 'Ilgums + Cena, atdalam savstarpēji ar |',
            ])
            ->addText('description', [
                'label' => 'Mazais Apraksts priekš Sākuma Lapas',
            ])
            ->addText('subtitle', [
                'label' => 'Apraksts zem virsraksta (Sākuma Lapa)',
            ])
            ->addTextarea('svg', [
                'label' => 'SVG kods',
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
            ->endRepeater();

        return $nodarbiba->build();
    }
}
