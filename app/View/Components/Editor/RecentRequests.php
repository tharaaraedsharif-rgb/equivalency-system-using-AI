<?php

namespace App\View\Components\Editor;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\EquivalencyRequest;
use Illuminate\Support\Facades\Auth;

class RecentRequests extends Component
{
    public $requests;


    public function __construct(public string $role = 'editor')
    {
        $query = EquivalencyRequest::latest();


        if ($this->role === 'editor') {

            $query->where('editor_id', Auth::id());

        }


        $this->requests = $query->paginate(5);
    }


    public function render(): View|Closure|string
    {
        return view('components.editor.recent-requests');
    }
}
