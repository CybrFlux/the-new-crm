<?php

namespace Webkul\CybrRm\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\CybrRm\Contracts\Fact;

class FactRepository extends Repository
{
    public function model(): string
    {
        return Fact::class;
    }
}
