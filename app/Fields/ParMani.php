<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Text blocks for the "Par mani" page (/agnese-bunka/, page ID 65).
 */
class ParMani extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $parMani = new FieldsBuilder('par_mani', [
            'title' => 'Par mani — lapas saturs',
            'position' => 'acf_after_title',
        ]);

        $parMani
            ->setLocation('page', '==', '65');

        $parMani
            ->addTab('mans_stasts', ['label' => 'Mans stāsts'])
            ->addText('intro_heading', [
                'label' => 'Virsraksts',
                'default_value' => 'Čau! Mans vārds ir Agnese.',
            ])
            ->addWysiwyg('intro_text', [
                'label' => 'Ievads',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ])
            ->addTextarea('quote', [
                'label' => 'Citāts',
                'rows' => 2,
                'new_lines' => '',
            ])

            ->addTab('cels', ['label' => 'Ceļš līdz ORDO'])
            ->addText('path_heading', [
                'label' => 'Virsraksts',
                'default_value' => 'Ceļš līdz ORDO',
            ])
            ->addWysiwyg('path_text', [
                'label' => 'Teksts',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ])

            ->addTab('ka_stradaju', ['label' => 'Kā es strādāju'])
            ->addText('method_heading', [
                'label' => 'Virsraksts',
                'default_value' => 'Kā es strādāju',
            ])
            ->addWysiwyg('method_text', [
                'label' => 'Teksts',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ]);

        return $parMani->build();
    }
}
