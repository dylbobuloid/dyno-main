<div class="bg-white rounded-xl shadow mt-10 p-12">
    <form wire:submit="save">

        <p class="text-xl">Add Climbing Centre</p>
        <label for="name">Centre Name:</label><br>
        <input type="text" id="name" name="name" placeholder="The Nest" wire:model="name">

        <div>
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <br>


        <label for="location">Centre Location:</label><br>
        <input type="text" id="location" name="location" placeholder="Hayes" wire:model="location">

        <div>
            @error('location')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <input type="checkbox" id="indoors" name="indoors" wire:model="indoors">
        <label for="indoors"> Indoors? </label><br>

        <br>
        <br>
        <input type="submit"
            class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
            value="Submit">

    </form>
</div>
