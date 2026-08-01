<?php

namespace Webkul\CybrRm\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\CybrRm\Enums\FactStatus;
use Webkul\CybrRm\Http\Requests\StoreFactRequest;
use Webkul\CybrRm\Repositories\FactRepository;
use Webkul\CybrRm\Services\FactRecorder;

class FactController extends Controller
{
    public function __construct(
        protected FactRecorder $factRecorder,
        protected FactRepository $factRepository,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = $this->factRepository->getModel()
            ->newQuery()
            ->with('evidence')
            ->latest('observed_at');

        $query->where('status', (string) $request->string('status', FactStatus::PROPOSED->value));

        if ($request->filled('subject_type')) {
            $query->where('subject_type', (string) $request->string('subject_type'));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }

        return response()->json($query->paginate(min($request->integer('per_page', 25), 100)));
    }

    public function store(StoreFactRequest $request): JsonResponse
    {
        $fact = $this->factRecorder->record($request->validated());

        return response()->json(['data' => $fact], 201);
    }
}
