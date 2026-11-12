<?php

namespace Seblhaire\Tagsinput\Contracts;

interface TagsinputServiceContract {

    public function init($divid, $label, $url, $optionsAc = [], $optionsTags = []);
}
