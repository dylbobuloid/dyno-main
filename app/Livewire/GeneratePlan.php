<?php

namespace App\Livewire;

use App\Models\Climb;
use Livewire\Component;
use OpenAI\Laravel\Facades\OpenAI;


class GeneratePlan extends Component
{

    public $numOfEntriesSelected;
    public $generatedPlan = "";
    public $isPlanGenerated;
    private $currentClimbNum = 0;

    public function generate()
    {

        

        $selectedClimbs = Climb::latest()->take($this->numOfEntriesSelected)->get();
        
 
        $promptInput = $selectedClimbs->map(function ($item, $key)  {
            $this->currentClimbNum+= 1;
            $grade = "{$item->grade}";
            $style = "{$item->style}";
            $notes = "{$item->notes}";

            
            return "\n Climb Number: {$this->currentClimbNum}\n Grade: {$grade} \n Style: {$style} \n Notes: {$notes}";
         })->join(' \n ');




        $result = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a climbing plan generator, that suggests training programs to users. You will be provided with user's climbing notes, the grade and the style of climb. Suggest a training plan based on the inputs. Focus on excercises, warmups , hangboard exercises based on the user's notes. Do not use friendly language like \"certainly\". Don't suggest potentially dangerous training.  Dont comment about like \"Based on your recent climbs, here is a tailored training plan to improve your climbing skills:\""
                ],
                [
                    'role' => 'user',
                    'content' => $promptInput
                ]

            ],
        ]);
        
        $this->generatedPlan = $result->choices[0]->message->content;


    }
    public function render()
    {
        return view('livewire.generate-plan');
    }
}
