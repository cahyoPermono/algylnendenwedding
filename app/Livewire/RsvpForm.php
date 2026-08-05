<?php

namespace App\Livewire;

use App\Models\Guest;
use App\Models\Wish;
use Livewire\Component;
use Illuminate\Support\Str;

class RsvpForm extends Component
{
    public $guestName = '';
    public $guestId = null;
    public $attendance = ''; // 'hadir' | 'tidak_hadir'
    public $attendeeCount = 1;
    public $maxGuests = 2;
    public $message = '';
    public $submitted = false;

    public function mount($guestName = 'Tamu Undangan', $guest = null)
    {
        $this->guestName = $guestName;
        if ($guest) {
            $this->guestId = $guest->id;
            $this->maxGuests = $guest->max_guests ?? 2;
            if ($guest->rsvp_status !== 'pending') {
                $this->attendance = $guest->rsvp_status == 'confirmed' ? 'hadir' : 'tidak_hadir';
                $this->attendeeCount = $guest->attendee_count ?? 1;
            }
        }
    }

    public function submit()
    {
        $this->validate([
            'guestName' => 'required|string|max:255',
            'attendance' => 'required|in:hadir,tidak_hadir',
            'attendeeCount' => 'required|integer|min:1|max:' . ($this->maxGuests ?? 5),
            'message' => 'nullable|string|max:1000',
        ], [
            'attendance.required' => 'Mohon pilih konfirmasi kehadiran Anda.',
            'guestName.required' => 'Mohon isi nama Anda.',
        ]);

        $status = $this->attendance === 'hadir' ? 'confirmed' : 'declined';
        $count = $this->attendance === 'hadir' ? (int) $this->attendeeCount : 0;

        // Update or Create Guest
        if ($this->guestId) {
            $guest = Guest::find($this->guestId);
            if ($guest) {
                $guest->update([
                    'rsvp_status' => $status,
                    'attendee_count' => $count,
                    'rsvp_at' => now(),
                ]);
            }
        } else {
            $slug = Str::slug($this->guestName);
            $guest = Guest::create([
                'name' => $this->guestName,
                'slug' => $slug . '-' . rand(100, 999),
                'rsvp_status' => $status,
                'attendee_count' => $count,
                'rsvp_at' => now(),
            ]);
            $this->guestId = $guest->id;
        }

        // Add Wish if message provided
        if (!empty(trim($this->message))) {
            Wish::create([
                'guest_name' => $this->guestName,
                'guest_id' => $this->guestId,
                'message' => trim($this->message),
                'is_approved' => true,
            ]);
            
            // Dispatch event to refresh wishes wall
            $this->dispatch('wishAdded');
        }

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.rsvp-form');
    }
}
