@extends('admin.layouts.app')

@section('title', 'Account & Security')
@section('breadcrumb', 'Account & Security')

@section('content')
  <div class="border-b border-slate-200 dark:border-charcoal-700 pb-4">
    <h1 class="text-2xl font-bold tracking-tight">Account &amp; Security</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
      Manage administrator credentials, password hashing, and inspect recent login security events.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-6 space-y-6">
      <form method="POST" action="{{ route('admin.account.profile') }}" class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
          Administrator Identity
        </h2>
        <div>
          <label for="acc_name" class="block text-xs font-semibold mb-1">Full Name</label>
          <input id="acc_name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="acc_email" class="block text-xs font-semibold mb-1">Login Email</label>
          <input id="acc_email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm font-mono" />
        </div>
        <button type="submit" class="min-h-[44px] px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded">
          Update Admin Profile
        </button>
      </form>

      <form method="POST" action="{{ route('admin.account.password') }}" class="border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900 p-6 space-y-4">
        @csrf
        @method('PUT')
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider border-b border-slate-200 dark:border-charcoal-700 pb-2">
          Change Password (Bcrypt)
        </h2>
        <div>
          <label for="current_password" class="block text-xs font-semibold mb-1">Current Password</label>
          <input id="current_password" name="current_password" type="password" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="new_password" class="block text-xs font-semibold mb-1">New Password (Min 8 characters)</label>
          <input id="new_password" name="password" type="password" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <div>
          <label for="password_confirmation" class="block text-xs font-semibold mb-1">Confirm New Password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full min-h-[44px] px-3 border border-slate-300 dark:border-charcoal-700 bg-transparent rounded text-sm" />
        </div>
        <button type="submit" class="min-h-[44px] px-5 py-2 border border-slate-300 dark:border-charcoal-700 text-sm font-semibold rounded hover:bg-slate-100 dark:hover:bg-charcoal-800">
          Update Password
        </button>
      </form>
    </div>

    <section class="lg:col-span-6 border border-slate-200 dark:border-charcoal-700 bg-white dark:bg-charcoal-900">
      <div class="px-5 py-4 border-b border-slate-200 dark:border-charcoal-700">
        <h2 class="text-sm font-bold uppercase font-mono tracking-wider">Recent Authentication &amp; Security Log</h2>
      </div>
      <ul class="divide-y divide-slate-200 dark:divide-charcoal-700 text-sm">
        @forelse($securityLogs as $log)
          <li class="px-5 py-3.5">
            <div class="flex justify-between font-mono text-xs text-slate-500">
              <span>{{ $log->action }} ({{ $log->ip_address ?: 'local' }})</span>
              <span>{{ $log->created_at->format('Y-m-d H:i:s') }}</span>
            </div>
            <div class="mt-1">{{ $log->description }}</div>
          </li>
        @empty
          <li class="px-5 py-6 text-center text-slate-500">No security logs recorded yet.</li>
        @endforelse
      </ul>
    </section>
  </div>
@endsection
