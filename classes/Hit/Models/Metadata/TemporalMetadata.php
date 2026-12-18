<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;
use Grav\Plugin\InGridGravUtils\Hit\Models\Core\Temporal;
use Grav\Plugin\InGridGravUtils\Hit\Models\Metadata\Temporal\Data;

class TemporalMetadata extends Temporal {

    public ?string $status;
    public ?string $status_ref_uri;
    public ?string $maintenance_frequency;
    public ?string $maintenance_frequency_ref_uri;
    public ?string $user_defined_maintenance_frequency_in_sec;
    public ?Data $data;

    public function __construct(
    )
    {
    }

    public static function parse (?\stdClass $entry): Temporal|null
    {
        if (isset($entry)) {
            $temporal = parent::parse($entry);
            $temporalMetadata = new self();
            $temporalMetadata->data_temportal = $temporal->data_temportal ?? [];
            $temporalMetadata->status = ElasticsearchHelper::getValue($entry, 'status') ?? null;
            $temporalMetadata->status_ref_uri = ElasticsearchHelper::getValue($entry, 'status_ref_uri') ?? null;
            $temporalMetadata->maintenance_frequency = ElasticsearchHelper::getValue($entry, 'maintenance_frequency') ?? null;
            $temporalMetadata->maintenance_frequency_ref_uri = ElasticsearchHelper::getValue($entry, 'maintenance_frequency_ref_uri') ?? null;
            $temporalMetadata->user_defined_maintenance_frequency_in_sec = ElasticsearchHelper::getValue($entry, 'user_defined_maintenance_frequency_in_sec') ?? null;
            $temporalMetadata->data = Data::parse(ElasticsearchHelper::getValue($entry, 'data'));
            return $temporalMetadata;
        }
        return null;
    }
}
