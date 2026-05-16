<div {{ $attributes->merge(['class' => 'p-4 rounded-lg border border-zinc-200 bg-white dark:bg-zinc-800 dark:border-zinc-700']) }}>
    <div class="flex gap-3">
        {{ $slot }}
    </div>
</div>
