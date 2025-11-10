<div x-data="{ toasts: [] }"
    x-on:notify.window="
        toasts.push($event.detail);
        setTimeout(() => toasts.shift(), $event.detail.timeout || 5000);
    "
    class="pointer-events-none fixed right-4 top-4 z-50 flex flex-col gap-3">
    <template x-for="toast in toasts" :key="toast.id">
        <div class="pointer-events-auto" x-data="{}">
            <x-admin.toast x-bind:type="toast.type" x-bind:message="toast.message" />
        </div>
    </template>
</div>
