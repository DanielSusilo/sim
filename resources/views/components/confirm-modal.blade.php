@props([
    'name' => 'confirm-modal',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
])

<div
    x-data="{ open: false, actionUrl: '', method: 'DELETE', itemName: '' }"
    x-on:open-confirm-{{ $name }}.window="
        open = true;
        actionUrl = $event.detail.url || '';
        method = $event.detail.method || 'DELETE';
        itemName = $event.detail.name || '';
    "
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-900/60 backdrop-blur-sm"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div
        @click.outside="open = false"
        class="w-full max-w-md bg-white rounded-2xl border border-beige-200 shadow-card p-6"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
    >
        <div class="flex items-start gap-4">
            <div class="shrink-0 w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                <x-icon name="alert-circle" class="w-6 h-6" />
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-base font-bold text-navy-800">{{ $title }}</h3>
                <p class="mt-1.5 text-sm text-navy-500 leading-relaxed">
                    {{ $message }}
                    <span x-show="itemName" class="font-semibold text-navy-800" x-text="' (' + itemName + ')'"></span>
                </p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button" @click="open = false" class="sim-btn-secondary">
                {{ $cancelText }}
            </button>
            <form :action="actionUrl" method="POST" class="inline">
                @csrf
                <input type="hidden" name="_method" :value="method">
                <button type="submit" class="sim-btn-danger">
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
</div>
