<x-app-layout>
    <x-slot name="title">Health Guide</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Health Guide</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Disclaimer --}}
            <div class="border border-amber-200 bg-amber-50 px-4 py-3 flex gap-3 items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.645-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-amber-800">This is for information only, not a diagnosis.</p>
                    <p class="text-xs text-amber-700 mt-0.5">The tips below are general health guidance. If you have symptoms, please visit your nearest health center immediately.</p>
                </div>
            </div>

            {{-- Disease accordion list --}}
            <div
                x-data="{ active: null, selectDisease(id) { this.active = this.active === id ? null : id; } }"
                class="space-y-3"
            >
                <p class="text-xs text-gray-500">Tap a disease to expand prevention tips and what to do if infected.</p>

                @foreach($healthCategories as $cat)
                    @if(($cat->prevention_tips && count($cat->prevention_tips) > 0) || ($cat->action_steps && count($cat->action_steps) > 0))
                        @php
                            $defaults = [
                                'Dengue'       => ['bg' => 'bg-red-50',   'border' => 'border-red-200',   'heading' => 'text-red-700'],
                                'Tuberculosis' => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200',  'heading' => 'text-blue-700'],
                                'Malnutrition' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'heading' => 'text-green-700'],
                                'Hypertension' => ['bg' => 'bg-pink-50',  'border' => 'border-pink-200',  'heading' => 'text-pink-700'],
                                'Diarrhea'     => ['bg' => 'bg-sky-50',   'border' => 'border-sky-200',   'heading' => 'text-sky-700'],
                            ];
                            $colors = $defaults[$cat->name] ?? ['bg' => 'bg-gray-50', 'border' => 'border-gray-200', 'heading' => 'text-gray-700'];
                            $prevention = $cat->prevention_tips ?? [];
                            $actions    = $cat->action_steps ?? [];
                            $hasGuide   = count($prevention) > 0 || count($actions) > 0;
                            $uniqueId   = 'guide-' . $cat->id;
                        @endphp

                        @if($hasGuide)
                        <div
                            class="border {{ $colors['border'] }} overflow-hidden"
                            x-bind:class="active === '{{ $uniqueId }}' ? '{{ $colors['bg'] }}' : 'bg-white'"
                        >
                            <button type="button" x-on:click="selectDisease('{{ $uniqueId }}')" class="w-full flex items-center justify-between px-4 py-3 text-left gap-3">
                                <div class="flex flex-col min-w-0 text-left">
                                    <span class="font-semibold text-gray-900 text-base">{{ $cat->name }}</span>
                                    @if($cat->description)
                                        <span class="text-sm text-gray-500 mt-0.5 leading-snug">{{ $cat->description }}</span>
                                    @endif
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0" x-bind:class="active === '{{ $uniqueId }}' ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>

                            <div x-show="active === '{{ $uniqueId }}'" x-collapse x-cloak class="px-4 pb-5 space-y-5">
                                @if(count($prevention) > 0)
                                <div>
                                    <p class="text-xs font-bold {{ $colors['heading'] }} mb-2">How to Prevent {{ $cat->name }}</p>
                                    <ul class="space-y-1.5">
                                        @foreach($prevention as $tip)
                                        <li class="flex gap-2 text-sm text-gray-700">
                                            <span class="text-green-500 shrink-0 mt-0.5">&#10003;</span>
                                            <span>{{ $tip }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif

                                @if(count($actions) > 0)
                                <div class="border-t {{ $colors['border'] }} pt-4">
                                    <p class="text-xs font-bold {{ $colors['heading'] }} mb-2">If You Have {{ $cat->name }}</p>
                                    <ul class="space-y-1.5">
                                        @foreach($actions as $step)
                                        <li class="flex gap-2 text-sm text-gray-700">
                                            <span class="text-primary-500 font-bold shrink-0 mt-0.5">&rarr;</span>
                                            <span>{{ $step }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                    <div class="mt-3 inline-flex items-center gap-2 px-3 py-2 bg-primary-700 text-white text-xs font-semibold">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                        When in doubt &rarr; Go to your nearest health center
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    @endif
                @endforeach

                @if($healthCategories->every(fn ($c) => empty($c->prevention_tips) && empty($c->action_steps)))
                    <p class="text-sm text-gray-400 text-center py-8">No health guide content available yet.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
