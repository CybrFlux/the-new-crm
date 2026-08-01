<?php

namespace Webkul\CybrRm\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Webkul\CybrRm\Enums\FactStatus;
use Webkul\CybrRm\Enums\TaskStatus;
use Webkul\CybrRm\Http\Requests\StoreResearchTaskRequest;
use Webkul\CybrRm\Repositories\FactRepository;
use Webkul\CybrRm\Repositories\ResearchTaskRepository;
use Webkul\CybrRm\Services\ResearchTaskQueue;

class DashboardController extends Controller
{
    public function __construct(
        protected ResearchTaskQueue $researchTaskQueue,
        protected ResearchTaskRepository $researchTaskRepository,
        protected FactRepository $factRepository,
    ) {}

    public function index(): View
    {
        $taskModel = $this->researchTaskRepository->getModel();

        $counts = [
            'scheduled' => $taskModel->newQuery()->where('status', TaskStatus::SCHEDULED->value)->count(),
            'running' => $taskModel->newQuery()->where('status', TaskStatus::RUNNING->value)->count(),
            'completed' => $taskModel->newQuery()->where('status', TaskStatus::COMPLETED->value)->count(),
            'failed' => $taskModel->newQuery()->where('status', TaskStatus::FAILED->value)->count(),
            'proposals' => $this->factRepository->getModel()
                ->newQuery()
                ->where('status', FactStatus::PROPOSED->value)
                ->count(),
        ];

        $tasks = $taskModel->newQuery()->latest('created_at')->limit(20)->get();
        $facts = $this->factRepository->getModel()
            ->newQuery()
            ->with('evidence')
            ->where('status', FactStatus::PROPOSED->value)
            ->latest('observed_at')
            ->limit(10)
            ->get();

        return view('cybr-rm::admin.dashboard', compact('counts', 'tasks', 'facts'));
    }

    public function storeTask(StoreResearchTaskRequest $request): RedirectResponse
    {
        $this->researchTaskQueue->schedule(array_merge($request->validated(), [
            'due_at' => $request->date('due_at') ?? now(),
            'created_by_id' => $request->user()?->id,
        ]));

        return back()->with('success', trans('cybr-rm::app.dashboard.task-created'));
    }
}
