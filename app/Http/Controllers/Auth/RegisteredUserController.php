<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeUserMail;
use App\Models\NotificationCustom;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     *
     * Steps:
     *  1. Validate input
     *  2. Create the user in the database
     *  3. Send in-app notification (welcome bell)
     *  4. Send welcome email via Gmail SMTP
     *  5. Fire Laravel's Registered event
     *  6. Log the user in automatically
     *  7. Redirect to dashboard
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // ── Step 1: Validate ──────────────────────────────────────────────
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // ── Step 2: Create user ───────────────────────────────────────────
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // bcrypt — never plain text
        ]);

        // ── Steps 3 & 4: Notification + Welcome email ─────────────────────
        // Wrapped in try/catch: if email fails, registration still succeeds.
        try {
            // In-app notification (bell icon in navbar)
            NotificationCustom::envoyerA(
                $user->id,
                'Bienvenue sur Safari, ' . $user->name . ' ! Commençons à planifier votre premier voyage ✈️'
            );

            // Welcome email via Gmail SMTP (configured in .env)
            Mail::to($user->email)->send(new WelcomeUserMail($user));

        } catch (\Exception $e) {
            // Log the error but do NOT block registration
            Log::error('Welcome email/notification failed for user ' . $user->id . ': ' . $e->getMessage());
        }

        // ── Step 5: Fire Registered event ────────────────────────────────
        // Required for email verification flow (if enabled)
        event(new Registered($user));

        // ── Step 6: Auto-login ────────────────────────────────────────────
        Auth::login($user);

        // ── Step 7: Redirect ──────────────────────────────────────────────
        // /dashboard checks role: admins → admin.dashboard, users → user.dashboard
        return redirect(route('dashboard', absolute: false));
    }
}