<?php

namespace App\Livewire;

use App\Models\Categoria;
use Livewire\Component;
use Livewire\WithPagination;

class CategorySearch extends Component
{
    use WithPagination;
    public $search = '';
    public function render()
    {
        $categorias = Categoria::where('nombre', 'LIKE', '%' . $this->search . '%')->paginate(10);
        return view('livewire.category-search', compact('categorias'));
    }
}
