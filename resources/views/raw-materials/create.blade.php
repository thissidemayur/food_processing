<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('raw-materials.index') }}"
               class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 leading-tight">
                    Register Raw Material
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Add a new raw material intake record</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">

                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Material Details</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">All fields marked * are required</p>
                </div>

                <form method="POST" action="{{ route('raw-materials.store') }}" class="p-6 space-y-6">
                    @csrf

                    {{-- Validation Error Summary --}}
                    @if($errors->any())
                        <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-red-700 dark:text-red-400">Please fix the following errors:</p>
                                    <ul class="mt-1 text-sm text-red-600 dark:text-red-300 list-disc list-inside space-y-0.5">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Row 1: Name + Material Type --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Material Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="e.g. Fresh Tomatoes"
                                   class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                          {{ $errors->has('name') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                          text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            @error('name')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="material_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Material Type <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="material_type" name="material_type" value="{{ old('material_type') }}"
                                   placeholder="e.g. Vegetable, Grain, Dairy"
                                   class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                          {{ $errors->has('material_type') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                          text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            @error('material_type')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 2: Supplier --}}
                    <div>
                        <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Supplier <span class="text-red-500">*</span>
                        </label>
                        <select id="supplier_id" name="supplier_id"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                       {{ $errors->has('supplier_id') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                       text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">— Select Supplier —</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Row 3: Quantity + Unit --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Quantity <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}"
                                   step="0.001" min="0.001" placeholder="0.000"
                                   class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                          {{ $errors->has('quantity') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                          text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            @error('quantity')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="unit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Unit <span class="text-red-500">*</span>
                            </label>
                            <select id="unit" name="unit"
                                    class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                           {{ $errors->has('unit') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                           text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">— Select Unit —</option>
                                <option value="kg"    {{ old('unit') === 'kg'    ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="g"     {{ old('unit') === 'g'     ? 'selected' : '' }}>Gram (g)</option>
                                <option value="litre" {{ old('unit') === 'litre' ? 'selected' : '' }}>Litre (L)</option>
                                <option value="ml"    {{ old('unit') === 'ml'    ? 'selected' : '' }}>Millilitre (ml)</option>
                                <option value="unit"  {{ old('unit') === 'unit'  ? 'selected' : '' }}>Unit / Piece</option>
                            </select>
                            @error('unit')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 4: Intake Date + Quality Grade --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="intake_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Intake Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="intake_date" name="intake_date"
                                   value="{{ old('intake_date', now()->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                          {{ $errors->has('intake_date') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                          text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            @error('intake_date')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="quality_grade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Quality Grade <span class="text-red-500">*</span>
                            </label>
                            <select id="quality_grade" name="quality_grade"
                                    class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                           {{ $errors->has('quality_grade') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                           text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">— Select Grade —</option>
                                <option value="A" {{ old('quality_grade') === 'A' ? 'selected' : '' }}>Grade A — Premium</option>
                                <option value="B" {{ old('quality_grade') === 'B' ? 'selected' : '' }}>Grade B — Standard</option>
                                <option value="C" {{ old('quality_grade') === 'C' ? 'selected' : '' }}>Grade C — Below Standard</option>
                            </select>
                            @error('quality_grade')
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 5: Storage Zone --}}
                    <div>
                        <label for="storage_zone_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Storage Zone <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <select id="storage_zone_id" name="storage_zone_id"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors
                                       {{ $errors->has('storage_zone_id') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                       text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">— No Zone Assigned —</option>
                            @foreach($storageZones as $zone)
                                @php
                                    $usage = $zone->capacity_units > 0
                                        ? round(($zone->used_units / $zone->capacity_units) * 100)
                                        : 0;
                                    $nearCapacity = $usage >= 90;
                                @endphp
                                <option value="{{ $zone->id }}"
                                        {{ old('storage_zone_id') == $zone->id ? 'selected' : '' }}
                                        {{ $nearCapacity ? 'disabled' : '' }}>
                                    {{ $zone->name }} — {{ $usage }}% full
                                    {{ $nearCapacity ? '(Near Capacity)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('storage_zone_id')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Zones at 90%+ capacity are disabled.</p>
                    </div>

                    {{-- Row 6: Notes --}}
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Notes <span class="text-gray-400 font-normal">(optional)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="3"
                                  placeholder="Any additional observations about this intake..."
                                  class="w-full px-3 py-2.5 text-sm border rounded-lg transition-colors resize-none
                                         {{ $errors->has('notes') ? 'border-red-400 bg-red-50 dark:bg-red-900/10' : 'border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700' }}
                                         text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 focus:border-transparent">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('raw-materials.index') }}"
                           class="px-5 py-2.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                            Register Material
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>