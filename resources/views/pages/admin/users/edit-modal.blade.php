{{-- ── Edit User Modals ─────────────────────────────────────── --}}
@foreach($allUsers as $user)
    <x-ui.modal name="edit-user-{{ $user->id }}" maxWidth="md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-gray-900">Edit User</h3>
                <button type="button" x-on:click="$dispatch('close-modal', 'edit-user-{{ $user->id }}')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                @csrf @method('PATCH')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required
                        class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ $user->email }}" required
                        class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400" />
                </div>

                <div x-data="{ isAdmin: {{ $user->role === 'admin' ? 'true' : 'false' }} }">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select name="role" x-on:change="isAdmin = $event.target.value === 'admin'"
                                class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                                <option value="citizen" {{ $user->role === 'citizen' ? 'selected' : '' }}>Citizen</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barangay</label>
                            <select name="barangay_id" class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                                <option value="">None</option>
                                @foreach($barangays as $brgy)
                                    <option value="{{ $brgy->id }}" {{ $user->barangay_id == $brgy->id ? 'selected' : '' }}>{{ $brgy->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Designation <span class="font-normal text-gray-400 text-xs">(Admin users only)</span></label>
                        <select name="org_role" class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400">
                            <option value="">None</option>
                            <option value="Local Health Worker" {{ $user->org_role === 'Local Health Worker' ? 'selected' : '' }}>Local Health Worker</option>
                            <option value="SPUP-CDC" {{ $user->org_role === 'SPUP-CDC' ? 'selected' : '' }}>SPUP-CDC</option>
                            <option value="Doctor" {{ $user->org_role === 'Doctor' ? 'selected' : '' }}>Doctor</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reset Password</label>
                    <div x-data="{ visible: false }" class="relative">
                        <input :type="visible ? 'text' : 'password'" name="new_password" placeholder="Leave blank to keep current password"
                            class="block w-full border-gray-300 text-sm shadow-sm focus:border-primary-400 focus:ring-primary-400 pr-10" />
                        <button type="button" @click="visible = !visible" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                            <svg x-show="!visible" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg x-show="visible" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Minimum 8 characters. Only fill if you want to change the password.</p>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-gray-100">
                    <x-ui.button variant="secondary" type="button" x-on:click="$dispatch('close-modal', 'edit-user-{{ $user->id }}')">Cancel</x-ui.button>
                    <x-ui.button variant="primary" type="submit">Save Changes</x-ui.button>
                </div>
            </form>
        </div>
    </x-ui.modal>
@endforeach
