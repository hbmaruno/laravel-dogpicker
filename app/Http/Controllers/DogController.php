<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\LikedDog;
use App\Models\User;

class DogController extends Controller
{
    // Dev-safe HTTP request helper
    private function safeHttpGet($url)
    {
        if (app()->environment('local')) {
            return Http::withoutVerifying()->get($url);
        }
        return Http::get($url);
    }

    public function dashboard(Request $r)
    {
        $breedsRes = $this->safeHttpGet('https://dog.ceo/api/breeds/list/all');
        $breedsData = $breedsRes->json();

        $breeds = [];
        if (isset($breedsData['message'])) {
            foreach ($breedsData['message'] as $breed => $sub) {
                $breeds[] = $breed;
            }
        }

        $liked = $r->user()->likedDogs()->pluck('breed')->toArray();

        return view('dashboard', compact('breeds', 'liked'));
    }

    public function breeds()
    {
        return $this->safeHttpGet('https://dog.ceo/api/breeds/list/all')->json();
    }

    public function randomImage($breed)
    {
        return $this->safeHttpGet("https://dog.ceo/api/breed/{$breed}/images/random")->json();
    }

    public function like(Request $r)
    {
        $r->validate(['breed' => 'required', 'image_url' => 'required']);
        $user = $r->user();

        $count = $user->likedDogs()->count();
        if ($count >= 3) {
            return response()->json(['error' => 'You can only like up to 3 dogs'], 422);
        }

        $exists = $user->likedDogs()->where('breed', $r->breed)->exists();
        if ($exists) return response()->json(['error' => 'Already liked'], 422);

        $dog = $user->likedDogs()->create(['breed' => $r->breed, 'image_url' => $r->image_url]);
        return response()->json($dog);
    }

    public function unlike(Request $r)
    {
        $r->validate(['id' => 'required|integer']);
        $user = $r->user();
        $dog = $user->likedDogs()->where('id', $r->id)->firstOrFail();
        $dog->delete();
        return response()->json(['ok' => true]);
    }

    public function usersIndex()
    {
        $users = User::with('likedDogs')->get();
        return view('users.index', compact('users'));
    }
}
