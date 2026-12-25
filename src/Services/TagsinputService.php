<?php

namespace Seblhaire\Tagsinput\Services;

use Seblhaire\Tagsinput\Contracts\TagsinputServiceContract;
use Seblhaire\Tagsinput\Classes\Tagsinput;

final class TagsinputService implements TagsinputServiceContract {

    public static $instances = [];

    public function init(
            string $divid, 
            string $label, 
            string $url, 
            array $optionsAc = [], 
            array $optionsTags = []
    ): Tagsinput {
        self::$instances[$divid] = new Tagsinput($divid, $label, $url, $optionsAc, $optionsTags);
        return self::$instances[$divid];
    }

    public function getTagElement(string $tagElement = ''): Tagsinput {
        if ($tagElement == '') {
            return reset(self::$instances);
        }
        return self::$instances[$tagElement];
    }
}
