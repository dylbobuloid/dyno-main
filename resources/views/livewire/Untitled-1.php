
        <div class="relative w-full h-screen p-4 flex flex-col  items-center bg-gray-100">
            <x-lwa::autocomplete
                name="climbingCentre"
                wire:model-text="enteredClimbingCentreSearchTerm"
                wire:model-id="selectedClimbingCentreId"
                wire:model-results="foundClimbingCentres"
                :options="[
                    'text'=> 'name',
                    'allow-new'=> 'false',
                ]" />
        </div>

        
    public function updatedSelectedClimbingCentreId()
    {
        $this->selectedClimbingCentre = ClimbingCentre::find($this->selectedClimbingCentreId);
        dd($this->selectedClimbingCentreId);
    }


    public function updatedEnteredClimbingCentreSearchTerm()
    {
        $this->getClimbingCentres();
    }

    public function getClimbingCentres()
    {
        $this->foundClimbingCentres = ClimbingCentre::query()
            ->when($this->enteredClimbingCentreSearchTerm, function ($query, $enteredClimbingCentreSearchTerm) {
                return $query->where('name', 'LIKE', '%' . $enteredClimbingCentreSearchTerm . '%');
            })
            ->orderBy('name')
            ->limit(25)
            ->get();


    }

    public $enteredClimbingCentreSearchTerm;
    public $selectedClimbingCentreId;
    public $foundClimbingCentres;
    public $selectedClimbingCentre;