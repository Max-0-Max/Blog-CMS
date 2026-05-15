<x-guest-layout>
<div class="auth-card">

    <a href="{{ route('blog.index') }}" class="auth-logo">
        {{ config('app.name') }}<span>.</span>
    </a>

    <h1 style="font-family:'Instrument Serif',serif;font-size:1.5rem;font-weight:400;color:#1a1a1a;margin:0 0 0.4rem;">
        Create account
    </h1>
    <p style="font-size:0.82rem;color:#a1a1aa;margin-bottom:1.75rem;">Join and start writing.</p>

    <form method="POST" action="{{ route('register') }}" style="display:flex;flex-direction:column;gap:1rem;">
        @csrf

        <div>
            <label class="form-label" for="name">Name</label>
            <input id="name" class="form-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="new-password">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-submit" style="margin-top:0.25rem;">Create Account</button>

        <p style="text-align:center;font-size:0.8rem;color:#a1a1aa;margin:0;">
            Already have an account?
            <a href="{{ route('login') }}" style="color:#1a1a1a;font-weight:500;text-decoration:none;transition:color 0.15s;"
               onmouseover="this.style.color='#c0392b'" onmouseout="this.style.color='#1a1a1a'">Sign in</a>
        </p>
    </form>
</div>
</x-guest-layout>
