<?php

namespace Grav\Plugin\InGridGravUtils\Hit\Models\Metadata;

use Grav\Plugin\ElasticsearchHelper;

class Project
{
    public ?string $participants;
    public ?string $manager;
    public ?string $explanation;

    public function __construct()
    {
    }

    public static function parse (?\stdClass $entry): self|null
    {
        if (isset($entry)) {
            $project = new self();
            $project->participants = ElasticsearchHelper::getValue($entry, 'participants') ?? null;
            $project->manager = ElasticsearchHelper::getValue($entry, 'manager') ?? null;
            $project->explanation = ElasticsearchHelper::getValue($entry, 'explanation') ?? null;
            return $project;
        }
        return null;
    }
}