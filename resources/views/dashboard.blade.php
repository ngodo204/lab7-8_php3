<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">{{ __("Welcome to Dashboard!") }}</h3>
                    
                    <div class="mb-4">
                        <h4 class="text-md font-medium mb-2">{{ __("User Information:") }}</h4>
                        <div class="bg-gray-50 p-4 rounded">
                            <p><strong>{{ __("Full Name:") }}</strong> {{ Auth::user()->fullname ?? 'N/A' }}</p>
                            <p><strong>{{ __("Username:") }}</strong> {{ Auth::user()->username ?? 'N/A' }}</p>
                            <p><strong>{{ __("Email:") }}</strong> {{ Auth::user()->email }}</p>
                            <p><strong>{{ __("Role:") }}</strong> 
                                <span class="px-2 py-1 text-xs rounded {{ Auth::user()->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst(Auth::user()->role ?? 'user') }}
                                </span>
                            </p>
                            <p><strong>{{ __("Status:") }}</strong> 
                                <span class="px-2 py-1 text-xs rounded {{ Auth::user()->active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ Auth::user()->active ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                            @if(Auth::user()->avatar)
                                <p><strong>{{ __("Avatar:") }}</strong></p>
                                <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-16 h-16 rounded-full mt-2">
                            @endif
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="mt-6">
                        <h4 class="text-md font-medium mb-2">{{ __("Quick Actions:") }}</h4>
                        <div class="flex space-x-4">
                            <a href="{{ route('users.change-password', Auth::user()) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                {{ __('Change Password') }}
                            </a>
                            
                            <a href="{{ route('profile.edit') }}" 
                               class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                {{ __('Edit Profile') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
