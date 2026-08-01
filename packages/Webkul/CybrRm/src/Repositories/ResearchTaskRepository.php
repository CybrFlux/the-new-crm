<?php

namespace Webkul\CybrRm\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\CybrRm\Contracts\ResearchTask;

class ResearchTaskRepository extends Repository
{
    public function model(): string
    {
        return ResearchTask::class;
    }
}
