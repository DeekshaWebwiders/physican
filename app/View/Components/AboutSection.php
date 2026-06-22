<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\HomepageContent;

class AboutSection extends Component
{
    public $content;

    public function __construct(HomepageContent $content = null)
    {
        $this->content = $content;
    }

    public function render()
    {
        return view('components.about-section');
    }
}