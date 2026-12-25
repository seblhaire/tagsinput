<?php

namespace Seblhaire\Tagsinput\Classes;

use Seblhaire\Autocompleter\Classes\Autocompleter;

final class Tagsinput {

    protected string $divid;
    protected string $ac_id;
    protected array $options_ac;
    protected array $options_tags;
    protected Autocompleter $ac;
    protected string $ulid;
    protected string $addbtnid;
    protected bool $addAcCallback = false;

    public function __construct(
            string $divid, 
            string $label, 
            string $url, 
            array $optionsAc = [], 
            array $optionsTags = []
    ) {
        $this->divid = $divid;
        $this->ac_id = $this->divid . '_ac';
        $this->ulid = $this->divid . '_taglist';
        $this->addbtnid = $this->divid . '_addbtn';
        $optionsAc['helptext'] = '';
        $this->options_ac = array_merge(config('autocompleter'), $optionsAc);
        $this->options_tags = array_merge(config('tagsinput'), $optionsTags);
        if (is_null($this->options_ac['callback'])) {
            $this->options_ac['callback'] = $this->divid . '_ac_callback';
            $this->addAcCallback = true;
        }
        $this->ac = new Autocompleter($this->ac_id, $label, $url, $this->options_ac);
    }

    public function printDiv(): string {
        $str = '<div id="' . $this->divid . '" class="' . $this->options_tags['maindivclass'] . '">' . PHP_EOL;
        $str .= $this->printLabel();
        $str .= $this->printAutocompleter();
        $str .= $this->printTagList();
        $str .= $this->printHiddenInput();
        $str .= $this->printHelpText();
        $str .= '</div>' . PHP_EOL;
        return $str;
    }

    public function printHiddenInput(): string {
        if ($this->options_tags['hiddeninput']) {
            return '<input type="hidden" id="' . $this->divid . '-result" name="' . $this->divid . '-result" value="" />' . PHP_EOL;
        }
    }

    public function printLabel(): string {
        $str = '  <div class="' . $this->options_tags['divlabelclass'] . '">' . PHP_EOL;
        $str .= $this->ac->printLabel();
        $str .= '</div>' . PHP_EOL;
        return $str;
    }

    public function printAutocompleter(): string {
        $str = '  <div class="' . $this->options_tags['divacclass'] . '">' . PHP_EOL;
        if ($this->options_tags['showaddbutton']) {
            $str .= '<div class="' . $this->options_tags['inputcontainerclass'] . '">' . PHP_EOL . $this->ac->printInput();
            $str .= '<div class="' . $this->options_tags['addbuttoncontainerclass'] . '">' . PHP_EOL;
            $str .= '<button id="' . $this->addbtnid . '" class="' . $this->options_tags['addbuttonclass'] . '" type="button">';
            $str .= '<i class="' . $this->options_tags['buttonlabelclass'] . '"></i></button>' . PHP_EOL;
            $str .= '</div>' . PHP_EOL;
            $str .= '</div>' . PHP_EOL;
        } else {
            $str .= $this->ac->printInput();
        }
        if (strlen($this->options_tags['invalid-feedback']) > 0) {
            $str .= '<div class="invalid-feedback">' . $this->translateOrPrint($this->options_tags['invalid-feedback']) . '</div>' . PHP_EOL;
        }
        if (strlen($this->options_tags['valid-feedback']) > 0) {
            $str .= '<div class="valid-feedback">' . $this->translateOrPrint($this->options_tags['valid-feedback']) . '</div>' . PHP_EOL;
        }
        $str .= $this->ac->printResultDiv() . '  </div>' . PHP_EOL;
        //$str .= $this->ac->printResultDiv();
        return $str;
    }

    public function printTagList(): string {
        $str = '  <div class="' . $this->options_tags['divtaglist'] . '">' . PHP_EOL;
        $str .= '    <ul id="' . $this->ulid . '" class="' . $this->options_tags['taglistclass'] . '">' . PHP_EOL;
        $str .= '    </ul>' . PHP_EOL;
        $str .= '  </div>' . PHP_EOL;
        return $str;
    }

    public function printAcCallback(): string {
        $str = '';
        if ($this->addAcCallback) {
            $str .= '  var ' . $this->options_ac['callback'] . ' = function(data){' . PHP_EOL;
            $str .= '    $(\'#' . $this->divid . '\').data(\'tagsinput\').addtolist(data);' . PHP_EOL;
            $str .= '  }' . PHP_EOL;
        }
        return $str;
    }

    public function printTagInputInit(): string {
        $str = $this->ac->printJsInit() . PHP_EOL;;
        $str .= '$(\'#' . $this->divid . '\').tagsinput({';
        $str .= 'checkunicity : ' . ($this->options_tags['checkunicity'] ? 'true, ' : 'false, ');
        $str .= 'field : \'' . $this->options_tags['field'] . '\', ';
        $str .= 'tagclass : \'' . $this->options_tags['tagclass'] . '\', ';
        $str .= 'taglabelelement : \'' . $this->options_tags['taglabelelement'] . '\', ';
        $str .= 'tagclasselement : \'' . $this->options_tags['tagclasselement'] . '\', ' ;
        $str .= 'tagremovebtnclass : \'' . $this->options_tags['tagremovebtnclass'] . '\', ';
        if (!is_null($this->options_tags['tagaddcallback'])) {
            $str .= 'tagaddcallback: ' . $this->options_tags['tagaddcallback'] . ', ';
        }
        if (!is_null($this->options_tags['tagremovecallback'])) {
            $str .= 'tagremovecallback: ' . $this->options_tags['tagremovecallback'] . ", ";
        }
        $str .= 'hiddeninput: ' . ($this->options_tags['hiddeninput'] ? 'true' : 'false');
        $str .= '});' . PHP_EOL;
        return $str;
    }

    public function printReset(): string {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').reset()';
    }

    public function printCount(): string {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').count()';
    }

    public function printGetArrayValues(): string {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').getArrayValues()';
    }

    public function printGetCommaSepValues(): string {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').getCommaSepValues()';
    }

    public function printSerialize(
            string $champ
    ): string // return tag values
    {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').serialize(\'' . $champ . '\')';
    }

    public function printAddToList(
            string $varia // js array of object to init object
    ): string // js instruction
    {
        return '$(\'#' . $this->divid . '\').data(\'tagsinput\').addtolist(' . $varia . ')';
    }

    public function printHelpText(): string {
        if ($this->options_tags['helptext'] != '') {
            return '<p class="' . $this->options_tags['helptextclass'] . '">' . $this->translateOrPrint($this->options_tags['helptext']) . '</p>' . PHP_EOL;
        }
    }
    
    /**
     * returns a string or passes translation key to translation function
     *
     * @param string $key
     *            normal string or translation key surrounded by #
     * @return string text to display
     */
    private function translateOrPrint(string $key): string {
        if (preg_match('/^\#(.+)\#$/', $key, $matches)) {
            return __($matches[1]);
        }
        return $key;
    }
}
