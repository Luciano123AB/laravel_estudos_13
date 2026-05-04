<?php

use Livewire\Component;

new class extends Component
{

    public string $name = "Valor da propriedade";
    public string $value, $php_value;

    public function mount($value, $php_value) {
        $this->value = $value;
        $this->php_value = $php_value;
    }
};
?>

<div>
    <p class="display-6 text-center text-info">Conteúdo de um componente inline.</p>

    <p class="display-6 text-center text-info">O valor da propriedade é: <strong class="text-warning">{{ $name }}</strong></p>

    <p class="display-6 text-center text-info">O valor passado para o componente é: <strong class="text-warning">{{ $value }}</strong></p>
    <p class="display-6 text-center text-info">O valor passado para o componente é (PHP): <strong class="text-warning">{{ $php_value }}</strong></p>
</div>