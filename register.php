<?php include 'includes/header.php'; ?>

<main class="flex-1 flex flex-col md:flex-row min-h-screen bg-white">
    <!-- Left Section: Branding & Selling Points (Hidden on Mobile) -->
    <section class="hidden md:flex w-full md:w-5/12 lg:w-[45%] bg-primary p-10 lg:p-20 flex-col justify-between text-white relative overflow-hidden shrink-0">
        <!-- Abstract Background Shape -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-primary-light rounded-full blur-[120px] -mr-48 -mt-48 opacity-40"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent rounded-full blur-[140px] -ml-40 -mb-40 opacity-20"></div>

        <div class="relative z-10">
            <a href="index.php" class="flex flex-col mb-12 transition-transform hover:scale-105 origin-left">
                <span class="text-3xl font-display font-extrabold tracking-tight">MOKUBE</span>
                <span class="text-[10px] font-medium tracking-widest uppercase opacity-70">Cameroon's Job Portal</span>
            </a>

            <h1 class="text-4xl lg:text-5xl font-display font-extrabold leading-[1.1] mb-6 tracking-tighter">
                Curating the next generation of <span class="text-accent italic">architectural</span> excellence.
            </h1>
            <p class="text-base text-white/70 max-w-sm font-medium leading-relaxed">
                Join the elite network of career-driven creators and step into a workspace designed for your growth.
            </p>
        </div>

        <div class="relative z-10 space-y-6">
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 rounded-xl bg-accent flex items-center justify-center shadow-lg shadow-accent/20 shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold mb-1 hover:text-accent transition-colors cursor-pointer">Elite Curation</h3>
                    <p class="text-xs text-white/60 leading-relaxed max-w-[240px]">Every job and candidate is manually reviewed for structural integrity.</p>
                </div>
            </div>
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md border border-white/10 shrink-0">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold mb-1 hover:text-accent transition-colors cursor-pointer">Structural Design</h3>
                    <p class="text-xs text-white/60 leading-relaxed max-w-[240px]">Our platform is built to reflect the precision and artistry of your craft.</p>
                </div>
            </div>
        </div>
        
        <p class="relative z-10 text-[10px] text-white/40 font-bold tracking-widest uppercase">© 2024 MOKUBE ARCHITECTURAL CURATION</p>
    </section>

    <!-- Right Section: Registration Form -->
    <section class="flex-1 flex flex-col justify-center items-center py-12 px-8 md:px-12 lg:px-20 bg-surface min-h-screen">
        <div class="w-full max-w-[500px] space-y-8 animate-fade-in">
            <div class="text-center">
                <h2 class="text-4xl font-display font-extrabold text-primary mb-3 tracking-tight">Create Account</h2>
                <p class="text-on-surface-variant font-medium text-base italic opacity-80">Step into a workspace designed for architectural growth.</p>
            </div>

            <!-- Path Selection -->
            <div class="space-y-4">
                <p class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Select Your Protocol</p>
                <div class="grid grid-cols-2 gap-4">
                    <button class="flex flex-col items-center p-6 rounded-2xl bg-primary text-white shadow-xl shadow-primary/20 ring-4 ring-primary/5 transition-all text-center group">
                        <svg class="w-7 h-7 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6m0 0l9-5-9-5-9 5 9 5z"></path></svg>
                        <span class="font-bold text-base">Job Seeker</span>
                        <span class="text-[9px] font-bold uppercase tracking-widest opacity-60 mt-1">Student / Graduate</span>
                    </button>
                    <button class="flex flex-col items-center p-6 rounded-2xl bg-white border border-outline-variant/30 text-on-surface hover:bg-white hover:border-primary hover:shadow-lg transition-all text-center group">
                        <svg class="w-7 h-7 mb-3 text-on-surface-variant/20 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span class="font-bold text-base text-primary">Employer</span>
                        <span class="text-[9px] font-bold uppercase tracking-widest opacity-60 mt-1">Company / Studio</span>
                    </button>
                </div>
            </div>

            <form action="#" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Identity Location</label>
                        <input type="text" placeholder="e.g. A. Sterling" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20 placeholder-on-surface-variant/30">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Digital Identity</label>
                        <input type="email" placeholder="e.g. alex@studio.cm" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20 placeholder-on-surface-variant/30">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Security Matrix (Password)</label>
                    <div class="relative">
                        <input type="password" value="••••••••" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20">
                        <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant/40 hover:text-primary transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-3 ml-1 pb-2 pt-2">
                    <div class="relative flex items-center">
                        <input type="checkbox" id="terms" class="w-5 h-5 rounded border-outline-variant bg-white text-primary focus:ring-primary/20 cursor-pointer shadow-sm">
                    </div>
                    <label for="terms" class="text-[11px] font-bold text-on-surface-variant leading-relaxed cursor-pointer">
                        I confirm adherence to the <a href="#" class="text-primary hover:underline">Mandate</a> and <a href="#" class="text-primary hover:underline">Privacy Logic</a>.
                    </label>
                </div>

                <button type="submit" class="w-full btn-primary py-4 text-base font-bold tracking-tight flex items-center justify-center gap-3 shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all">
                    Construct Profile
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </form>

            <div class="flex items-center justify-between pt-8 border-t border-outline-variant/10">
                <p class="text-xs font-bold text-on-surface-variant/60 italic leading-none">Already part of the network?</p>
                <a href="login.php" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-[10px] uppercase tracking-widest hover:scale-105 transition-all shadow-md shadow-primary/20">Sign In</a>
            </div>
        </div>
    </section>
</main>

</body>
</html>
