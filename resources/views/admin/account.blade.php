@extends('layouts.admin')

@php $input = 'w-full rounded-lg border border-stone-300 bg-white px-4 py-3 text-base focus:border-[#8c7b6d] focus:outline-none focus:ring-2 focus:ring-[#8c7b6d]/30 sm:text-sm'; @endphp

@section('title', 'Account')
@section('heading', 'Account')
@section('subheading', 'Signed in as ' . auth()->user()->email)

@section('content')
    <form method="POST" action="{{ route('admin.account.update') }}" class="max-w-md space-y-5 rounded-2xl border border-stone-200 bg-white p-5 sm:p-6">
        @csrf @method('PUT')
        <h2 class="font-bold">Change password</h2>
        <div>
            <label for="current_password" class="mb-1 block text-sm font-semibold">Current password</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="{{ $input }}">
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-semibold">New password</label>
            <input id="password" name="password" type="password" required minlength="10" autocomplete="new-password" class="{{ $input }}">
            <p class="mt-1 text-xs text-stone-500">At least 10 characters, with letters and numbers.</p>
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="{{ $input }}">
        </div>
        <button class="w-full rounded-lg bg-stone-900 py-3 text-sm font-semibold text-white hover:bg-[#8c7b6d]">Update password</button>
    </form>
@endsection
