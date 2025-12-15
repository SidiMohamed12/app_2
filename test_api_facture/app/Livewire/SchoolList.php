<?php

namespace App\Livewire;

use App\Models\School;
use Livewire\Component;
use Livewire\WithPagination;

class SchoolList extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $schools = School::withCount('invoices')
            ->when($this->search, function ($query) {
                $query->where('nom_ecole', 'like', '%' . $this->search . '%');
            })
            ->orderBy('nom_ecole')
            ->paginate(10);

        return view('livewire.school-list', compact('schools'));
    }
}
