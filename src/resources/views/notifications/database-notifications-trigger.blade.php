<button
    x-data
    x-on:click="$dispatch('open-modal', { id: 'database-notifications' })"
    class="relative focus:outline-none"
    type="button"
    aria-label="Notificaciones"
>
    <x-heroicon-o-bell class="w-6 h-6 text-gray-600 dark:text-gray-300" />

    @if ($unreadNotificationsCount > 0)
        <span
            class="absolute top-0 right-0 inline-block w-5 h-5 text-xs font-bold text-white bg-red-600 rounded-full text-center leading-tight"
        >
            {{ $unreadNotificationsCount }}
        </span>
    @endif
</button>
