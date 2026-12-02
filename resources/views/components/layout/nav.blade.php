<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/">
                <img src="/images/LogoC3.png" alt="Logo C3" width="100">
            </a>
        </div>

        <div class="flex gap-x-5">
            @auth

                <a href="{{ route('profile.edit') }}">Edit Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    @method('DELETE')

                    <button>Log Out</button>
                </form>
            @endauth

            @guest
                <a href="/login" class="text-foreground hover:text-primary">Log In</a>
                <a href="/register" class="btn">Register</a>
            @endguest
        </div>
    </div>
</nav>
