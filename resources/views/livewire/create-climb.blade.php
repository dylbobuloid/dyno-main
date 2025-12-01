<div class="bg-white rounded-xl shadow mt-10 p-12">
    <form wire:submit="save"
        x-data='{
                climbingCentreSelected(e) {
                    let value = e.target.value
                    let id = document.body.querySelector("datalist [value=\""+value+"\"]").dataset.value
                
                    // todo: Do something interesting with this
                    console.log(id);
                    $wire.dispatch("centre-selected", { climbingCentreId : id });
                }
            }'>


        <label for="grade">Grade:</label><br>
        <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text"
            id="grade" name="grade" placeholder="v4" wire:model="grade">

        <br>

        <label for="enteredClimbingCentre">Climbing Centre:</label>
        <br>
        <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            id="enteredClimbingCentre" type="text" list="climbingCentreOptions" wire:model="enteredClimbingCentre"
            x-on:change.debounce="climbingCentreSelected($event)">

        <datalist id="climbingCentreOptions">
            @foreach ($climbingCentreResults as $result)
                <option wire:key="{{ $result->id }}" data-value="{{ $result->id }}" value="{{ $result->name }}">
                </option>
            @endforeach
        </datalist>
        <div>
            @error('grade')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <br>

        <label for="style">Style:</label><br>
        <input class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="text"
            id="style" name="style" placeholder="Dyno" wire:model="style">

        <div>
            @error('style')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <label for="notes">Notes:</label><br>
        <textarea class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" id="notes"
            name="notes" placeholder="Climb was difficult on the overhang..." wire:model="notes">
        </textarea>
        <div>
            @error('notes')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <br>


        <label class="block">
            <span class="sr-only">Choose profile photo</span>
            <input type="file" wire:model="file"
                class="block w-full text-sm text-gray-500
                  file:me-4 file:py-2 file:px-4
                  file:rounded-lg file:border-0
                  file:text-sm file:font-semibold
                  file:bg-gray-800 file:text-white
                  hover:file:bg-gray-700
                  file:disabled:opacity-50 file:disabled:pointer-events-none
                ">
        </label>

        @error('file')
            <span class="error">{{ $message }}</span>
        @enderror

        <br>

        <input type="submit" value="Submit"
            class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">

    </form>
</div>
