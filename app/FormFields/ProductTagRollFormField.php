<?php

namespace App\FormFields;

use TCG\Voyager\FormFields\AbstractHandler;
use App\Tag;

class ProductTagRollFormField extends AbstractHandler
{
    protected $codename = 'product_tag_roll';

    public function createContent($row, $dataType, $dataTypeContent, $options)
    {
        return view('vendor.voyager.formfields.product_tag_roll', [
            'row' => $row,
            'dataTypeContent' => $dataTypeContent,
             'tags' => Tag::all()
        ]);
    }
}
