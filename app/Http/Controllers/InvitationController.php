<?php

namespace App\Http\Controllers;

use App\Models\Guest;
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
            $guestName = $queryTo;
        }

        // Dynamic Photos Map
        $photos = [
            'cover_hero' => Setting::get('cover_hero', '/images/couple/cover-hero.jpeg'),
            'nenden_profile' => Setting::get('nenden_profile', '/images/couple/nenden-profile.jpeg'),
            'algyl_profile' => Setting::get('algyl_profile', '/images/couple/algyl-profile.jpeg'),
            'couple_illustration' => Setting::get('couple_illustration', '/images/couple/couple-illustration.png'),
        ];

        for ($i = 1; $i <= 13; $i++) {
            $photos["gallery_{$i}"] = Setting::get("gallery_{$i}", "/images/gallery/gallery-{$i}.jpeg");
        }

        return view('invitation.index', compact('guestName', 'guest', 'photos'));
    }
}
