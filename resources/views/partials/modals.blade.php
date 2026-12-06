{{-- Theme Live Preview Modal --}}
<div id="theme-preview-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/80 p-4 backdrop-blur-sm sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-theme-title">
    <div class="flex min-h-full items-center justify-center">
        <div class="fixed inset-0" data-close-modal aria-hidden="true"></div>

        <div class="relative w-full max-w-4xl overflow-hidden rounded-2xl border border-white/10 bg-[#101219] shadow-2xl">
            <div class="flex items-center justify-between border-b border-white/[0.08] px-5 py-4 sm:px-6">
                <div class="flex flex-wrap items-center gap-3">
                    <h3 id="modal-theme-title" class="font-display text-lg font-bold text-white">Theme Preview</h3>
                    <span id="modal-theme-tier" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"></span>
                    <span id="modal-theme-category" class="text-xs text-slate-400"></span>
                </div>
                <button
                    type="button"
                    data-close-modal
                    aria-label="Close preview"
                    class="rounded-lg border border-white/10 bg-white/[0.04] p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-[#08090D]">
                        <img id="modal-theme-image" src="" alt="" class="aspect-video w-full object-cover">
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-2.5">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Price</div>
                            <div id="modal-theme-price" class="mt-0.5 font-display text-sm font-semibold text-white"></div>
                        </div>
                        <div class="rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-2.5">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Version</div>
                            <div id="modal-theme-version" class="mt-0.5 font-mono text-sm text-slate-200"></div>
                        </div>
                        <div class="rounded-lg border border-white/[0.07] bg-white/[0.02] px-3 py-2.5">
                            <div class="text-[11px] uppercase tracking-wider text-slate-500">Compatibility</div>
                            <div id="modal-theme-support" class="mt-0.5 font-mono text-sm text-blue-300"></div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-between lg:col-span-5">
                    <div>
                        <p id="modal-theme-description" class="text-sm leading-relaxed text-slate-300"></p>

                        <h4 class="mt-5 text-xs font-semibold uppercase tracking-wider text-slate-400">Included in Package</h4>
                        <ul id="modal-theme-highlights" class="mt-3 space-y-2.5"></ul>

                        <div id="modal-theme-notice" class="mt-4 hidden rounded-lg border border-violet-500/30 bg-violet-500/10 p-3 text-xs leading-relaxed text-violet-200"></div>
                    </div>

                    <div class="mt-6 flex flex-col gap-2.5 border-t border-white/[0.08] pt-4 sm:flex-row">
                        <button
                            id="modal-theme-action"
                            type="button"
                            class="flex-1 cursor-pointer rounded-lg bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110"
                        >
                            Get Theme
                        </button>
                        <button
                            type="button"
                            data-close-modal
                            class="cursor-pointer rounded-lg border border-white/10 bg-white/[0.03] px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/[0.07] hover:text-white"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Informational Modal (Docs / Support / Terms / Privacy) --}}
<div id="info-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/80 p-4 backdrop-blur-sm sm:p-6" role="dialog" aria-modal="true" aria-labelledby="info-modal-title">
    <div class="flex min-h-full items-center justify-center">
        <div class="fixed inset-0" data-close-info-modal aria-hidden="true"></div>

        <div class="relative w-full max-w-lg rounded-2xl border border-white/10 bg-[#101219] p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span id="info-modal-badge" class="inline-flex rounded-full border border-blue-400/25 bg-blue-500/10 px-2.5 py-0.5 text-[11px] font-medium text-blue-300"></span>
                    <h3 id="info-modal-title" class="mt-2 font-display text-lg font-bold text-white"></h3>
                </div>
                <button
                    type="button"
                    data-close-info-modal
                    aria-label="Close dialog"
                    class="rounded-lg border border-white/10 bg-white/[0.04] p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p id="info-modal-body" class="mt-4 text-sm leading-relaxed text-slate-300"></p>
            <div class="mt-6 flex justify-end">
                <button
                    type="button"
                    data-close-info-modal
                    class="cursor-pointer rounded-lg border border-white/10 bg-white/[0.04] px-4 py-2 text-sm font-medium text-white transition hover:bg-white/10"
                >
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
