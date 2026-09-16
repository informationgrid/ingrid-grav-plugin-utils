<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Core;

class Exports
{
    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            return new self();
        }
        return null;
    }
}
