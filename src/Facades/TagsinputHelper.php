<?php

namespace Seblhaire\Tagsinput\Facades;

use Illuminate\Support\Facades\Facade;

final class TagsinputHelper extends Facade {

    protected static function getFacadeAccessor(): string {
        return 'TagsinputService';
    }
}
