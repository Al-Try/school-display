<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{Announcement, Video, Organization, RunningText, Setting};

class DisplayBoard extends Component
{
    public $announcements;
    public $videos;
    public $organizations;
    public $runningTexts;
    public $settings;

    public $currentVideoIndex = 0;
    public $currentAnnouncementIndex = 0;

    protected $listeners = ['refreshDisplay' => '$refresh'];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->announcements = Announcement::latest()->get();
        $this->videos = Video::latest()->get();
        $this->organizations = Organization::all();
        $this->runningTexts = RunningText::where('is_active', true)->get();
        $this->settings = Setting::first();
    }

    public function nextVideo()
    {
        $this->currentVideoIndex = ($this->currentVideoIndex + 1) % max(count($this->videos), 1);
    }

    public function nextAnnouncement()
    {
        $this->currentAnnouncementIndex = ($this->currentAnnouncementIndex + 1) % max(count($this->announcements), 1);
    }

    public function render()
    {
        return view('livewire.display-board');
    }
}
