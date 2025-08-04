<?php

namespace App\Livewire;

use App\Models\Producto;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithPagination;

class ProductSearch extends Component
{
    use WithPagination;
    public $search = '';

    public function render()
    {
        return view('livewire.product-search', [
            'productos' => Producto::where('nombre', 'like', "%{$this->search}%")
                ->with('categoria:id,nombre')
                ->paginate(10)
        ])->with('pagination', 'vendor.pagination.tailwind');
    }
}
