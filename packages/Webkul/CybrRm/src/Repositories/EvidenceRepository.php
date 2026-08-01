<?php

namespace Webkul\CybrRm\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\CybrRm\Contracts\Evidence;

class EvidenceRepository extends Repository
{
    public function model(): string
    {
        return Evidence::class;
    }
}
