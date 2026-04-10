<?php include 'includes/header.php'; ?>
<?php include 'includes/public-nav.php'; ?>

<!-- ============================================================
     APPLICATION MODAL — triggered by "Apply Now" button
============================================================ -->
<div id="apply-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <!-- Backdrop -->
    <div id="apply-modal-backdrop" class="absolute inset-0 bg-primary/30 backdrop-blur-sm"></div>

    <!-- Modal Panel -->
    <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

        <!-- Modal Header -->
        <div class="bg-gradient-to-br from-primary to-primary-light p-8 relative overflow-hidden shrink-0">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex items-start justify-between gap-4">
                <div>
                    <p class="text-[9px] font-bold text-white/50 uppercase tracking-[0.3em] mb-2">Applying for</p>
                    <h2 id="modal-title" class="text-2xl font-display font-extrabold text-white tracking-tight">Senior Full-Stack Engineer</h2>
                    <p class="text-white/60 font-medium mt-1 text-sm">Elevate Tech Solutions · Douala, CM</p>
                </div>
                <button id="close-modal-btn" class="shrink-0 w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors" aria-label="Close modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <!-- Progress steps -->
            <div class="relative z-10 flex items-center gap-2 mt-8">
                <div id="step-1-indicator" class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-accent text-white text-xs font-bold flex items-center justify-center">1</div>
                    <span class="text-xs font-bold text-white/80 hidden sm:block">Your Details</span>
                </div>
                <div class="flex-1 h-px bg-white/20 mx-1"></div>
                <div id="step-2-indicator" class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-white/20 text-white text-xs font-bold flex items-center justify-center">2</div>
                    <span class="text-xs font-bold text-white/40 hidden sm:block">Documents</span>
                </div>
                <div class="flex-1 h-px bg-white/20 mx-1"></div>
                <div id="step-3-indicator" class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-white/20 text-white text-xs font-bold flex items-center justify-center">3</div>
                    <span class="text-xs font-bold text-white/40 hidden sm:block">Review</span>
                </div>
            </div>
        </div>

        <!-- Modal Body (scrollable) -->
        <div class="overflow-y-auto flex-1">

            <!-- Step 1: Your Details -->
            <div id="step-1" class="p-8 space-y-6">
                <p class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-[0.2em]">Step 1 of 3 — Personal Information</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Full Name</label>
                        <input type="text" placeholder="e.g. Alexander Sterling" class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Professional Email</label>
                        <input type="email" placeholder="e.g. alex@domain.cm" class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Phone Number</label>
                        <input type="tel" placeholder="+237 6XX XXX XXX" class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Current Location</label>
                        <select class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm transition-all appearance-none cursor-pointer">
                            <option>Douala, Littoral</option>
                            <option>Yaoundé, Center</option>
                            <option>Buea, South West</option>
                            <option>Limbe, South West</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Portfolio / LinkedIn URL</label>
                    <input type="url" placeholder="https://linkedin.com/in/yourprofile" class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Cover Note <span class="opacity-50">(Optional)</span></label>
                    <textarea rows="4" placeholder="What makes you the ideal candidate for this role? Keep it concise and impactful..." class="w-full px-5 py-4 rounded-2xl bg-surface-low border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 outline-none font-medium text-sm resize-none transition-all leading-relaxed"></textarea>
                </div>
            </div>

            <!-- Step 2: Documents (hidden by default) -->
            <div id="step-2" class="p-8 space-y-6 hidden">
                <p class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-[0.2em]">Step 2 of 3 — Upload Documents</p>

                <!-- CV Upload -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Curriculum Vitae (CV / Résumé)</label>
                    <label class="flex flex-col items-center justify-center w-full h-40 rounded-2xl border-2 border-dashed border-outline-variant/40 bg-surface-low cursor-pointer hover:border-primary hover:bg-primary/5 transition-all group">
                        <svg class="w-10 h-10 text-on-surface-variant/30 group-hover:text-primary transition-colors mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        <p class="text-sm font-bold text-on-surface-variant group-hover:text-primary transition-colors">Drop your CV here or <span class="text-accent underline">browse</span></p>
                        <p class="text-[10px] text-on-surface-variant/40 font-medium mt-1">PDF, DOC, DOCX — Max 5MB</p>
                        <input type="file" class="hidden" accept=".pdf,.doc,.docx">
                    </label>
                </div>

                <!-- Additional Docs -->
                <div class="space-y-2">
                    <label class="text-[10px] font-bold text-primary uppercase tracking-widest opacity-60">Supporting Documents <span class="opacity-50">(Optional)</span></label>
                    <label class="flex flex-col items-center justify-center w-full h-32 rounded-2xl border-2 border-dashed border-outline-variant/30 bg-surface-low cursor-pointer hover:border-primary/50 hover:bg-primary/5 transition-all group">
                        <svg class="w-8 h-8 text-on-surface-variant/20 group-hover:text-primary/60 transition-colors mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <p class="text-xs font-bold text-on-surface-variant/40 group-hover:text-primary/60 transition-colors">Certificates, portfolios, references</p>
                        <input type="file" class="hidden" multiple>
                    </label>
                </div>
            </div>

            <!-- Step 3: Review (hidden by default) -->
            <div id="step-3" class="p-8 space-y-6 hidden">
                <p class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-[0.2em]">Step 3 of 3 — Review & Submit</p>
                <div class="card p-6 bg-surface-low space-y-4 border border-outline-variant/20">
                    <h4 class="text-sm font-bold text-primary uppercase tracking-widest opacity-60">Application Summary</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div><p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest font-bold mb-1">Position</p><p class="font-bold text-primary">Senior Full-Stack Engineer</p></div>
                        <div><p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest font-bold mb-1">Company</p><p class="font-bold text-primary">Elevate Tech Solutions</p></div>
                        <div><p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest font-bold mb-1">Location</p><p class="font-bold text-primary">Douala, Cameroon</p></div>
                        <div><p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest font-bold mb-1">Submitted</p><p class="font-bold text-primary">Today</p></div>
                    </div>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-2xl p-5 flex items-start gap-4">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 shrink-0">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-green-800 mb-1">Ready to submit</p>
                        <p class="text-xs text-green-700/70 font-medium leading-relaxed">Your application will be sent directly to the employer. You can track its status from your Seeker dashboard after signing in.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="terms-apply" class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20 mt-0.5 cursor-pointer shrink-0">
                    <label for="terms-apply" class="text-xs font-medium text-on-surface-variant leading-relaxed cursor-pointer">I confirm that the information provided is accurate. I agree to MOKUBE's <a href="#" class="text-primary font-bold hover:text-accent">Terms of Service</a> and consent to sharing my data with the employer.</label>
                </div>
            </div>
        </div>

        <!-- Modal Footer with nav buttons -->
        <div class="p-6 border-t border-outline-variant/10 flex justify-between gap-4 shrink-0 bg-white">
            <button id="modal-prev-btn" class="btn-secondary px-8 py-3.5 opacity-0 pointer-events-none transition-opacity" onclick="modalStep(-1)">← Back</button>
            <div class="flex items-center gap-3 ml-auto">
                <span id="modal-step-label" class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest">Step 1 of 3</span>
                <button id="modal-next-btn" class="btn-primary px-10 py-3.5" onclick="modalStep(1)">Continue →</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     PAGE CONTENT
============================================================ -->
<main class="pt-20 pb-20 bg-surface min-h-screen">
    <div class="w-full px-6 lg:px-20 pt-12">

        <!-- Back -->
        <a href="job-listing.php" class="inline-flex items-center gap-2 text-xs font-bold text-on-surface-variant/60 hover:text-primary uppercase tracking-widest mb-10 group transition-colors">
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to listings
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- ===== LEFT: Main Content ===== -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Job Hero Card -->
                <div class="card p-8 md:p-10 border border-outline-variant/10 bg-white">
                    <div class="flex flex-col md:flex-row gap-8 items-start mb-8">
                        <div class="w-20 h-20 rounded-2xl bg-surface-low p-3 flex items-center justify-center ring-8 ring-primary/5 shrink-0">
                            <img src="https://images.unsplash.com/photo-1549421263-5ec394a5ad4c?auto=format&fit=crop&q=80&w=150" class="w-full h-full object-contain mix-blend-multiply opacity-80">
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-3">
                                <span class="px-3 py-1 rounded-lg bg-accent text-white text-[9px] font-bold uppercase tracking-widest">🎓 Internship Available</span>
                                <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-[9px] font-bold uppercase tracking-widest">● Active</span>
                            </div>
                            <h1 class="text-4xl lg:text-5xl font-display font-extrabold text-primary mb-2 leading-tight tracking-tight">Senior Full-Stack Engineer</h1>
                            <p class="text-xl font-bold text-on-surface-variant">Elevate Tech Solutions</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 pt-8 border-t border-outline-variant/10">
                        <?php
                        $meta = [
                            ['label'=>'Location', 'v'=>'Douala, CM',   'icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['label'=>'Type',     'v'=>'Full-time',    'icon'=>'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label'=>'Salary',   'v'=>'FCFA 600k+',  'icon'=>'M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM2 9v7a2 2 0 002 2h12a2 2 0 002-2V9H2zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z'],
                            ['label'=>'Deadline', 'v'=>'May 15, 2024','icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ];
                        foreach ($meta as $m): ?>
                        <div>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-2"><?= $m['label'] ?></p>
                            <div class="flex items-center gap-1.5 text-sm font-bold text-primary">
                                <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $m['icon'] ?>"></path></svg>
                                <?= $m['v'] ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="card p-8 md:p-10 border border-outline-variant/10 bg-white space-y-10">
                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">About the Role</h2>
                        <div class="text-base text-on-surface-variant font-medium leading-relaxed space-y-4">
                            <p>We are seeking a highly skilled <strong class="text-primary">Senior Full-Stack Engineer</strong> to join our growing engineering team in Douala. You will develop high-performance, scalable web applications that serve thousands of users across Central Africa.</p>
                            <p>As a key member of the team, you will influence technical direction, mentor junior developers, and drive best practices in clean code, testing, and DevOps.</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Requirements</h2>
                        <ul class="space-y-4">
                            <?php foreach (['5+ years with React, Node.js, and PostgreSQL.', 'Strong understanding of AWS/GCP and CI/CD pipelines.', 'Proven track record delivering robust, scalable solutions.', 'Excellent communication and cross-functional collaboration skills.'] as $r): ?>
                            <li class="flex items-start gap-4">
                                <div class="mt-0.5 w-6 h-6 rounded-full bg-accent flex items-center justify-center text-white shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                </div>
                                <span class="text-base text-on-surface-variant font-medium leading-relaxed"><?= $r ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Required Skills</h2>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach (['React.js', 'Node.js', 'PostgreSQL', 'AWS', 'TypeScript', 'Docker', 'CI/CD', 'REST API'] as $sk): ?>
                            <span class="px-4 py-2 rounded-xl bg-primary/5 text-primary text-[10px] font-bold uppercase tracking-widest border border-primary/10"><?= $sk ?></span>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Benefits</h2>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <?php
                            $benefits = [
                                ['t'=>'Competitive Salary', 'd'=>'Above-market rates for Douala tech talent.', 'c'=>'primary'],
                                ['t'=>'Health Insurance',   'd'=>'Comprehensive coverage for you and family.',   'c'=>'accent'],
                                ['t'=>'Remote Flexibility',  'd'=>'Work 2 days per week from anywhere.',           'c'=>'primary'],
                                ['t'=>'Career Growth',       'd'=>'Structured mentorship and L&D budget.',          'c'=>'accent'],
                            ];
                            foreach ($benefits as $b): ?>
                            <div class="card p-5 border-l-4 border-<?= $b['c'] ?>">
                                <h3 class="font-bold text-primary mb-1"><?= $b['t'] ?></h3>
                                <p class="text-xs text-on-surface-variant/60 font-medium"><?= $b['d'] ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>

                <!-- Mobile Apply Button -->
                <div class="lg:hidden">
                    <button onclick="openModal()" class="w-full btn-primary py-5 text-base font-bold flex items-center justify-center gap-2 shadow-xl shadow-primary/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Apply Now
                    </button>
                </div>
            </div>

            <!-- ===== RIGHT: Sticky Sidebar ===== -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky top-28">

                <!-- AI Compatibility Card -->
                <div class="card overflow-hidden border border-outline-variant/10 bg-white shadow-2xl">
                    <div class="bg-gradient-to-br from-primary to-primary-light p-6 relative overflow-hidden">
                        <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="relative z-10 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[9px] font-bold text-white/60 uppercase tracking-widest mb-1">Your Compatibility</p>
                                <p class="text-5xl font-display font-extrabold text-white leading-none">87<span class="text-2xl">%</span></p>
                                <p class="text-xs text-accent font-bold mt-1.5">Strong Match 🎯</p>
                            </div>
                            <div class="relative w-20 h-20 shrink-0">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="3"/>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#FF8C00" stroke-width="3" stroke-dasharray="87,100" stroke-linecap="round"/>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-white font-black text-sm">87%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Skill Analysis -->
                    <div class="p-6 border-b border-outline-variant/10">
                        <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-4">Skill-by-Skill Analysis</p>
                        <?php
                        $skills_analysis = [
                            ['skill'=>'React.js',   'match'=>true,  'level'=>'Expert'],
                            ['skill'=>'Node.js',    'match'=>true,  'level'=>'Proficient'],
                            ['skill'=>'PostgreSQL', 'match'=>true,  'level'=>'Proficient'],
                            ['skill'=>'AWS',        'match'=>true,  'level'=>'Intermediate'],
                            ['skill'=>'TypeScript', 'match'=>true,  'level'=>'Proficient'],
                            ['skill'=>'Docker',     'match'=>false, 'level'=>'Not in Profile'],
                            ['skill'=>'CI/CD',      'match'=>false, 'level'=>'Not in Profile'],
                        ];
                        foreach ($skills_analysis as $sa): ?>
                        <div class="flex items-center gap-3 py-2 border-b border-outline-variant/5 last:border-0">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 <?= $sa['match'] ? 'bg-green-100 text-green-600' : 'bg-red-50 text-red-400' ?>">
                                <?php if ($sa['match']): ?>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                <?php else: ?>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                <?php endif; ?>
                            </div>
                            <span class="flex-1 text-sm font-bold <?= $sa['match'] ? 'text-primary' : 'text-on-surface-variant/40' ?>"><?= $sa['skill'] ?></span>
                            <span class="text-[9px] font-bold uppercase tracking-widest <?= $sa['match'] ? 'text-green-600 bg-green-50' : 'text-red-400 bg-red-50' ?> px-2 py-0.5 rounded"><?= $sa['level'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Improve tip -->
                    <div class="p-5 bg-amber-50 border-b border-amber-100">
                        <p class="text-xs font-bold text-amber-700 mb-2">🚀 Boost your match to 95%+</p>
                        <p class="text-[10px] text-amber-600/80 font-medium leading-relaxed">Add <strong>Docker</strong> and <strong>CI/CD</strong> to your profile to improve compatibility.</p>
                        <a href="login.php" class="mt-3 inline-block text-[9px] font-bold text-accent uppercase tracking-widest hover:underline">Update Skills →</a>
                    </div>

                    <!-- CTA -->
                    <div class="p-6 space-y-3">
                        <button onclick="openModal()" class="w-full btn-primary py-4 text-base font-bold flex items-center justify-center gap-2 shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Apply Now
                        </button>
                        <button class="w-full btn-secondary flex items-center justify-center gap-2 py-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                            Save for Later
                        </button>
                        <div class="flex justify-between pt-2 text-xs font-bold uppercase tracking-widest text-on-surface-variant/40">
                            <span>42 applied</span><span>856 views</span><span class="text-accent">14 days left</span>
                        </div>
                    </div>
                </div>

                <!-- About Company -->
                <div class="card overflow-hidden border border-outline-variant/10 bg-white">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=600" class="w-full h-36 object-cover">
                    <div class="p-7">
                        <h3 class="text-lg font-bold text-primary mb-3">Elevate Tech Solutions</h3>
                        <p class="text-sm text-on-surface-variant font-medium leading-relaxed mb-5">Premier software development firm in Cameroon, focusing on digital transformation for financial institutions across the CEMAC region.</p>
                        <a href="#" class="text-sm font-bold text-primary hover:text-accent underline-offset-4 underline transition-colors">View Company Profile →</a>
                    </div>
                </div>

                <!-- Map Visualisation -->
                <div class="card p-2 border border-outline-variant/10 overflow-hidden bg-white">
                    <div class="relative h-44 bg-surface-low rounded-xl overflow-hidden">
                        <div class="absolute inset-0 bg-blue-50"></div>
                        <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(#003366 1px,transparent 1px);background-size:20px 20px;"></div>
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                            <span class="absolute inline-flex h-8 w-8 rounded-full bg-accent opacity-20 animate-ping -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"></span>
                            <div class="w-7 h-10 bg-accent rounded-t-full rounded-b-sm flex items-center justify-center shadow-xl">
                                <div class="w-2 h-2 rounded-full bg-white"></div>
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-xs font-bold text-primary">Akwa District, Douala, Littoral</p>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Similar Opportunities -->
        <section class="mt-24">
            <h2 class="text-4xl font-display font-extrabold text-primary mb-10 tracking-tight">Similar Opportunities</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $similars = [
                    ['title'=>'Backend Architect',       'type'=>'Full-time',  'loc'=>'Fintech Corp · Yaoundé',  'match'=>78, 'badge'=>'New'],
                    ['title'=>'UI/UX Design Internship', 'type'=>'Internship', 'loc'=>'Creative Hub · Douala',   'match'=>91, 'badge'=>'🎓 Internship'],
                    ['title'=>'DevOps Engineer',         'type'=>'Remote',     'loc'=>'Global Sync · Africa',    'match'=>65, 'badge'=>'Hot'],
                ];
                foreach ($similars as $sim):
                    $mc = $sim['match']>=80?'text-green-600 bg-green-50':($sim['match']>=60?'text-accent bg-accent/10':'text-on-surface-variant/40 bg-surface-low');
                ?>
                <div class="card p-8 group border border-outline-variant/10 hover:border-primary/20 hover:-translate-y-1 transition-all bg-white cursor-pointer" onclick="window.location='job-details.php'">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest"><?= $sim['type'] ?></span>
                        <span class="text-[9px] font-bold px-2.5 py-1 rounded-full <?= $mc ?>"><?= $sim['match'] ?>% match</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2 group-hover:text-primary-light transition-colors"><?= $sim['title'] ?></h3>
                    <p class="text-sm font-semibold text-on-surface-variant mb-8"><?= $sim['loc'] ?></p>
                    <div class="flex justify-between items-center pt-6 border-t border-outline-variant/10">
                        <span class="text-[9px] font-bold text-accent uppercase tracking-widest"><?= $sim['badge'] ?></span>
                        <span class="text-sm font-bold text-primary group-hover:text-accent transition-colors">View →</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<!-- ============================================================
     MODAL JAVASCRIPT
============================================================ -->
<script>
var currentStep = 1;
var totalSteps = 3;

function openModal() {
    document.getElementById('apply-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    currentStep = 1;
    showStep(1);
}

function closeModal() {
    document.getElementById('apply-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

function modalStep(dir) {
    var newStep = currentStep + dir;
    if (newStep < 1 || newStep > totalSteps) return;
    if (newStep > totalSteps) {
        // Submit
        closeModal();
        return;
    }
    currentStep = newStep;
    showStep(currentStep);
}

function showStep(n) {
    for (var i = 1; i <= totalSteps; i++) {
        var el = document.getElementById('step-' + i);
        if (el) el.classList.add('hidden');
    }
    var active = document.getElementById('step-' + n);
    if (active) active.classList.remove('hidden');

    // Update label
    document.getElementById('modal-step-label').textContent = 'Step ' + n + ' of ' + totalSteps;

    // Update next button text
    var nextBtn = document.getElementById('modal-next-btn');
    nextBtn.textContent = n === totalSteps ? 'Submit Application ✓' : 'Continue →';

    // Update prev button visibility
    var prevBtn = document.getElementById('modal-prev-btn');
    if (n === 1) {
        prevBtn.classList.add('opacity-0', 'pointer-events-none');
    } else {
        prevBtn.classList.remove('opacity-0', 'pointer-events-none');
    }

    // Update step indicators
    for (var i = 1; i <= totalSteps; i++) {
        var ind = document.getElementById('step-' + i + '-indicator');
        if (!ind) continue;
        var circle = ind.querySelector('div');
        var label = ind.querySelector('span');
        if (i < n) {
            circle.className = 'w-7 h-7 rounded-full bg-green-500 text-white text-xs font-bold flex items-center justify-center';
            circle.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>';
            if (label) label.className = 'text-xs font-bold text-white/80 hidden sm:block';
        } else if (i === n) {
            circle.className = 'w-7 h-7 rounded-full bg-accent text-white text-xs font-bold flex items-center justify-center';
            circle.textContent = i;
            if (label) label.className = 'text-xs font-bold text-white hidden sm:block';
        } else {
            circle.className = 'w-7 h-7 rounded-full bg-white/20 text-white text-xs font-bold flex items-center justify-center';
            circle.textContent = i;
            if (label) label.className = 'text-xs font-bold text-white/40 hidden sm:block';
        }
    }
}

// Close on backdrop click
document.getElementById('apply-modal-backdrop').addEventListener('click', closeModal);
document.getElementById('close-modal-btn').addEventListener('click', closeModal);

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});
</script>

<?php include 'includes/footer.php'; ?>
