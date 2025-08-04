<?php

namespace App\Livewire;

use App\Models\Pedido;
use Livewire\Component;
use Livewire\WithPagination;

class OrderSearch extends Component
{
    use WithPagination;

    protected $search = "";
    public function render()
    {
        $pedidos = Pedido::paginate(20);
        return view('livewire.order-search', compact('pedidos'));
    }
}
