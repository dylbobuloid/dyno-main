<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight flex justify-center py-2">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto p-6 lg:p-8 ">
            <div class="flex flex-col bg-white rounded-xl shadow mt-10 p-12 flex-wrap">
                <p class="text-xl">Welcome to Dyno</p>
                <p class="text-base">Please use the links at the top of the page to view or add your climbs. Generate training plan or view and add gyms.</p>
            </div>

        </div>
    </div>
</x-app-layout>
