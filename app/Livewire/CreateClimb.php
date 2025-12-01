<?php

namespace App\Livewire;
use App\Models\Climb;
use App\Models\ClimbingCentre;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use Illuminate\Validation\Rules\File;

class CreateClimb extends Component
{
    use WithFileUploads;

    public $enteredClimbingCentre = '';
    public $climbingCentreResults = [];
    public $climbingCentreId;


    public $file;
    public $grade = '';
    public $style = '';
    public $notes = '';
    public $fileName = '';

    public function rules()
    {
        return [
            'file' => 'required|mimes:mp4',
            'grade' => 'required|min:2',
            'style' => 'required|min:3',
            'notes' => 'required|min:5',
        ];
    }

    public function mount()
    {
        $this->climbingCentreResults = ClimbingCentre::take(10)
        ->get();

    }

    public function render()
    {
        return view('livewire.create-climb');
    }

    public function save()
    {
        $this->validate(); 

        $uploadedFile = $this->file->store('files', ['disk' => 'public']);

        $climb = new Climb([
            'grade' => $this->grade,
            'style' => $this->style,
            'notes' => $this->notes,
            'fileName' => $uploadedFile,

           // 'user_id' => Auth::id(),
        ]);

        $climb->user()->associate(Auth::user());
        $climb->climbingCentre()->associate(ClimbingCentre::find($this->climbingCentreId));

        $climb->save();
        $this->redirect('/climbs'); 
    }


    public function updatedEnteredClimbingCentre()
    {   
        if($this->enteredClimbingCentre != '') { 
 
            // An array of SearchResults
            $this->climbingCentreResults = 
            ClimbingCentre::query()
            ->when($this->enteredClimbingCentre, function ($query, $enteredClimbingCentre) {
                return $query->where('name', 'LIKE', '%' . $enteredClimbingCentre . '%');
            })
            ->orderBy('name')
            ->limit(25)
            ->get();
        } else {
            $this->climbingCentreResults = [];
        }
    }

    #[On("centre-selected")]
    public function handleSelectedCentre($climbingCentreId)
    {
       $this->climbingCentreId = $climbingCentreId; 
    }


    
    
}