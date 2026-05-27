<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('raw-materials.index') }}"
                    class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight">
                        {{ $rawMaterial->name }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        {{ $rawMaterial->material_type }} · Intake {{ $rawMaterial->intake_date->format('d M Y') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @can('raw-materials.edit')
                    <a href="{{ route('raw-materials.edit', $rawMaterial) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div
                    class="flex items-center gap-3 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Main Details Card --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Material Information</h3>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Material Name</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ $rawMaterial->name }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Material Type</dt>
                            <dd class="mt-1 text-sm text-gray-700 dark:text-gray-300">{{ $rawMaterial->material_type }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Quality Grade</dt>
                            <dd class="mt-1">
                                @php
                                    $gradeClasses = [
                                        'A' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                        'B' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                        'C' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                    ];
                                    $gradeValue = $rawMaterial->quality_grade instanceof \App\Enums\QualityGrade
                                        ? $rawMaterial->quality_grade->value
                                        : $rawMaterial->quality_grade;
                                @endphp
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $gradeClasses[$gradeValue] ?? '' }}">
                                    Grade {{ $gradeValue }}
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Quantity</dt>
                            <dd class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                                {{ number_format($rawMaterial->quantity, 3) }}
                                <span class="text-gray-400">{{ $rawMaterial->unit }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Intake Date</dt>
                            <dd class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                                {{ $rawMaterial->intake_date->format('d M Y') }}
                                <span
                                    class="text-gray-400 text-xs">({{ $rawMaterial->intake_date->diffForHumans() }})</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Registered</dt>
                            <dd class="mt-1 text-sm text-gray-700 dark:text-gray-300">
                                {{ $rawMaterial->created_at->format('d M Y, H:i') }}
                            </dd>
                        </div>

                    </dl>
                </div>
            </div>

            {{-- Two-column: Supplier + Storage Zone --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Supplier --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Supplier</h3>
                    </div>
                    <div class="p-6">
                        @if($rawMaterial->supplier)
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Name</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $rawMaterial->supplier->name }}</dd>
                                </div>
                                @if($rawMaterial->supplier->contact_person)
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Contact
                                        </dt>
                                        <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $rawMaterial->supplier->contact_person }}</dd>
                                    </div>
                                @endif
                                @if($rawMaterial->supplier->email)
                                    <div>
                                        <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Email</dt>
                                        <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $rawMaterial->supplier->email }}</dd>
                                    </div>
                                @endif
                            </dl>
                        @else
                            <p class="text-sm text-gray-400 dark:text-gray-500">No supplier linked.</p>
                        @endif
                    </div>
                </div>

                {{-- Storage Zone --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Storage Zone</h3>
                    </div>
                    <div class="p-6">
                        @if($rawMaterial->storageZone)
                            @php
                                $zone = $rawMaterial->storageZone;
                                $usage = $zone->capacity_units > 0
                                    ? round(($zone->used_units / $zone->capacity_units) * 100)
                                    : 0;
                                $barColor = $usage >= 90 ? 'bg-red-500' : ($usage >= 70 ? 'bg-yellow-500' : 'bg-green-500');
                            @endphp
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Zone</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $zone->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Temperature
                                        Zone</dt>
                                    <dd class="mt-0.5 text-sm text-gray-700 dark:text-gray-300 capitalize">
                                        {{ $zone->temperature_zone->value ?? $zone->temperature_zone }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1.5">
                                        Capacity</dt>
                                    <div class="w-full bg-gray-100 dark:bg-gray-700 rounded-full h-2">
                                        <div class="{{ $barColor }} h-2 rounded-full transition-all"
                                            style="width: {{ $usage }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $zone->used_units }} /
                                        {{ $zone->capacity_units }} units ({{ $usage }}%)</p>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-gray-400 dark:text-gray-500">No storage zone assigned.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Notes --}}
            @if($rawMaterial->notes)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Notes</h3>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed">{{ $rawMaterial->notes }}</p>
                    </div>
                </div>
            @endif

            {{-- Associated Batches --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                        Batches
                        <span
                            class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                            {{ $rawMaterial->batches->count() }}
                        </span>
                    </h3>
                </div>
                <div class="p-6">
                    @if($rawMaterial->batches->isEmpty())
                        <p class="text-sm text-gray-400 dark:text-gray-500">No batches created from this material yet.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($rawMaterial->batches as $batch)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div>
                                        <span
                                            class="text-sm font-mono font-medium text-gray-800 dark:text-gray-200">{{ $batch->batch_code }}</span>
                                        <span
                                            class="text-xs text-gray-500 dark:text-gray-400 ml-2">{{ $batch->production_date->format('d M Y') }}</span>
                                    </div>
                                    <span
                                        class="text-xs font-medium px-2.5 py-0.5 rounded-full
                                                {{ $batch->status->value === 'qc_approved' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-300' }}">
                                        {{ $batch->status->label() }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>