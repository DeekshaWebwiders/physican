<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TeamSection extends Component
{
    public $teams;
    public $title;
    public $subtitle;

    public function __construct($teams = [], $title = null, $subtitle = null)
    {
        $this->teams = $teams;
        $this->title = $title;
        $this->subtitle = $subtitle;
    }

    public function render()
    {
        return view('components.team-section');
    }
}