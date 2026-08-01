<x-admin::layouts>
    <x-slot:title>
        @lang('cybr-rm::app.dashboard.title')
    </x-slot>

    <div class="flex flex-col gap-4">
        <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-3 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                    @lang('cybr-rm::app.dashboard.title')
                </h1>

                <p class="text-sm text-gray-600 dark:text-gray-300">
                    @lang('cybr-rm::app.dashboard.description')
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-3 md:grid-cols-5">
            @foreach ($counts as $label => $count)
                <div class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                        {{ str_replace('_', ' ', $label) }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $count }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 xl:grid-cols-[360px_1fr]">
            @if (bouncer()->hasPermission('cybr-rm.tasks.create'))
                <form
                    method="POST"
                    action="{{ route('admin.cybr-rm.tasks.store') }}"
                    class="rounded-lg border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-gray-900"
                >
                    @csrf

                    <h2 class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                        @lang('cybr-rm::app.dashboard.schedule-task')
                    </h2>

                    <div class="flex flex-col gap-3">
                        <label class="text-sm text-gray-700 dark:text-gray-300">
                            Subject type
                            <select name="subject_type" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 dark:border-gray-700 dark:bg-gray-950">
                                <option value="">Global</option>
                                <option value="persons">Person</option>
                                <option value="organizations">Organization</option>
                                <option value="leads">Lead</option>
                            </select>
                        </label>

                        <label class="text-sm text-gray-700 dark:text-gray-300">
                            Subject ID
                            <input name="subject_id" type="number" min="1" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-950">
                        </label>

                        <label class="text-sm text-gray-700 dark:text-gray-300">
                            Research kind
                            <input name="kind" value="contact-research" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-950">
                        </label>

                        <label class="text-sm text-gray-700 dark:text-gray-300">
                            Why the agent should do this
                            <textarea name="reason" rows="4" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-950"></textarea>
                        </label>

                        <div class="grid grid-cols-2 gap-3">
                            <label class="text-sm text-gray-700 dark:text-gray-300">
                                Budget
                                <input name="budget" type="number" min="1" max="100" value="{{ config('cybr-rm.agent.default_budget') }}" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-950">
                            </label>

                            <label class="text-sm text-gray-700 dark:text-gray-300">
                                Priority
                                <input name="priority" type="number" min="-100" max="100" value="0" class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 dark:border-gray-700 dark:bg-gray-950">
                            </label>
                        </div>

                        <button type="submit" class="primary-button justify-center">
                            @lang('cybr-rm::app.dashboard.schedule-task')
                        </button>
                    </div>
                </form>
            @endif

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                    <h2 class="font-semibold text-gray-800 dark:text-white">
                        @lang('cybr-rm::app.dashboard.recent-tasks')
                    </h2>
                </div>

                @forelse ($tasks as $task)
                    <div class="grid gap-2 border-b border-gray-100 px-4 py-3 text-sm last:border-0 dark:border-gray-800 md:grid-cols-[110px_1fr_110px]">
                        <div>
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                {{ $task->status->value }}
                            </span>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-800 dark:text-white">{{ $task->kind }}</p>
                            <p class="text-gray-600 dark:text-gray-300">{{ $task->reason }}</p>
                            <p class="mt-1 text-xs text-gray-400">
                                {{ $task->subject_type ?: 'global' }}{{ $task->subject_id ? ' #'.$task->subject_id : '' }}
                                · budget {{ $task->spent }}/{{ $task->budget }}
                                · attempt {{ $task->attempts }}/{{ config('cybr-rm.agent.max_attempts') }}
                            </p>
                        </div>

                        <time class="text-xs text-gray-500" datetime="{{ $task->due_at->toIso8601String() }}">
                            {{ $task->due_at->diffForHumans() }}
                        </time>
                    </div>
                @empty
                    <p class="p-6 text-center text-sm text-gray-500">
                        @lang('cybr-rm::app.dashboard.no-tasks')
                    </p>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                <h2 class="font-semibold text-gray-800 dark:text-white">
                    @lang('cybr-rm::app.dashboard.fact-proposals')
                </h2>
            </div>

            @forelse ($facts as $fact)
                <div class="grid gap-3 border-b border-gray-100 px-4 py-3 text-sm last:border-0 dark:border-gray-800 md:grid-cols-[160px_1fr_130px]">
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-white">{{ $fact->subject_type }} #{{ $fact->subject_id }}</p>
                        <p class="text-gray-500">{{ $fact->field }}</p>
                    </div>

                    <div>
                        <p class="text-gray-800 dark:text-gray-100">{{ data_get($fact->value, 'raw', json_encode($fact->value)) }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $fact->rationale }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $fact->evidence->count() }} evidence item(s) · {{ $fact->method }}</p>
                    </div>

                    <div class="text-right">
                        <span class="rounded-full bg-violet-50 px-2 py-1 text-xs font-semibold uppercase text-violet-700">
                            {{ $fact->band?->value ?? 'unscored' }}
                        </span>
                        <p class="mt-2 text-xs text-gray-500">{{ number_format($fact->score * 100) }}%</p>
                    </div>
                </div>
            @empty
                <p class="p-6 text-center text-sm text-gray-500">
                    @lang('cybr-rm::app.dashboard.no-facts')
                </p>
            @endforelse
        </div>
    </div>
</x-admin::layouts>
