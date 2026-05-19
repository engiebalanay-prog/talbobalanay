<x-guest-layout>
    <x-slot name="title">Registration Pending</x-slot>

    <div class="text-center py-4">

        {{-- Checkmark icon --}}
        <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-50 border-2 border-primary-200 rounded-full mb-5">
            <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="w-8 h-0.5 bg-primary-500 mx-auto mb-4"></div>
        <h2 class="text-2xl font-bold text-gray-900">Registration Submitted</h2>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed max-w-xs mx-auto">
            Your account is now pending review. A municipal health officer will approve your account before you can log in.
        </p>
    </div>

    <div class="mt-6 border border-amber-200 bg-amber-50 px-4 py-4 space-y-2">
        <p class="text-sm font-semibold text-amber-800 flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
            What happens next?
        </p>
        <ul class="text-sm text-amber-700 space-y-1 pl-6 list-disc">
            <li>The admin will review your registration details.</li>
            <li>Once approved, you can log in using your credentials.</li>
            <li>If you have questions, visit the Luna, Apayao Municipal Health Office.</li>
        </ul>
    </div>

    <div class="mt-6">
        <a href="{{ route('login') }}"
           class="block w-full text-center px-4 py-2.5 bg-primary-700 text-white text-sm font-semibold hover:bg-primary-800 transition-colors">
            Back to Login
        </a>
    </div>

</x-guest-layout>
