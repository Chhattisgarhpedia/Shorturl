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
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

    <div class="py-4">
        <div class="d-flex justify-content-between max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Super Admin --}}
        @if(auth()->user()->role === 'super_admin')

            <a href="{{ route('companies.index') }}" class="btn btn-primary"style="background-color: blue; color:white; margin:10px;">
                Companies
            </a>


            <a href="{{ route('short-urls.index') }}" class="btn btn-info" style="background-color: blue; color:white; margin:10px;">
                View URLs
            </a>

        @endif

        {{-- Admin --}}
        @if(auth()->user()->role === 'admin')

            <a href="{{ route('users.invite') }}" class="btn btn-success" style="background-color: blue; color:white; margin:10px;">
                Invite User
            </a>

            <a href="{{ route('short-urls.create') }}" class="btn btn-primary" style="background-color: blue; color:white; margin:10px;">
                Create URL
            </a>

            <a href="{{ route('short-urls.index') }}" class="btn btn-info" style="background-color: blue; color:white; margin:10px;">
                View URLs
            </a>

        @endif

        {{-- Member --}}
        @if(auth()->user()->role === 'member')
          
            <a href="{{ route('short-urls.create') }}" class="btn btn-primary" style="background-color: blue; color:white; margin:10px;">
                Create URL
            </a>

            <a href="{{ route('short-urls.index') }}" class="btn btn-info" style="background-color: blue; color:white; margin:10px;">
                View URLs
            </a>

        @endif
        </div>
    </div>
</x-app-layout>
