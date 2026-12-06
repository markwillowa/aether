@php
    $brandName = $settings['brand_name'] ?? 'Aether';
    $footerTagline = $settings['footer_tagline'] ?? '';
    $footerDisclaimer = $settings['footer_disclaimer'] ?? '';
    $docsSummary = $settings['docs_summary'] ?? '';
    $supportSummary = $settings['support_summary'] ?? '';
    $termsSummary = $settings['terms_summary'] ?? '';
    $privacySummary = $settings['privacy_summary'] ?? '';
@endphp

<footer id="support" class="border-t border-white/[0.07] bg-[#06070A]">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-gradient-to-br from-violet-600/25 via-blue-600/20 to-transparent">
                        <svg class="h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 19h4.2l1.6-3.4h4.4L15.8 19H20L12 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.4 12.6L12 9.2l1.6 3.4h-3.2z" />
                        </svg>
                    </span>
                    <span class="font-display text-lg font-bold tracking-tight text-white">{{ $brandName }}</span>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-400">
                    {{ $footerTagline }}
                </p>
                <p class="mt-3 text-xs text-slate-500">
                    {{ $footerDisclaimer }}
                </p>
            </div>

            <div class="md:col-span-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-200">Platform</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('home') }}#about" class="transition hover:text-white">About</a></li>
                    <li><a href="{{ route('home') }}#aethercp" class="transition hover:text-white">AetherCP</a></li>
                    <li><a href="{{ route('themes.index') }}" class="transition hover:text-white">Theme Marketplace</a></li>
                    <li><a href="{{ route('customer.dashboard') }}" class="transition hover:text-white">Customer Portal</a></li>
                    <li><a href="{{ route('admin.login') }}" class="transition hover:text-white">Admin Panel</a></li>
                </ul>
            </div>

            <div class="md:col-span-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-200">Resources</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li>
                        <button
                            type="button"
                            data-info-modal
                            data-info-title="Documentation"
                            data-info-badge="Guides"
                            data-info-body="{{ $docsSummary }}"
                            class="cursor-pointer transition hover:text-white"
                        >
                            Documentation
                        </button>
                    </li>
                    <li>
                        <button
                            type="button"
                            data-info-modal
                            data-info-title="Customer Support"
                            data-info-badge="Help Center"
                            data-info-body="{{ $supportSummary }}"
                            class="cursor-pointer transition hover:text-white"
                        >
                            Support
                        </button>
                    </li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-200">Legal</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li>
                        <button
                            type="button"
                            data-info-modal
                            data-info-title="Terms and Conditions"
                            data-info-badge="Legal"
                            data-info-body="{{ $termsSummary }}"
                            class="cursor-pointer transition hover:text-white"
                        >
                            Terms and Conditions
                        </button>
                    </li>
                    <li>
                        <button
                            type="button"
                            data-info-modal
                            data-info-title="Privacy Policy"
                            data-info-badge="Legal"
                            data-info-body="{{ $privacySummary }}"
                            class="cursor-pointer transition hover:text-white"
                        >
                            Privacy Policy
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/[0.06] pt-6 text-xs text-slate-500 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} {{ $brandName }}. All rights reserved.</p>
            <p class="font-mono text-[11px] text-slate-500">AetherCP &bull; Ragnarok Online Web Platform</p>
        </div>
    </div>
</footer>
