 <x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('batches.index') }}" class="p-1.5 text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Create New Batch</h2>
                <p class="text-sm text-gray-500 mt-0.5">Register a new production batch from raw material</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">Batch Details</h3>
                </div>
                <form method="POST" action="{{ route('batches.store') }}" class="p-6 space-y-6">
                    @csrf

                    @if($errors->any())
                        <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                            <ul class="text-sm text-red-600 dark:text-red-300 list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Raw Material <span class="text-red-500">*</span>
                        </label>
                        <select name="raw_material_id"
                            class="w-full px-3 py-2.5 text-sm border rounded-lg border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                            <option value="">— Select Raw Material —</option>
                            @foreach($rawMaterials as $material)
                                <option value="{{ $material->id }}" {{ old('raw_material_id') == $material->id ? 'selected' : '' }}>
                                    {{ $material->name }} ({{ $material->material_type }}) —
                                    {{ $material->supplier->name ?? 'No Supplier' }}
                                </option>
                            @endforeach
                        </select>
                        @error('raw_material_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Quantity <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="quantity" value="{{ old('quantity') }}" step="0.001" min="0.001"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                            @error('quantity')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Unit <span class="text-red-500">*</span>
                            </label>
                            <select name="unit"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                                <option value="">— Unit —</option>
                                <option value="kg" {{ old('unit') === 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="g" {{ old('unit') === 'g' ? 'selected' : '' }}>Gram (g)</option>
                                <option value="litre" {{ old('unit') === 'litre' ? 'selected' : '' }}>Litre</option>
                                <option value="ml" {{ old('unit') === 'ml' ? 'selected' : '' }}>Millilitre</option>
                                <option value="unit" {{ old('unit') === 'unit' ? 'selected' : '' }}>Unit/Piece</option>
                            </select>
                            @error('unit')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Production Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="production_date"
                                value="{{ old('production_date', now()->format('Y-m-d')) }}"
                                max="{{ now()->format('Y-m-d') }}"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                            @error('production_date')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                Best Before Date
                            </label>
                            <input type="date" name="best_before_date" value="{{ old('best_before_date') }}"
                                class="w-full px-3 py-2.5 text-sm border rounded-lg border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                            @error('best_before_date')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Notes</label>
                        <textarea name="notes" rows="3"
                            class="w-full px-3 py-2.5 text-sm border rounded-lg resize-none border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500"
                            placeholder="Optional notes...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('batches.index') }}"
                            class="px-5 py-2.5 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-800 transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                            Create Batch
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    </x-app-layout>
    BLADE