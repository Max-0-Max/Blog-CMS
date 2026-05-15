<x-guest-layout>
<div class="auth-card">

    <a href="{{ route('blog.index') }}" class="auth-logo">
        {{ config('app.name') }}<span>.</span>
    </a>

    <h1 style="font-family:'Instrument Serif',serif;font-size:1.5rem;font-weight:400;color:#1a1a1a;margin:0 0 0.4rem;">
        Welcome back
    </h1>
    <p style="font-size:0.82rem;color:#a1a1aa;margin-bottom:1.75rem;">Sign in to manage your blog.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:1rem;">
        @csrf

        <div>
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.4rem;">
                <label class="form-label" for="password" style="margin:0;">Password</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:0.75rem;color:#a1a1aa;text-decoration:none;transition:color 0.15s;"
                       onmouseover="this.style.color='#1a1a1a'" onmouseout="this.style.color='#a1a1aa'">Forgot?</a>
                @endif
            </div>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.82rem;color:#71717a;cursor:pointer;">
            <input type="checkbox" name="remember" style="border-radius:4px;"> Remember me
        </label>

        <button type="submit" class="btn-submit" style="margin-top:0.25rem;">Sign In</button>

        @if(Route::has('register'))
            <p style="text-align:center;font-size:0.8rem;color:#a1a1aa;margin:0;">
                Don't have an account?
                <a href="{{ route('register') }}" style="color:#1a1a1a;font-weight:500;text-decoration:none;transition:color 0.15s;"
                   onmouseover="this.style.color='#c0392b'" onmouseout="this.style.color='#1a1a1a'">Register</a>
            </p>
        @endif
    </form>
</div>
</x-guest-layout>
