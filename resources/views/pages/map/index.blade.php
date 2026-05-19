<x-app-layout>
    <x-slot name="title">Map</x-slot>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Municipality Case Report Map</h2>
                <p class="text-sm text-gray-500 mt-0.5">Approved case reports &middot; last 30 days</p>
            </div>
            <button type="button" x-data="" x-on:click="$dispatch('open-modal', 'map-info')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 transition-colors self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                </svg>
                How to read this map
            </button>
        </div>
    </x-slot>

    {{-- ── Map Info Modal ──────────────────────────────────── --}}
    <x-ui.modal name="map-info" maxWidth="lg">
        <div class="divide-y divide-gray-100">
            <div class="px-5 py-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900">How to Read the PHC Map</h3>
                <button type="button" x-on:click="$dispatch('close-modal', 'map-info')" class="text-gray-400 hover:text-gray-600 ml-4 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4 space-y-4 text-sm text-gray-700 overflow-y-auto max-h-[60vh]">
                <div>
                    <p class="font-semibold text-gray-800 mb-1">What is shown?</p>
                    <p>This map displays all <strong>approved</strong> case reports from the <strong>last 30 days</strong> across all barangays in Luna, Apayao. Only verified data is shown. Pending and rejected reports are excluded.</p>
                </div>

                <div>
                    <p class="font-semibold text-gray-800 mb-2">Reading the map circles</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li><strong>Each circle</strong> represents one disease category in one barangay.</li>
                        <li><strong>Circle color</strong> corresponds to the disease category — each category has a unique color, shown in the filter bar and legend panel.</li>
                        <li><strong>Circle size</strong> reflects the number of cases — larger circles mean more reported cases.</li>
                        <li>Multiple circles at one location indicate multiple active disease categories in that barangay. They are slightly offset so you can distinguish them.</li>
                        <li><strong>Click a circle</strong> to see a full breakdown of all diseases in that barangay, with case counts for each.</li>
                    </ul>
                </div>

                <div>
                    <p class="font-semibold text-gray-800 mb-2">Understanding the charts</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li><strong>Cases per Barangay (Stacked Bar)</strong> — shows total active cases per barangay, broken down by disease category. Taller bars mean a higher overall case load.</li>
                        <li><strong>Disease Distribution (Doughnut)</strong> — shows the proportion of each disease category relative to all cases. Larger slices = greater share of reported illness.</li>
                    </ul>
                </div>

                <div>
                    <p class="font-semibold text-gray-800 mb-1">Filter bar</p>
                    <p>Use the checkboxes at the top to show or hide specific disease categories on the map. Unchecking a category removes its circles from the map — the charts in the lower panel still reflect all data.</p>
                </div>
            </div>

            <div class="px-5 py-4">
                <x-ui.button variant="primary" type="button" x-on:click="$dispatch('close-modal', 'map-info')" class="w-full">
                    Got it
                </x-ui.button>
            </div>
        </div>
    </x-ui.modal>
    <x-map.popup-helpers />

    {{-- ── Filter Bar ──────────────────────────────────────────────────── --}}
    <div class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-20">
        <div class="px-4 py-2.5">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                <span class="text-sm font-semibold text-gray-500 uppercase shrink-0" style="letter-spacing:.06em">Show</span>
                <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-x-5 gap-y-1.5">
                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                        <input type="checkbox" id="toggle-all" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" checked>
                        <span class="text-sm font-medium text-gray-700">All</span>
                    </label>
                    @foreach($categories as $cat)
                        <label class="flex items-center gap-1.5 cursor-pointer select-none min-w-0">
                            <input type="checkbox" class="category-checkbox rounded border-gray-300 text-primary-600 focus:ring-primary-500 shrink-0" value="{{ $cat->id }}" checked>
                            <span class="cat-dot inline-block w-2.5 h-2.5 rounded-full bg-gray-300 shrink-0" data-cat-id="{{ $cat->id }}"></span>
                            <span class="text-sm text-gray-700 truncate">{{ $cat->name }}</span>
                        </label>
                    @endforeach
                </div>
                <span id="case-count-label" class="text-sm text-gray-400 sm:ml-auto hidden"></span>
            </div>
        </div>
    </div>

    {{-- Map + Side panel layout --}}
    <div class="flex flex-col lg:flex-row">

        {{-- Map --}}
        <div class="flex-1 min-w-0">
            <x-map.leaflet-base map-id="phc-map" height="560px" mobile-height="380px" />
        </div>

        {{-- Side panel --}}
        <aside class="w-full lg:w-72 xl:w-80 bg-white border-t border-gray-100 lg:border-t-0 lg:border-l border-gray-200 flex flex-col">
            <div class="px-4 py-3 border-b border-gray-100 bg-primary-50/60 flex-shrink-0">
                <p class="text-sm font-semibold text-primary-700">Disease Overview</p>
                <p class="text-sm text-gray-400 mt-0.5">Luna, Apayao / last 30 days</p>
            </div>
            <div id="panel-legend" class="overflow-y-auto px-4 py-1 max-h-60 lg:flex-1 lg:max-h-none">
                <p class="text-sm text-gray-300 text-center pt-6">Loading map data&hellip;</p>
            </div>
            <div class="px-4 py-3 border-t border-gray-100 space-y-2 flex-shrink-0">
                <p id="panel-summary" class="text-sm text-gray-400 leading-relaxed"></p>
                <button id="btn-recenter" type="button"
                    class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-sm font-semibold text-primary-700 bg-primary-50 border border-primary-200 hover:bg-primary-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    Re-center Map
                </button>
            </div>
        </aside>
    </div>

    {{-- ── Data Visualization ──────────────────────────────────────── --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Cases per Barangay</h3>
            <div style="position:relative; height:260px;">
                <canvas id="map-chart-barangay"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Disease Distribution</h3>
            <div style="position:relative; height:260px;">
                <canvas id="map-chart-doughnut"></canvas>
            </div>
        </div>
    </div>

    @include('pages.map.map-scripts')

</x-app-layout>
