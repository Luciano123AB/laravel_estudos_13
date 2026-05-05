<?php

namespace App\Livewire;

use Livewire\Component;

class PropertiesComponent extends Component
{

    public string $value01 = "Propriedade com valor definido";
    public string $value03, $value04;

    public function mount($value03, $value04) {
        $this->value03 = $value03;
        $this->value04 = $value04;
    }

    public function render()
    {

        $value02 = "Propriedade com valor definido dentro do método render";

        return view('livewire.properties-component')->with("value02", $value02);
    }
}
