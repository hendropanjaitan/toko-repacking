@extends('layouts.app')
@section('title', 'Profil')
@section('subtitle', 'Kelola informasi akun dan keamanan')

@section('content')
<div class="max-w-3xl space-y-4">

    <div class="card p-6 sm:p-8">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="card p-6 sm:p-8">
        @include('profile.partials.update-password-form')
    </div>

    <div class="card p-6 ring-rose-200 sm:p-8">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection
