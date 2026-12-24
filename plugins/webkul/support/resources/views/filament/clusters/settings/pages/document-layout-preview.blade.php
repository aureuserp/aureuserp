<div class="xl:sticky xl:top-20">
    <div class="rounded-2xl border border-gray-200 bg-gray-100 p-4 dark:border-white/10 dark:bg-gray-900/40">
        <div class="mb-3 flex items-center gap-2 px-1 text-xs font-medium text-gray-500 dark:text-gray-400">
            <x-filament::icon icon="heroicon-m-eye" class="h-4 w-4" />
            {{ __('support::filament/clusters/manage-document-layout.preview.title') }}
        </div>

        <div
            class="fi-doc-preview flex justify-center overflow-y-auto overflow-x-hidden rounded-lg bg-gray-200/70 p-3 dark:bg-gray-950/40 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-gray-400/70 dark:[&::-webkit-scrollbar-thumb]:bg-white/20 [&::-webkit-scrollbar]:w-1.5"
            style="height: 78vh;"
        >
            <iframe
                wire:key="doc-preview-{{ md5($html) }}"
                srcdoc="{{ $html }}"
                scrolling="no"
                onload="var f=this,p=f.closest('.fi-doc-preview');f.style.zoom='1';f.style.height=(f.contentWindow.document.body.scrollHeight)+'px';f.style.zoom=Math.min(1,(p.clientWidth-28)/794);"
                class="block h-full border-0 bg-white shadow-md"
                style="width: 794px;"
                title="{{ __('support::filament/clusters/manage-document-layout.preview.title') }}"
            ></iframe>
        </div>
    </div>
</div>
