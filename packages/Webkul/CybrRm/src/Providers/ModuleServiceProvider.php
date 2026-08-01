<?php

namespace Webkul\CybrRm\Providers;

use Webkul\Core\Providers\BaseModuleServiceProvider;
use Webkul\CybrRm\Models\Evidence;
use Webkul\CybrRm\Models\Fact;
use Webkul\CybrRm\Models\ResearchTask;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * Models exposed through Concord proxies.
     *
     * @var array<int, class-string>
     */
    protected $models = [
        ResearchTask::class,
        Fact::class,
        Evidence::class,
    ];
}
