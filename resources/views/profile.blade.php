@extends('layouts.app')
@section('title', __('Profile'))

@section('content')
<div class="grid grid-2 gap-4">
    <!-- Profile Information -->
    <div class="card" style="grid-column: 1/-1;">
        <div class="card-header"><span class="card-title"><i class="bi bi-person-fill text-primary-c"></i> {{ __('Profile Information') }}</span></div>
        <div class="card-body">
            <livewire:profile.update-profile-information-form />
        </div>
    </div>

    <!-- Update Password -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="bi bi-shield-lock-fill text-warning"></i> {{ __('Update Password') }}</span></div>
        <div class="card-body">
            <livewire:profile.update-password-form />
        </div>
    </div>

    <!-- Delete Account -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ __('Danger Zone') }}</span></div>
        <div class="card-body">
            <livewire:profile.delete-user-form />
        </div>
    </div>
</div>
@endsection
