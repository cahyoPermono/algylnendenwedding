<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Wish;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function show(Request $request, $slug = null)
    {
        $guestName = 'Tamu Undangan';
        $guest = null;

        $queryTo = $request->query('to');

        if ($slug) {
            $guest = Guest::where('slug', $slug)->first();
            if ($guest) {
                $guestName = $guest->name;
            } else {
                $guestName = Str::headline($slug);
            }
        } elseif ($queryTo) {
            $slugFromQuery = Str::slug($queryTo);
            $guest = Guest::where('slug', $slugFromQuery)->orWhere('name', 'LIKE', '%' . $queryTo . '%')->first();
            if (!$guest) {
                $guest = Guest::where('name', $queryTo)->first();
            }
            $guestName = $queryTo;
        }

        // Dynamic Photos Map
        $photos = [
            'cover_hero' => Setting::get('cover_hero', '/images/couple/cover-hero.jpeg'),
            'nenden_profile' => Setting::get('nenden_profile', '/images/couple/nenden-profile.jpeg'),
            'algyl_profile' => Setting::get('algyl_profile', '/images/couple/algyl-profile.jpeg'),
            'couple_illustration' => Setting::get('couple_illustration', '/images/couple/couple-illustration.png'),
        ];

        // Dynamic Gallery Photos List
        $galleryJson = Setting::get('gallery_list');
        if ($galleryJson) {
            $galleryPhotos = json_decode($galleryJson, true);
        } else {
            // Default 13 photos
            $galleryPhotos = [];
            for ($i = 1; $i <= 13; $i++) {
                $galleryPhotos[] = "/images/gallery/gallery-{$i}.jpeg";
            }
        }
        $photos['gallery_list'] = $galleryPhotos;

        // Wishes list
        $wishes = Wish::where('is_approved', true)->latest()->take(30)->get();

        return view('invitation.index', compact('guestName', 'guest', 'photos', 'wishes'));
    }

    public function submitRsvp(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'attendance' => 'required|in:hadir,tidak_hadir',
            'attendee_count' => 'required|integer|min:1|max:10',
            'message' => 'nullable|string|max:1000',
        ]);

        $status = $validated['attendance'] === 'hadir' ? 'confirmed' : 'declined';
        $count = $validated['attendance'] === 'hadir' ? (int) $validated['attendee_count'] : 0;
        $guestName = trim($validated['guest_name']);

        // Find or Create Guest
        $guest = Guest::where('name', $guestName)->first();

        if (!$guest) {
            $slug = Str::slug($guestName);
            $originalSlug = $slug;
            $c = 1;
            while (Guest::where('slug', $slug)->exists()) {
                $slug = "{$originalSlug}-{$c}";
                $c++;
            }

            $guest = Guest::create([
                'name' => $guestName,
                'slug' => $slug,
                'category' => 'umum',
                'max_guests' => 2,
                'rsvp_status' => $status,
                'attendee_count' => $count,
                'rsvp_at' => now(),
            ]);
        } else {
            $guest->update([
                'rsvp_status' => $status,
                'attendee_count' => $count,
                'rsvp_at' => now(),
            ]);
        }

        // Add Wish if message provided
        $wishObj = null;
        if (!empty(trim($validated['message'] ?? ''))) {
            $wishObj = Wish::create([
                'guest_name' => $guestName,
                'guest_id' => $guest->id,
                'message' => trim($validated['message']),
                'is_approved' => true,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Konfirmasi RSVP berhasil disimpan!',
            'guest' => $guest,
            'wish' => $wishObj,
        ]);
    }
}
