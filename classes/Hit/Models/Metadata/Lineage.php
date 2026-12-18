<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class Lineage
{
    public ?string $statement;
    public ?string $source;
    public ?string $process_step;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $lineage = new self();
            $lineage->statement = ElasticsearchHelper::getValue($entry, 'statement') ?? null;
            $lineage->source = ElasticsearchHelper::getValue($entry, 'source') ?? null;
            $lineage->process_step = ElasticsearchHelper::getValue($entry, 'process_step') ?? null;
            return $lineage;
        }
        return null;
    }
}