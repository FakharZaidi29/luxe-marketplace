@extends('layouts.shop')
@section('title', 'Profile')
@section('breadcrumbs')
    <a href="{{ route('home') }}" class="hover:text-gold-600 dark:hover:text-gold-400">Home</a> / Profile
@endsection

@section('content')
    <h1 class="font-serif text-3xl font-semibold text-neutral-900 dark:text-white mb-10">Profile</h1>

    <div class="max-w-xl space-y-10">
        <div class="border border-neutral-200 dark:border-neutral-800 p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="border border-neutral-200 dark:border-neutral-800 p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="border border-neutral-200 dark:border-neutral-800 p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
@endsection
