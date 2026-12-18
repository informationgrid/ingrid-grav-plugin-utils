<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Opendata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Exports;

class ExportsOpendata extends Exports
{
    public ?string $iso;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): Exports|null
    {
        if (isset($entry)) {
            $export = parent::parse($entry);
            if (!isset($export)) {
                $export = new self();
            }
            $export->iso = ElasticsearchHelper::getValue($entry, 'rdf') ?? null;
            return $export;
        }
        return null;
    }
}