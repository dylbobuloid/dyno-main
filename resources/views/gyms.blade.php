
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 leading-tight flex justify-center py-2">
            {{ __('Climbs') }}
        </h2>
    </x-slot>
    <div><livewire:create-climbing-centre /></div>
    <div><livewire:view-climbing-centres /></div>

</x-app-layout>