@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-forest-200 bg-forest-50 px-4 py-3.5 text-sm font-medium text-forest-700 shadow-soft">
        <div class="flex items-center gap-3">
            <x-icon name="check-circle" class="w-5 h-5 text-forest-600 shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" @click="show = false" class="text-forest-500 hover:text-forest-700">
            <x-icon name="x" class="w-4 h-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition class="mb-6 flex items-center justify-between gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm font-medium text-red-700 shadow-soft">
        <div class="flex items-center gap-3">
            <x-icon name="alert-circle" class="w-5 h-5 text-red-600 shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" @click="show = false" class="text-red-500 hover:text-red-700">
            <x-icon name="x" class="w-4 h-4" />
        </button>
    </div>
@endif
