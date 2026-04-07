<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section>
    <header>
        <p class="text-muted" style="margin-bottom: 20px; font-size: 13px;">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <form wire:submit="deleteUser" onsubmit="return confirm('{{ __('Are you absolutely sure you want to permanently delete your account?') }}');">
        <div class="form-group">
            <label for="delete_user_password" class="form-label">{{ __('Password to Confirm') }}</label>
            <input wire:model="password" id="delete_user_password" name="password" type="password" class="form-control" autocomplete="current-password" placeholder="{{ __('Enter your password') }}" />
            @error('password') <span class="text-danger" style="font-size: 13px;">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <button type="submit" class="btn-danger"><i class="bi bi-trash-fill"></i> {{ __('Delete Account') }}</button>
        </div>
    </form>
</section>
