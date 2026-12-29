<footer class="footer-custom">
    <div class="footer-left">
        <span class="footer-logo">
            <i class="bi bi-asterisk"></i> Binder
        </span>
        <span class="footer-separator">|</span>
        <span class="footer-copy">&copy; {{ date('Y') }} Binder &mdash; Tindernya UMKM</span>
    </div>
    <div class="footer-right">
        <ul class="footer-links">
            <li><a href="{{ route('landing') }}" class="footer-link">Beranda</a></li>
            @auth
                @if ((auth()->user()->role ?? null) === 'admin')
                    <li><a href="{{ route('admin.dasbor') }}" class="footer-link">Dashboard Admin</a></li>
                @endif
                <li><a href="{{ route('billboard.index') }}" class="footer-link">Billboard</a></li>
            @else
                <li><a href="{{ route('login') }}" class="footer-link">Login</a></li>
                <li><a href="{{ route('register') }}" class="footer-link">Register</a></li>
            @endauth
        </ul>
    </div>
</footer>
