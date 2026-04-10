<?php
/**
 * PUBLIC NAVIGATION COMPONENT
 *
 * Role-aware nav notes:
 * - Public / unauthenticated visitors: Browse Jobs + "For Employers" CTA → login.php
 * - In a dynamic auth stage, the nav items will change per role:
 *   - Seeker  → "My Applications", "My Profile", etc.  (inside seeker.php)
 *   - Employer → "My Jobs", "Post a Job", etc.          (inside employer.php)
 *   - Admin   → "Manage Users", "Reports", etc.         (inside admin.php)
 * For now, this nav is the public-facing nav only.
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Hidden Mobile Menu Toggle -->
<input type="checkbox" id="mobile-nav-toggle" class="hidden">

<!-- ===== PUBLIC NAVIGATION ===== -->
<header class="fixed top-0 left-0 right-0 z-50 glass border-b border-white/10">
    <div class="w-full px-6 lg:px-20 py-4 flex justify-between items-center gap-6">

        <!-- Logo -->
        <a href="index.php" class="flex flex-col shrink-0 transition-opacity hover:opacity-80">
            <span class="text-2xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
            <span class="text-[9px] text-on-surface-variant font-bold tracking-[0.25em] uppercase opacity-60 mt-0.5">Cameroon's Job Portal</span>
        </a>

        <!-- Desktop Nav Links (public-facing only) -->
        <nav class="hidden md:flex items-center gap-8 text-sm font-bold text-primary uppercase tracking-widest">
            <a href="job-listing.php" class="hover:text-accent transition-colors pb-0.5 <?= $current_page === 'job-listing.php' ? 'text-accent border-b-2 border-accent' : '' ?>">Browse Jobs</a>
            <!-- "For Employers" routes to login where employer selects their role.
                 In auth stage: this link becomes "Post a Job" only for employer session. -->
            <a href="login.php" class="hover:text-accent transition-colors pb-0.5 <?= $current_page === 'login.php' ? 'text-accent border-b-2 border-accent' : '' ?>">For Employers</a>
        </nav>

        <!-- Desktop CTA Buttons -->
        <div class="hidden md:flex items-center gap-3 shrink-0">
            <a href="login.php" class="text-sm font-bold text-primary px-5 py-2.5 rounded-xl hover:bg-surface-low transition-colors">Login</a>
            <a href="register.php" class="btn-primary text-sm px-6">Get Started</a>
        </div>

        <!-- Mobile Hamburger -->
        <label for="mobile-nav-toggle" id="mobile-hamburger-label" class="md:hidden p-2 -mr-2 cursor-pointer text-primary hover:text-accent transition-colors">
            <svg id="hamburger-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg id="close-icon" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </label>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-nav-menu" class="hidden md:hidden border-t border-outline-variant/10 bg-surface/95 backdrop-blur-xl">
        <nav class="px-6 py-6 flex flex-col gap-2">
            <a href="job-listing.php" class="nav-link text-base font-bold <?= $current_page === 'job-listing.php' ? 'active' : '' ?>">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Browse Jobs
            </a>
            <a href="login.php" class="nav-link text-base font-bold">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                For Employers
            </a>
            <div class="mt-4 pt-4 border-t border-outline-variant/10 grid grid-cols-2 gap-3">
                <a href="login.php" class="btn-secondary text-center text-sm py-3">Login</a>
                <a href="register.php" class="btn-primary text-center text-sm py-3">Get Started</a>
            </div>
        </nav>
    </div>
</header>

<script>
(function () {
    var toggle = document.getElementById('mobile-nav-toggle');
    var menu   = document.getElementById('mobile-nav-menu');
    var ham    = document.getElementById('hamburger-icon');
    var close  = document.getElementById('close-icon');

    if (!toggle) return;

    toggle.addEventListener('change', function () {
        if (this.checked) {
            menu.classList.remove('hidden');
            ham.classList.add('hidden');
            close.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
            ham.classList.remove('hidden');
            close.classList.add('hidden');
        }
    });
})();
</script>
