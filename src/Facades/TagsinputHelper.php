<?php

namespace Seblhaire\Tagsinput\Facades;

use Illuminate\Support\Facades\Facade;

class TagsinputHelper extends Facade {

    protected static function getFacadeAccessor() {
        return 'TagsinputService';
    }
}
