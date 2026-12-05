<div x-data="toaster" x-on:toast.window="push($event.detail)" class="pointer-events-none fixed inset-x-0 bottom-5 z-50 flex flex-col items-center gap-2 px-4" aria-live="polite">
    <template x-for="item in items" :key="item.id">
        <div class="pointer-events-auto rounded-full px-4 py-2.5 text-[14px] font-semibold shadow-lift"
            x-bind:class="item.tone === 'danger' ? 'bg-danger text-white' : 'bg-ink text-canvas'" x-text="item.message"></div>
    </template>
</div>
