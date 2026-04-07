<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $contact_number = '';
    public string $address = '';
    public $avatar;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->contact_number = Auth::user()->contact_number ?? '';
        $this->address = Auth::user()->address ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact_number' => $validated['contact_number'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        if (array_key_exists('avatar', $validated) && $validated['avatar']) {
            $path = $this->avatar->store('avatars', 'public');
            $user->avatar = $path;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header>
        <p class="text-muted" style="margin-bottom: 20px; font-size: 13px;">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" enctype="multipart/form-data">
        
        <!-- Avatar Upload -->
        <div class="flex items-center gap-4 mb-4">
            @if (auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
            @elseif ($avatar)
                <img src="{{ $avatar->temporaryUrl() }}" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover;">
            @else
                <div style="width: 64px; height: 64px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #64748b; font-weight: bold; font-size: 20px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            @endif
            <div style="flex: 1;">
                <label for="avatar" class="form-label">{{ __('Profile Picture') }}</label>
                <input type="file" wire:model="avatar" id="avatar" class="form-control" style="padding: 6px;" accept="image/*">
                @error('avatar') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input wire:model="name" id="name" name="name" type="text" class="form-control" required autofocus autocomplete="name" />
            @error('name') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input wire:model="email" id="email" name="email" type="email" class="form-control" required autocomplete="username" />
            @error('email') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div style="margin-top: 8px;">
                    <p class="text-muted" style="font-size: 13px;">
                        {{ __('Your email address is unverified.') }}
                        <button wire:click.prevent="sendVerification" style="background: none; border: none; color: var(--primary); text-decoration: underline; cursor: pointer; padding: 0;">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success" style="font-size: 13px; margin-top: 4px; font-weight: 600;">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-group">
            <label for="contact_number" class="form-label">{{ __('Contact Number') }}</label>
            <input wire:model="contact_number" id="contact_number" type="text" class="form-control" autocomplete="tel" />
            @error('contact_number') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="address" class="form-label">{{ __('Address') }}</label>
            <textarea wire:model="address" id="address" class="form-control" rows="3"></textarea>
            @error('address') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center gap-4 mt-4">
            <button type="submit" class="btn-primary"><i class="bi bi-save2-fill"></i> {{ __('Save') }}</button>

            <span x-data="{ shown: false, timeout: null }" x-init="@this.on('profile-updated', () => { clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000); })" x-show.transition.out.opacity.duration.1500ms="shown" x-transition:leave.opacity.duration.1500ms style="display: none;" class="text-success fw-600">
                <i class="bi bi-check-circle-fill"></i> {{ __('Saved.') }}
            </span>
        </div>
    </form>
</section>
