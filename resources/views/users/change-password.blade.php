<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Change Password') }}: {{ $user->fullname }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.update-password', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <!-- User Info -->
                        <div class="bg-gray-50 p-4 rounded-lg mb-6">
                            <div class="flex items-center space-x-4">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-12 h-12 rounded-full object-cover">
                                @endif
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $user->fullname }}</h3>
                                    <p class="text-sm text-gray-600">{{ $user->username }} ({{ $user->email }})</p>
                                    <span class="px-2 py-1 text-xs rounded {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Current Password (only for non-admin users changing their own password) -->
                        @if(Auth::user()->role !== 'admin' && Auth::id() === $user->id)
                        <div class="mb-4">
                            <x-input-label for="current_password" :value="__('Current Password')" />
                            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('current_password')" />
                        </div>
                        @endif

                        <!-- New Password -->
                        <div class="mb-4">
                            <x-input-label for="password" :value="__('New Password')" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        </div>

                        <!-- Confirm New Password -->
                        <div class="mb-6">
                            <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('password_confirmation')" />
                        </div>

                        <!-- Password Requirements -->
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                            <h4 class="font-medium text-blue-800">Password Requirements</h4>
                            <ul class="text-sm text-blue-700 mt-1 list-disc list-inside">
                                <li>Minimum 6 characters</li>
                                <li>Password and confirmation must match</li>
                                @if(Auth::user()->role !== 'admin' && Auth::id() === $user->id)
                                <li>Must provide current password for verification</li>
                                @endif
                            </ul>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ Auth::user()->role === 'admin' ? route('users.index') : route('dashboard') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Cancel') }}
                            </a>
                            
                            <x-primary-button>
                                {{ __('Update Password') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
