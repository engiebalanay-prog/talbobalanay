{{-- ── Barangay health overview ─────────────────────────────────── --}}
@if($grouped->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-16 text-center">
        <svg class="w-10 h-10 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
        </svg>
        <p class="text-base text-gray-400 font-medium">No approved case reports in the last 30 days.</p>
        <p class="text-sm text-gray-300 mt-1">Once citizens submit and you approve reports, the analysis will appear here.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($grouped as $barangay)
            @php
                $wRisk      = $barangay['worst_risk'];
                $headerBg   = match($wRisk) {
                    'Critical' => 'bg-red-600',
                    'High'     => 'bg-orange-500',
                    'Moderate' => 'bg-amber-400',
                    default    => 'bg-gray-300',
                };
                $headerText = match($wRisk) {
                    'Critical', 'High' => 'text-white',
                    default            => 'text-gray-800',
                };
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                {{-- Card header: barangay name + overall stats --}}
                <div class="flex items-center justify-between px-5 py-3.5 {{ $headerBg }} {{ $headerText }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 opacity-80 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <span class="font-bold text-base">{{ $barangay['barangay'] }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm opacity-75">
                            {{ $barangay['diseases']->count() }} {{ Str::plural('disease', $barangay['diseases']->count()) }}
                        </span>
                        <div class="flex items-baseline gap-1">
                            <span class="font-extrabold text-xl tabular-nums">{{ $barangay['total_cases'] }}</span>
                            <span class="text-sm opacity-75">total cases</span>
                        </div>
                    </div>
                </div>

                {{-- Disease rows --}}
                <div class="divide-y divide-gray-100">
                    @foreach($barangay['diseases'] as $disease)
                        @php
                            $risk    = $disease['risk_level'];
                            $rowBg   = match($risk) {
                                'Critical' => 'bg-red-50',
                                'High'     => 'bg-orange-50',
                                'Moderate' => 'bg-amber-50',
                                default    => 'bg-white',
                            };
                        @endphp

                        <details class="group {{ $rowBg }}">
                            <summary class="px-5 py-3.5 cursor-pointer select-none list-none">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                                    <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                        <span class="text-sm font-semibold text-gray-800">{{ $disease['health_category'] }}</span>
                                        <x-ui.badge :status="$risk" />
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-xl font-extrabold text-gray-900 tabular-nums">{{ $disease['total_cases'] }}</span>
                                            <span class="text-sm text-gray-400">case{{ $disease['total_cases'] !== 1 ? 's' : '' }}</span>
                                        </div>
                                        <svg class="w-4 h-4 text-gray-400 shrink-0 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                            </summary>

                            <div class="px-5 pb-4 pt-2 border-t border-gray-100 bg-white">
                                <p class="text-sm font-semibold text-gray-700 mb-2.5">Recommended Actions</p>
                                <ul class="space-y-2">
                                    @foreach($disease['tasks'] as $task)
                                        <li class="flex items-start gap-2.5 text-sm text-gray-700">
                                            <svg class="w-4 h-4 mt-0.5 text-primary-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $task }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
