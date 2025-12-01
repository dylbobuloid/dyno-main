<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight flex justify-center py-2">
            {{ __('Add Climb') }}
        </h2>
    </x-slot>
   <div><livewire:create-climb /></div>
   
</x-app-layout>