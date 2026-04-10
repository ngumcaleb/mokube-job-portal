<?php include 'includes/header.php'; ?>
<?php include 'includes/public-nav.php'; ?>

<main class="pt-20 pb-20 bg-surface min-h-screen">

    <!-- Page Hero -->
    <section class="bg-white border-b border-outline-variant/10 py-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-[100px] -mr-48 -mt-24 pointer-events-none"></div>
        <div class="w-full px-6 lg:px-20 relative z-10">
            <p class="text-[10px] font-bold text-accent uppercase tracking-[0.3em] mb-4">ALL OPPORTUNITIES</p>
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-display font-extrabold text-primary mb-8 tracking-tighter">Browse Hub Opportunities</h1>

            <!-- Search -->
            <div class="max-w-5xl p-2.5 rounded-2xl bg-white shadow-xl border border-outline-variant/10 flex flex-col sm:flex-row gap-2">
                <div class="flex-1 flex items-center px-4 gap-3 bg-surface-low rounded-xl border border-outline-variant/20 focus-within:border-primary transition-all">
                    <svg class="w-5 h-5 text-on-surface-variant/40 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Job title, skills or keywords" class="w-full py-4 bg-transparent outline-none font-medium text-primary text-sm placeholder:text-on-surface-variant/40">
                </div>
                <div class="flex-1 flex items-center px-4 gap-3 bg-surface-low rounded-xl border border-outline-variant/20 focus-within:border-primary transition-all">
                    <svg class="w-5 h-5 text-on-surface-variant/40 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    <select class="w-full py-4 bg-transparent outline-none font-medium text-primary text-sm appearance-none cursor-pointer">
                        <option>All Locations in CM</option>
                        <option>Douala, Littoral</option>
                        <option>Yaoundé, Center</option>
                        <option>Buea, South West</option>
                        <option>Limbe, South West</option>
                    </select>
                </div>
                <button class="btn-primary sm:px-12 py-4">Filter Hub</button>
            </div>
        </div>
    </section>

    <!-- Listing Layout -->
    <div class="w-full px-6 lg:px-20 py-12">
        <div class="flex flex-col lg:flex-row gap-10">

            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-72 space-y-8 shrink-0">
                <div class="card p-6">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.25em] mb-5 opacity-60">Job Categories</h3>
                    <div class="space-y-4">
                        <?php
                        $cats = ['Technology' => 124, 'Marketing' => 56, 'Finance' => 42, 'Engineering' => 89, 'Administration' => 37, 'Healthcare' => 21];
                        foreach($cats as $cat => $num): ?>
                        <label class="flex justify-between items-center group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <input type="checkbox" class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20">
                                <span class="text-sm font-semibold text-on-surface-variant group-hover:text-primary transition-colors"><?= $cat ?></span>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant/40 bg-surface-low px-2 py-0.5 rounded-full"><?= $num ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.25em] mb-5 opacity-60">Employment Type</h3>
                    <div class="space-y-4">
                        <?php foreach(['Full-Time', 'Part-Time', 'Contract', 'Internship', 'Remote'] as $type): ?>
                        <label class="flex items-center gap-3 group cursor-pointer">
                            <input type="checkbox" class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20">
                            <span class="text-sm font-semibold text-on-surface-variant group-hover:text-primary transition-colors"><?= $type ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="bg-primary rounded-3xl p-6 text-white relative overflow-hidden">
                    <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
                    <div class="relative z-10">
                        <h3 class="text-lg font-display font-bold mb-2">Stay Curated</h3>
                        <p class="text-[10px] text-white/60 font-bold mb-5 uppercase tracking-widest">Get top jobs delivered daily.</p>
                        <input type="email" placeholder="Your Email Address" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-white/30 text-sm mb-3 outline-none focus:border-white/50 transition-colors">
                        <button class="w-full bg-accent text-white font-bold py-3 rounded-xl text-sm hover:opacity-90 transition-all">Subscribe</button>
                    </div>
                </div>
            </aside>

            <!-- Job Cards List -->
            <section class="flex-1 min-w-0">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <p class="text-sm font-bold text-on-surface-variant/60">Showing <span class="text-primary font-extrabold">852</span> results across Cameroon</p>
                    <div class="flex items-center gap-3">
                        <span class="text-[10px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em]">Sort By:</span>
                        <select class="bg-white border border-outline-variant/30 rounded-xl px-4 py-2 font-bold text-primary text-sm cursor-pointer outline-none focus:border-primary transition-colors">
                            <option>Latest Posts</option>
                            <option>Highest Salary</option>
                            <option>Most Relevant</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-5">
                    <?php
                    $results = [
                        ['title' => 'Senior Full-Stack Engineer', 'comp' => 'Elevate Tech', 'loc' => 'Douala, Littoral', 'type' => 'Full-Time', 'sal' => 'Competitive', 'tag' => 'New', 'logo' => 'https://images.unsplash.com/photo-1549421263-5ec394a5ad4c?auto=format&fit=crop&q=80&w=100'],
                        ['title' => 'Product Marketing Manager', 'comp' => 'MTN Cameroon', 'loc' => 'Yaoundé, Center', 'type' => 'Full-Time', 'sal' => 'FCFA 600k+', 'tag' => 'Verified', 'logo' => 'https://images.unsplash.com/photo-1572044162444-ad60f128bde2?auto=format&fit=crop&q=80&w=100'],
                        ['title' => 'HR Specialist', 'comp' => 'Fintech Hub CM', 'loc' => 'Remote', 'type' => 'Contract', 'sal' => 'Negotiable', 'tag' => 'Urgent', 'logo' => 'https://images.unsplash.com/photo-1560179707-f14e90ef3623?auto=format&fit=crop&q=80&w=100'],
                        ['title' => 'Network Security Architect', 'comp' => 'Orange Cameroun', 'loc' => 'Douala, Littoral', 'type' => 'Full-Time', 'sal' => 'Confidential', 'tag' => '', 'logo' => 'https://images.unsplash.com/photo-1614850523459-c2f4c699c52e?auto=format&fit=crop&q=80&w=100'],
                        ['title' => 'Graphic Designer & Brand Strategist', 'comp' => 'Studio Afrique', 'loc' => 'Buea, South West', 'type' => 'Part-Time', 'sal' => 'FCFA 250k+', 'tag' => '', 'logo' => 'https://images.unsplash.com/photo-1571171637578-41bc2dd41cd2?auto=format&fit=crop&q=80&w=100'],
                    ];
                    foreach($results as $res): ?>
                    <div class="card p-6 md:p-8 group hover:border-primary/10 hover:-translate-y-0.5 transition-all bg-white">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                            <div class="flex items-start md:items-center gap-5 flex-1 min-w-0">
                                <div class="w-16 h-16 rounded-2xl bg-surface-low p-2 flex items-center justify-center ring-4 ring-primary/5 shrink-0">
                                    <img src="<?= $res['logo'] ?>" class="w-full h-full object-contain mix-blend-multiply opacity-80 group-hover:opacity-100 transition-opacity">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                        <h3 class="text-xl font-display font-extrabold text-primary group-hover:text-primary-light transition-colors truncate"><?= $res['title'] ?></h3>
                                        <?php if($res['tag']): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-accent text-white shrink-0"><?= $res['tag'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-on-surface-variant/60">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-primary/60" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                            <?= $res['comp'] ?>
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                            <?= $res['loc'] ?>
                                        </span>
                                        <span class="px-2.5 py-1 rounded-full bg-surface-low text-[10px] font-bold uppercase tracking-widest"><?= $res['type'] ?></span>
                                        <span class="font-bold text-primary/80"><?= $res['sal'] ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 w-full md:w-auto">
                                <button class="p-3 text-on-surface-variant/30 hover:text-accent transition-colors hover:bg-surface-low rounded-xl">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                                </button>
                                <a href="job-details.php" class="flex-1 md:flex-none btn-primary text-sm py-3.5 px-8 text-center">View Position</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Load More -->
                <div class="flex justify-center mt-12">
                    <button class="btn-secondary px-14 py-4 flex items-center gap-3 group hover:shadow-lg transition-all">
                        Load More Positions
                        <svg class="w-4 h-4 transform group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
            </section>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
