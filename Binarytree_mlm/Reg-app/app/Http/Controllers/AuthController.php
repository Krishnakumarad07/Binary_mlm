<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Downline;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    public function showRegistrationForm()
    {

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'sponsor_ref_code' => 'nullable|string|exists:users,ref_code',
            'position' => 'nullable|in:left,right',
        ]);

        $sponsor = User::where('ref_code', $validated['sponsor_ref_code'] ?? 'ADMIN1')->first();

        $placement = $this->findAvailablePosition($sponsor->id, $validated['position']);

        $user = User::create([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'ref_code' => strtoupper(Str::random(6)),
            'ref_id' => $sponsor->id, 
        ]);

        Downline::create([
            'user_id' => $user->id,
            'ref_id' => $sponsor->id,
            'spillover_id' => $placement['spillover_id'], 
            'position' => $placement['position'],
        ]);

        return redirect()->route('register')->with('success', 'Registration successful!');
    }

    private function findAvailablePosition($sponsorId, $preferredPosition = null)
    {

        //  CASE 1: Preferred position (Left or Right) 
        if ($preferredPosition) {
            // Check if sponsor has a child in the preferred position
            $directChild = Downline::where('spillover_id', $sponsorId)
                ->where('position', $preferredPosition)
                ->first();

            // If no child exists in preferred position → place here
            if (!$directChild) {
                return [
                    'spillover_id' => $sponsorId,
                    'position' => $preferredPosition
                ];
            }

            //Otherwise, search within that leg (true spillover)
            $queue = [$directChild->user_id]; // Start BFS within that subtree

            while (!empty($queue)) {
                $currentId = array_shift($queue);

                $leftTaken = Downline::where('spillover_id', $currentId)
                    ->where('position', 'left')
                    ->exists();

                $rightTaken = Downline::where('spillover_id', $currentId)
                    ->where('position', 'right')
                    ->exists();

                // First open slot we find -> use it
                if (!$leftTaken) {
                    return [
                        'spillover_id' => $currentId,
                        'position' => 'left'
                    ];
                }

                if (!$rightTaken) {
                    return [
                        'spillover_id' => $currentId,
                        'position' => 'right'
                    ];
                }

                // Add children to the queue
                $children = Downline::where('spillover_id',$currentId )->pluck('user_id');
                foreach ($children as $childId) {
                    $queue[] = $childId;
                }
            }
        }

        // CASE 2: No preferred position (general spillover)
        $queue = [$sponsorId];

        while (!empty($queue)) {
            $currentId = array_shift($queue);

            $leftTaken = Downline::where('spillover_id', $currentId)
                ->where('position', 'left')
                ->exists();

            $rightTaken = Downline::where('spillover_id', $currentId)
                ->where('position', 'right')
                ->exists();

            if (!$leftTaken) {
                return [
                    'spillover_id' => $currentId,
                    'position' => 'left'
                ];
            }

            if (!$rightTaken) {
                return [
                    'spillover_id' => $currentId,
                    'position' => 'right'
                ];
            }

            $children = Downline::where('spillover_id', $currentId)->pluck('user_id');
            foreach ($children as $childId) {
                $queue[] = $childId;
            }
        }

        // Default fallback
        return [
            'spillover_id' => $sponsorId,
            'position' => 'left'
        ];
    }


    public function showLoginForm()
    {
        return view('auth.login');
    }
}

