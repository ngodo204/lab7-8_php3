<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Details') }}: {{ $user->fullname }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Avatar -->
                        @if($user->avatar)
                        <div class="md:col-span-2 text-center">
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-32 h-32 rounded-full object-cover mx-auto">
                        </div>
                        @endif

                        <!-- User Information -->
                        <div>
                            <h4 class="font-semibold text-gray-700">Full Name</h4>
                            <p class="text-gray-900">{{ $user->fullname }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Username</h4>
                            <p class="text-gray-900">{{ $user->username }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Email</h4>
                            <p class="text-gray-900">{{ $user->email }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Role</h4>
                            <span class="px-2 py-1 text-xs rounded {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Status</h4>
                            <span class="px-2 py-1 text-xs rounded {{ $user->active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $user->active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Created Date</h4>
                            <p class="text-gray-900">{{ $user->created_at->format('M d, Y H:i') }}</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-700">Last Updated</h4>
                            <p class="text-gray-900">{{ $user->updated_at->format('M d, Y H:i') }}</p>
                        </div>

                        @if($user->email_verified_at)
                        <div>
                            <h4 class="font-semibold text-gray-700">Email Verified</h4>
                            <p class="text-gray-900">{{ $user->email_verified_at->format('M d, Y H:i') }}</p>
                        </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-end mt-6 space-x-4">
                        <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Back to Users') }}
                        </a>
                        
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('users.edit', $user) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('Edit User') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
