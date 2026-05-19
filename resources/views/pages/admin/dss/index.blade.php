<x-app-layout>
    <x-slot name="title">Decision Support</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Decision Support</h2>
                <p class="text-sm text-gray-500 mt-0.5">30-day rolling analysis &middot; Luna, Apayao</p>
            </div>
            <div class="flex items-center gap-2 self-start">
                <button type="button" x-data="" x-on:click="$dispatch('open-modal', 'dss-info')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    How to read this page
                </button>
                @if($summary['critical_count'] > 0 || $summary['high_count'] > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-semibold bg-rose-100 text-rose-800 rounded-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        {{ $summary['critical_count'] + $summary['high_count'] }} area(s) need attention
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    {{-- ── DSS Information Modal ───────────────────────────────────────── --}}
    <x-ui.modal name="dss-info" maxWidth="lg">
        <div class="divide-y divide-gray-100">
            <div class="px-5 py-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900">How to Read the Decision Support Page</h3>
                <button type="button" x-on:click="$dispatch('close-modal', 'dss-info')" class="text-gray-400 hover:text-gray-600 ml-4 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4 space-y-4 text-sm text-gray-700 overflow-y-auto max-h-[60vh]">
                <div>
                    <p class="font-semibold text-gray-800 mb-1">What is this page?</p>
                    <p>This page analyses all <strong>approved</strong> case reports from the <strong>last 30 days</strong>. It groups them by barangay and disease, then assigns a risk level based on case count thresholds.</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-800 mb-2">Risk Levels</p>
                    <div class="space-y-2">
                        <div class="flex items-start gap-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-bold bg-red-100 text-red-700 shrink-0 mt-0.5">Critical</span>
                            <p>30 or more cases. Immediate outbreak response required.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-bold bg-orange-100 text-orange-700 shrink-0 mt-0.5">High</span>
                            <p>15–29 cases. Elevated surveillance and response needed.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-bold bg-amber-100 text-amber-700 shrink-0 mt-0.5">Moderate</span>
                            <p>5–14 cases. Preventive measures advised.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-bold bg-gray-100 text-gray-600 shrink-0 mt-0.5">Low</span>
                            <p>Under 5 cases. Routine monitoring.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="font-semibold text-gray-800 mb-1">Barangay Cards</p>
                    <p>Click any disease row to see recommended actions. Cards are sorted by severity — most critical areas appear first.</p>
                </div>
            </div>

            <div class="px-5 py-4">
                <x-ui.button variant="primary" type="button" x-on:click="$dispatch('close-modal', 'dss-info')" class="w-full">
                    Got it
                </x-ui.button>
            </div>
        </div>
    </x-ui.modal>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- ── Summary Stats ─────────────────────────────── --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5">
                <x-ui.stat-card
                    label="Total Cases"
                    :value="number_format($summary['total_cases'])"
                    description="Approved reports, last 30 days"
                    accent="primary" />
                <x-ui.stat-card
                    label="Affected Barangays"
                    :value="$summary['affected_barangays']"
                    description="With at least one approved case"
                    accent="amber" />
                <x-ui.stat-card
                    label="Critical Alerts"
                    :value="$summary['critical_count']"
                    description="Barangay-disease pairs at Critical"
                    accent="red" />
                <x-ui.stat-card
                    label="High Risk"
                    :value="$summary['high_count']"
                    description="Barangay-disease pairs at High"
                    accent="orange" />
            </div>

            {{-- ── Charts ─────────────────────────────────────── --}}
            @if($summary['total_cases'] > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-ui.chart-card class="md:col-span-2">
                        <x-chart.bar
                            id="chart-cases-by-barangay"
                            title="Cases per Barangay (by Disease)"
                            :labels="$barangayNames"
                            :datasets="$chartByBarangay"
                            :stacked="true"
                            height="260px" />
                    </x-ui.chart-card>

                    <x-ui.chart-card class="md:col-span-2">
                        <x-chart.doughnut
                            id="chart-risk-distribution"
                            title="Risk Level Distribution"
                            :labels="$riskLabels"
                            :data="$riskCounts"
                            :colors="$riskColors"
                            height="240px" />
                    </x-ui.chart-card>
                </div>
            @endif

            @include('pages.admin.dss.barangay-cards')

            {{-- ── Risk Threshold Settings ───────────────────────────────── --}}
            <section>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Risk Level Thresholds</h3>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    @if(session('success'))
                        <x-ui.alert type="success" class="mb-4">{{ session('success') }}</x-ui.alert>
                    @endif
                    <form method="POST" action="{{ route('admin.dss.thresholds') }}">
                        @csrf
                        <p class="text-xs text-gray-400 mb-4">Case count per barangay-disease pair (last 30 days) that triggers each risk level.</p>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-amber-600 mb-1">Moderate (≥ cases)</label>
                                <input type="number" name="moderate" value="{{ old('moderate', $thresholds['moderate']) }}"
                                    min="1" max="9999" required
                                    class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                                @error('moderate')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-orange-600 mb-1">High (≥ cases)</label>
                                <input type="number" name="high" value="{{ old('high', $thresholds['high']) }}"
                                    min="1" max="9999" required
                                    class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                                @error('high')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-red-600 mb-1">Critical (≥ cases)</label>
                                <input type="number" name="critical" value="{{ old('critical', $thresholds['critical']) }}"
                                    min="1" max="9999" required
                                    class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                                @error('critical')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <x-ui.button variant="primary" type="submit" size="sm">Save Thresholds</x-ui.button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
