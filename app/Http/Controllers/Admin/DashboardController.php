<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Wish;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'overview');

        // Statistics
        $totalInvited = Guest::count();
        $confirmedCount = Guest::where('rsvp_status', 'confirmed')->count();
        $pendingCount = Guest::where('rsvp_status', 'pending')->count();
        $declinedCount = Guest::where('rsvp_status', 'declined')->count();
        $totalAttendees = Guest::where('rsvp_status', 'confirmed')->sum('attendee_count');

        // Guests List for CRM
        $search = $request->query('search');
        $category = $request->query('category');
        $status = $request->query('status');

        $query = Guest::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }
        if ($status && $status !== 'all') {
            $query->where('rsvp_status', $status);
        }

        $guests = $query->latest()->paginate(15)->withQueryString();

        // Wishes for moderation
        $wishes = Wish::latest()->paginate(20);

        // Photo settings map (Primary Photos)
        $primaryPhotoKeys = [
            'cover_hero' => 'Foto Cover Utama (Opening Gate)',
            'nenden_profile' => 'Foto Profil Nenden (Mempelai Wanita)',
            'algyl_profile' => 'Foto Profil Algyl (Mempelai Pria)',
            'couple_illustration' => 'Foto Ilustrasi 2 Sejoli (Section Utama)',
        ];

        $photos = [];
        foreach ($primaryPhotoKeys as $key => $label) {
            $photos[$key] = [
                'label' => $label,
                'url' => Setting::get($key, $this->getDefaultPhotoUrl($key)),
            ];
        }

        // Dynamic Gallery Photos List
        $galleryJson = Setting::get('gallery_list');
        if ($galleryJson) {
            $galleryPhotos = json_decode($galleryJson, true);
        } else {
            $galleryPhotos = [];
            for ($i = 1; $i <= 13; $i++) {
                $galleryPhotos[] = "/images/gallery/gallery-{$i}.jpeg";
            }
        }

        return view('admin.dashboard', compact(
            'tab',
            'totalInvited',
            'confirmedCount',
            'pendingCount',
            'declinedCount',
            'totalAttendees',
            'guests',
            'wishes',
            'photos',
            'galleryPhotos',
            'search',
            'category',
            'status'
        ));
    }

    public function updatePhotos(Request $request)
    {
        $photoField = $request->input('photo_key');

        if (!$photoField || !$request->hasFile('photo_file')) {
            return back()->with('error', 'Mohon pilih file gambar yang ingin diunggah.');
        }

        $request->validate([
            'photo_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $file = $request->file('photo_file');
        $filename = $photoField . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $urlPath = '/uploads/' . $filename;

        Setting::set($photoField, $urlPath);

        return back()->with('success', "Foto untuk '{$photoField}' berhasil diperbarui!");
    }

    public function addGalleryPhoto(Request $request)
    {
        $request->validate([
            'photo_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $file = $request->file('photo_file');
        $filename = 'gallery_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $urlPath = '/uploads/' . $filename;

        $galleryJson = Setting::get('gallery_list');
        $galleryPhotos = $galleryJson ? json_decode($galleryJson, true) : [];
        if (empty($galleryPhotos)) {
            for ($i = 1; $i <= 13; $i++) {
                $galleryPhotos[] = "/images/gallery/gallery-{$i}.jpeg";
            }
        }

        $galleryPhotos[] = $urlPath;
        Setting::set('gallery_list', json_encode(array_values($galleryPhotos)));

        return back()->with('success', 'Foto galeri baru berhasil ditambahkan!');
    }

    public function deleteGalleryPhoto(Request $request)
    {
        $index = (int) $request->input('index');
        $galleryJson = Setting::get('gallery_list');

        $galleryPhotos = $galleryJson ? json_decode($galleryJson, true) : [];
        if (empty($galleryPhotos)) {
            for ($i = 1; $i <= 13; $i++) {
                $galleryPhotos[] = "/images/gallery/gallery-{$i}.jpeg";
            }
        }

        if (count($galleryPhotos) <= 2) {
            return back()->with('error', 'Foto galeri tidak boleh kurang dari 2 foto (minimal 2 foto).');
        }

        if (isset($galleryPhotos[$index])) {
            array_splice($galleryPhotos, $index, 1);
            Setting::set('gallery_list', json_encode(array_values($galleryPhotos)));
            return back()->with('success', 'Foto galeri berhasil dihapus!');
        }

        return back()->with('error', 'Foto galeri tidak ditemukan.');
    }

    private function getDefaultPhotoUrl($key)
    {
        switch ($key) {
            case 'cover_hero':
                return '/images/couple/cover-hero.jpeg';
            case 'nenden_profile':
                return '/images/couple/nenden-profile.jpeg';
            case 'algyl_profile':
                return '/images/couple/algyl-profile.jpeg';
            case 'couple_illustration':
                return '/images/couple/couple-illustration.png';
            default:
                return '/images/couple/cover-hero.jpeg';
        }
    }

    public function storeGuest(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'max_guests' => 'required|integer|min:1',
            'phone' => 'nullable|string',
        ]);

        $slug = Str::slug($validated['name']);
        
        $originalSlug = $slug;
        $count = 1;
        while (Guest::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        Guest::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'],
            'max_guests' => $validated['max_guests'],
            'phone' => $validated['phone'] ?? null,
            'rsvp_status' => 'pending',
        ]);

        return back()->with('success', "Tamu {$validated['name']} berhasil ditambahkan!");
    }

    public function updateGuest(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'max_guests' => 'required|integer|min:1',
            'rsvp_status' => 'required|in:pending,confirmed,declined',
            'attendee_count' => 'required|integer|min:0',
            'phone' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $guest->update($validated);

        return back()->with('success', "Data tamu {$guest->name} berhasil diperbarui!");
    }

    public function deleteGuest(Guest $guest)
    {
        $name = $guest->name;
        $guest->delete();
        return back()->with('success', "Tamu {$name} berhasil dihapus.");
    }

    public function importGuests(Request $request)
    {
        $request->validate([
            'csv_text' => 'required|string',
        ]);

        $lines = explode("\n", trim($request->csv_text));
        $importedCount = 0;

        foreach ($lines as $line) {
            $cols = str_getcsv(trim($line));
            if (empty($cols[0])) continue;

            $name = trim($cols[0]);
            if (strtolower($name) === 'nama' || strtolower($name) === 'name') continue;

            $category = !empty($cols[1]) ? trim($cols[1]) : 'umum';
            $maxGuests = !empty($cols[2]) ? (int) trim($cols[2]) : 2;
            $phone = !empty($cols[3]) ? trim($cols[3]) : null;

            $slug = Str::slug($name);
            $originalSlug = $slug;
            $count = 1;
            while (Guest::where('slug', $slug)->exists()) {
                $slug = "{$originalSlug}-{$count}";
                $count++;
            }

            Guest::create([
                'name' => $name,
                'slug' => $slug,
                'category' => $category,
                'max_guests' => $maxGuests,
                'phone' => $phone,
                'rsvp_status' => 'pending',
            ]);

            $importedCount++;
        }

        return back()->with('success', "Berhasil mengimpor {$importedCount} tamu!");
    }

    public function exportGuests()
    {
        $guests = Guest::all();
        $csvData = "Nama,Slug,Kategori,Max Tamu,Status RSVP,Jumlah Hadir,No HP,Link Undangan\n";

        foreach ($guests as $g) {
            $link = url('/?to=' . urlencode($g->name));
            $csvData .= "\"{$g->name}\",\"{$g->slug}\",\"{$g->category}\",{$g->max_guests},\"{$g->rsvp_status}\",{$g->attendee_count},\"{$g->phone}\",\"{$link}\"\n";
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="guest-list-algyl-nenden.csv"');
    }

    public function toggleWish(Wish $wish)
    {
        $wish->update(['is_approved' => !$wish->is_approved]);
        return back()->with('success', 'Status ucapan berhasil diubah.');
    }

    public function deleteWish(Wish $wish)
    {
        $wish->delete();
        return back()->with('success', 'Ucapan berhasil dihapus.');
    }
}
