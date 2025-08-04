<?php

namespace App\Livewire;

use App\Models\Factura;
use Livewire\Component;

class InvoicesSearch extends Component
{
    public $search = '';

    public function render()
    {
        return view('livewire.invoices-search', [
            'facturas' => Factura::paginate(10)
        ])->with('pagination', 'vendor.pagination.tailwind');
    }
}
