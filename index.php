<?php include 'includes/header.php'; ?>
<?php include 'includes/public-nav.php'; ?>

<?php
// Fetch Dynamic Locations for the hero search
$locRes = $conn->query("SELECT DISTINCT location FROM jobs WHERE status = 'Active' ORDER BY location ASC");
?>

<main class="flex-1 pt-24">
    <!-- Hero Section -->
    <section
        class="relative bg-primary pt-32 pb-32 lg:pt-48 lg:pb-48 overflow-hidden flex flex-col justify-center min-h-[90vh]">
        <!-- Background Image -->
        <div
            class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=2800')] bg-cover bg-center">
        </div>

        <!-- Premium Midnight Blue Overlays -->
        <div class="absolute inset-0 bg-primary/80 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/60 via-primary/80 to-primary"></div>

        <div class="w-full max-w-[1400px] mx-auto px-6 lg:px-16 text-center relative z-10 mt-8">
            <!-- Overlapping Avatars Component -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-5 mb-10 animate-fade-in">
                <div class="flex -space-x-4">
                    <img class="w-12 h-12 rounded-full border-[3px] border-primary shadow-sm object-cover"
                        src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80"
                        alt="Professional">
                    <img class="w-12 h-12 rounded-full border-[3px] border-primary shadow-sm object-cover"
                        src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=150&q=80"
                        alt="Professional">
                    <img class="w-12 h-12 rounded-full border-[3px] border-primary shadow-sm object-cover"
                        src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=150&q=80"
                        alt="Professional">
                    <img class="w-12 h-12 rounded-full border-[3px] border-primary shadow-sm object-cover"
                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80"
                        alt="Professional">
                    <div
                        class="w-12 h-12 rounded-full border-[3px] border-primary bg-white flex items-center justify-center text-xs font-extrabold text-primary shadow-sm">
                        +10k</div>
                </div>
                <div class="text-center sm:text-left">
                    <div class="flex items-center justify-center sm:justify-start gap-1 mb-0.5">
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-[13px] font-bold text-white/90">Trusted by modern professionals</p>
                </div>
            </div>

            <h1
                class="text-5xl md:text-7xl lg:text-[6.5rem] font-display font-extrabold text-white leading-[1.05] mb-8 tracking-tight drop-shadow-md">
                Land your <span class="text-accent underline decoration-4 underline-offset-8">dream job</span><br>
                in Cameroon.
            </h1>

            <p
                class="text-lg lg:text-2xl text-white/80 max-w-3xl mx-auto mb-14 font-medium leading-relaxed drop-shadow-sm">
                Skip the endless searching. Connect directly with over 2,500 verified local companies and step into a
                workspace designed for your growth.
            </p>

            <!-- Search Bar Component -->
            <form action="job-listing.php" method="GET"
                class="max-w-4xl mx-auto p-2 rounded-2xl bg-white shadow-[0_20px_50px_-12px_rgba(0,51,102,0.15)] border border-outline-variant/30 flex flex-col md:flex-row gap-2">
                <div
                    class="flex-1 flex items-center px-6 gap-3 bg-white focus-within:bg-surface-low rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-primary/40 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="q" placeholder="Job Title, Skills, or Keywords"
                        class="w-full py-4 bg-transparent outline-none text-[15px] font-bold text-primary placeholder:text-primary/30 placeholder:font-medium">
                </div>
                <div class="w-px h-10 bg-outline-variant/20 self-center hidden md:block"></div>
                <div
                    class="flex-1 flex items-center px-6 gap-3 bg-white focus-within:bg-surface-low rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-primary/40 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <select name="location"
                        class="w-full py-4 bg-transparent outline-none text-[15px] font-bold text-primary appearance-none cursor-pointer">
                        <option value="all">All Regions</option>
                        <?php while ($loc = $locRes->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($loc['location']) ?>"><?= htmlspecialchars($loc['location']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit"
                    class="bg-primary text-white hover:bg-primary-dark font-extrabold text-[15px] px-10 py-4 rounded-xl flex items-center justify-center gap-2 transition-all shadow-md shadow-primary/20 hover:scale-[1.02]">
                    Search Hub
                </button>
            </form>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-24 bg-surface">
        <div class="w-full px-6 lg:px-16">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-4xl font-display font-extrabold text-primary mb-2">Explore Hubs</h2>
                    <p class="text-on-surface-variant font-medium">Browse opportunities by specialized industry sectors.
                    </p>
                </div>
                <a href="#"
                    class="text-sm font-bold text-primary hover:text-accent flex items-center gap-2 group underline-offset-4 hover:underline transition-all">
                    View All Categories
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-all" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 2xl:grid-cols-6 gap-6">
                <?php
                $hubs = [
                    ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Software & Engineering', 'count' => '412 Positions'],
                    ['icon' => 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'title' => 'Administration & HR', 'count' => '185 Positions'],
                    ['icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Banking & Finance', 'count' => '94 Positions'],
                    ['icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'title' => 'Marketing & creative', 'count' => '128 Positions']
                ];

                foreach ($hubs as $hub): ?>
                    <div class="card p-8 group cursor-pointer border border-transparent hover:border-accent/10">
                        <div
                            class="w-14 h-14 rounded-2xl bg-surface-low flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all mb-6">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="<?= $hub['icon'] ?>"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-primary mb-1"><?= $hub['title'] ?></h3>
                        <p class="text-xs text-on-surface-variant font-bold uppercase tracking-widest opacity-60">
                            <?= $hub['count'] ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Content Split Section (Editorial look) -->
    <section class="py-32 bg-white relative overflow-hidden">
        <!-- Background Graphic overlay -->
        <div
            class="absolute right-0 top-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-[radial-gradient(circle_at_center,var(--color-primary)_0,transparent_50%)] opacity-[0.03] pointer-events-none">
        </div>

        <div class="w-full px-6 lg:px-16 grid lg:grid-cols-2 gap-24 items-center relative z-10">
            <div class="relative">
                <div class="absolute -top-12 -left-12 w-64 h-64 bg-accent/20 rounded-full blur-3xl"></div>
                <!-- Premium Glassmorphism Card Wrapper -->
                <div
                    class="relative p-2 rounded-[2rem] bg-gradient-to-br from-outline-variant/40 to-transparent shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-700">
                    <div class="rounded-[1.75rem] overflow-hidden relative group bg-white">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=800"
                            alt="Professional Workspace in Cameroon"
                            class="w-full aspect-[4/5] object-cover scale-105 group-hover:scale-100 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/20 to-transparent">
                        </div>
                        <div class="absolute bottom-10 left-10 right-10">
                            <p class="text-3xl font-display font-medium text-white leading-tight tracking-tight">Finding
                                the right fit
                                shouldn't be a search. It should be a <span
                                    class="italic text-accent font-bold">selection.</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div
                    class="inline-block px-4 py-2 rounded-lg bg-primary/5 text-primary text-xs font-bold uppercase tracking-widest">
                    The MOKUBE Mandate</div>
                <h2 class="text-5xl font-display font-extrabold text-primary leading-tight">We prioritize high-end
                    quality over high-volume noise.</h2>
                <p class="text-lg text-on-surface-variant font-medium leading-relaxed">
                    Our platform is built for the "Architectural Curator"—those who value structural sophistication in
                    their careers and teams. We move away from generic templates to provide an editorial experience for
                    Cameroon's business elite.
                </p>
                <div class="flex flex-col gap-4">
                    <div class="flex items-start gap-4">
                        <div class="mt-1 w-5 h-5 rounded-full bg-accent flex items-center justify-center text-white">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-primary">Pre-vetted premium candidate pool</p>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="mt-1 w-5 h-5 rounded-full bg-accent flex items-center justify-center text-white">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-primary">Strategic recruitment intelligence reports</p>
                    </div>
                </div>
                <div class="pt-6">
                    <a href="login.php" class="btn-primary">Initialize Protocol</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>