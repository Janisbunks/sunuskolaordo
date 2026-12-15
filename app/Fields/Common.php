<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Common extends Field
{
    /**
     * The field group.
     *
     * @return array
     */
    public function fields()
    {
        $fields = new FieldsBuilder('Common');

        $fields
            ->setLocation('post_type', '==', 'all')
                ->or('taxonomy', '==', 'all');

        $fields
            ->addText('h1', [
                'instructions' => 'Specify a custom H1 to override the default setting.'
            ])
            ->addText('hero_subtitle', [
                'label' => 'Hero apakšvirsraksts',
                'instructions' => 'Neobligāts teksts zem virsraksta lapas augšā.',
            ])
            ->addImage('hero_image', [
                'label' => 'Hero fona attēls',
                'instructions' => 'Neobligāts. Ja nav norādīts, tiek izmantots noklusējuma attēls.',
                'return_format' => 'id',
                'preview_size' => 'medium',
            ])
            ->addText('hero_focus', [
                'label' => 'Hero attēla fokuss',
                'instructions' => 'CSS object-position, piem. "55% 22%" (horizontāli, vertikāli). Tukšs = noklusējums.',
            ]);

        return $fields->build();
    }
}
