<?php
namespace Seblhaire\Tagsinput\Contracts;

use Seblhaire\Tagsinput\Classes\Tagsinput;

interface TagsinputServiceContract {

    public function init(
            string $divid, 
            string $label, 
            string $url, 
            array $optionsAc = [], 
            array $optionsTags = []
    ): Tagsinput;
}
