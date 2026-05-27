<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Admin Dashboard</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700 text-center">
                <p class="text-gray-500 dark:text-gray-400">Admin dashboard — analytics coming in Phase 9</p>
                <div class="mt-4 flex justify-center gap-4">
                    <a href="{{ route('raw-materials.index') }}"
                        class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">Raw
                        Materials</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>