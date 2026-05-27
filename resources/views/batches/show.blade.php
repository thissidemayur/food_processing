cat > resources/views/batches/show.blade.php << 'BLADE'
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('batches.index') }}" class="p-1.5 text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 font-mono">{{ $batch->batch_code }}</h2>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $batch->rawMaterial->name }} · {{ $batch->production_date->format('d M Y') }}</p>
                </div>
            </div>
            @php
                $statusColors = [
                    'registered'    => 'bg-gray-100 text-gray-600',
                    'in_processing' => 'bg-blue-100 text-blue-700',
                    'qc_pending'    => 'bg-yellow-100 text-yellow-700',
                    'qc_approved'   => 'bg-green-100 text-green-700',
                    'qc_rejected'   => 'bg-red-100 text-red-700',
                    'in_storage'    => 'bg-purple-100 text-purple-700',
                    'dispatched'    => 'bg-indigo-100 text-indigo-700',
                    'delivered'     => 'bg-teal-100 text-teal-700',
                ];
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$batch->status->value] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $batch->status->label() }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                    <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Status Timeline --}}
            @php
                $allStatuses   = \App\Enums\BatchStatus::cases();
                $currentIndex  = array_search($batch->status, $allStatuses);
            @endphp
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Batch Lifecycle</h3>
                <div class="flex items-start overflow-x-auto pb-2">
                    @foreach($allStatuses as $i => $status)
                        @php
                            $isPast    = $i < $currentIndex;
                            $isCurrent = $i === $currentIndex;
                        @endphp
                        <div class="flex items-center">
                            <div class="flex flex-col items-center min-w-[90px]">
                                <div class="w-3 h-3 rounded-full {{ $isCurrent ? 'bg-green-500 ring-4 ring-green-100 dark:ring-green-900' : ($isPast ? 'bg-gray-400' : 'bg-gray-200 dark:bg-gray-600') }}"></div>
                                <span class="text-xs mt-1.5 text-center leading-tight {{ $isCurrent ? 'text-green-600 dark:text-green-400 font-semibold' : ($isPast ? 'text-gray-500' : 'text-gray-300 dark:text-gray-600') }}">
                                    {{ $status->label() }}
                                </span>
                            </div>
                            @if(!$loop->last)
                                <div class="h-px w-6 flex-shrink-0 {{ $isPast ? 'bg-gray-400' : 'bg-gray-200 dark:bg-gray-600' }} -mt-4 mx-1"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Batch Info --}}
                <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Batch Information</h3>
                    </div>
                    <dl class="p-6 grid grid-cols-2 gap-5">
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Raw Material</dt>
                            <dd class="mt-0.5 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $batch->rawMaterial->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Supplier</dt>
                            <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ $batch->rawMaterial->supplier->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Quantity</dt>
                            <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ number_format($batch->quantity, 3) }} {{ $batch->unit }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Production Date</dt>
                            <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ $batch->production_date->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Best Before</dt>
                            <dd class="mt-0.5 text-sm {{ $batch->isExpired() ? 'text-red-600 font-semibold' : 'text-gray-700 dark:text-gray-300' }}">
                                {{ $batch->best_before_date?->format('d M Y') ?? '—' }}
                                @if($batch->isExpired()) <span class="text-xs">(EXPIRED)</span> @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Created By</dt>
                            <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ $batch->creator->name }}</dd>
                        </div>
                        @if($batch->notes)
                            <div class="col-span-2">
                                <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Notes</dt>
                                <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">{{ $batch->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Transition Panel --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
            
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Actions</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        @can('batches.transition-status')
                            @forelse($allowedTransitions as $transition)
                                <form method="POST" action="{{ route('batches.transition', $batch) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="{{ $transition->value }}">
                                    <button type="submit"
                                            onclick="return confirm('Move batch to {{ $transition->label() }}?')"
                                            class="w-full px-4 py-2.5 text-sm font-medium rounded-lg border-2 border-green-200 text-green-700 hover:bg-green-50 dark:border-green-800 dark:text-green-400 dark:hover:bg-green-900/20 transition-colors text-left">
                                        → {{ $transition->label() }}
                                    </button>
                                </form>
                            @empty
                                <p class="text-sm text-gray-400 dark:text-gray-500">No transitions available from current status.</p>
                            @endforelse
                        @endcan

                        @can('batches.delete')
                            @if($batch->status === \App\Enums\BatchStatus::Registered)
                                <form method="POST" action="{{ route('batches.destroy', $batch) }}"
                                      onsubmit="return confirm('Delete batch {{ $batch->batch_code }}? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="w-full px-4 py-2.5 text-sm font-medium rounded-lg border-2 border-red-200 text-red-600 hover:bg-red-50 dark:border-red-800 dark:text-red-400 transition-colors text-left mt-4">
                                        Delete Batch
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>

            </div>

            {{-- Processing Logs --}}
            @if($batch->processingLogs->isNotEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Processing Logs</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stage</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Operator</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Started</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Temp °C</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($batch->processingLogs as $log)
                                    <tr>
                                        <td class="px-6 py-3 font-medium text-gray-900 dark:text-gray-100 capitalize">{{ $log->stage->value }}</td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-300">{{ $log->operator->name }}</td>
                                        <td class="px-6 py-3 text-gray-600 dark:text-gray-300">{{ $log->started_at->format('d M, H:i') }}</td>
                                        <td class="px-6 py-3">
                                            @if($log->threshold_breached)
                                                <span class="text-red-600 font-semibold">{{ $log->temperature_celsius }}° ⚠</span>
                                            @else
                                                <span class="text-gray-600 dark:text-gray-300">{{ $log->temperature_celsius ?? '—' }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3">
                                            <span class="px-2 py-0.5 rounded text-xs font-medium
                                                {{ $log->status === 'completed' ? 'bg-green-100 text-green-700' : ($log->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700') }}">
                                                {{ ucfirst($log->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
BLADE
