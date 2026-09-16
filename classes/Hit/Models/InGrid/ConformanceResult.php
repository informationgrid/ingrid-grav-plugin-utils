<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\InGrid;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\InGrid\ConformanceResult\Specification;

class ConformanceResult
{
    public ?string $pass;
    public ?Specification $specification;
    public ?string $publication_date;
    public ?string $explanation;

    public function __construct()
    {
    }

    public static function parse (?array $entries): array
    {
        $array = [];
        if (isset($entries)) {
            foreach ($entries as $entry) {
                $data_quality = new self();
                $data_quality->pass = ElasticsearchHelper::getValue($entry, 'pass') ?? null;
                $data_quality->specification = Specification::parse(ElasticsearchHelper::getValue($entry, 'specification')) ?? null;
                $data_quality->publication_date = ElasticsearchHelper::getValue($entry, 'publication_date') ?? null;
                $data_quality->explanation = ElasticsearchHelper::getValue($entry, 'explanation') ?? null;
                $array[] = $data_quality;
            }
        }
        return $array;
    }
}
