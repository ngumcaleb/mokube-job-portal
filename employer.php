<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
$allowed_views = ['dashboard', 'post-job', 'applicants', 'settings'];
if (!in_array($view, $allowed_views)) $view = 'dashboard';
include 'includes/header.php';
?>
<style>
.dashboard-layout { display: flex; height: 100svh; overflow: hidden; }
@media (max-width: 767px) { .dashboard-layout { flex-direction: column; height: auto; overflow: visible; } }
.sidebar-panel { width: 280px; flex-shrink: 0; height: 100%; overflow-y: auto; display: flex; flex-direction: column; }
@media (max-width: 767px) { .sidebar-panel { width: 280px; } }
.main-panel { flex: 1; min-width: 0; height: 100%; overflow-y: auto; }
@media (max-width: 767px) { .main-panel { height: auto; overflow-y: visible; padding-top: 4rem; } }
</style>

<div class="dashboard-layout">
    <!-- ====== MOBILE TOP NAV ====== -->
    <div class="md:hidden fixed top-0 left-0 right-0 h-16 glass z-20 flex items-center justify-between px-6 border-b border-outline-variant/10">
        <div class="flex flex-col">
            <span class="text-xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
            <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-0.5">Employer</span>
        </div>
        <label for="sidebar-toggle" class="p-2 -mr-2 text-primary cursor-pointer hover:text-accent transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </label>
    </div>

    <!-- ====== SIDEBAR ====== -->
    <input type="checkbox" id="sidebar-toggle" class="hidden peer">
    <label for="sidebar-toggle" class="fixed inset-0 bg-primary/20 backdrop-blur-sm z-30 md:hidden opacity-0 pointer-events-none peer-checked:opacity-100 peer-checked:pointer-events-auto transition-opacity"></label>

    <aside id="sidebar" class="sidebar-panel glass border-r border-outline-variant/10 fixed md:static top-0 left-0 bottom-0 -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 peer-checked:translate-x-0">
        <div class="p-6 flex flex-col h-full">
            <div class="mb-10 flex items-center justify-between">
                <a href="index.php" class="flex flex-col">
                    <span class="text-2xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
                    <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-1">Employer Hub</span>
                </a>
                <label for="sidebar-toggle" class="md:hidden p-2 text-primary cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </label>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto">
                <?php
                $nav = [
                    ['view'=>'dashboard',  'label'=>'Overview',     'icon'=>'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                    ['view'=>'post-job',   'label'=>'Post Opening', 'icon'=>'M12 4v16m8-8H4'],
                    ['view'=>'applicants', 'label'=>'Applicants',   'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['view'=>'settings',   'label'=>'Settings',     'icon'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ];
                foreach ($nav as $item): $active = $view === $item['view']; ?>
                <a href="employer.php?view=<?= $item['view'] ?>" class="nav-link <?= $active ? 'active' : '' ?> flex items-center gap-3 text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"></path></svg>
                    <?= $item['label'] ?>
                </a>
                <?php endforeach; ?>

                <div class="pt-6 mt-4 border-t border-outline-variant/10">
                    <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-3 px-4">General</p>
                    <a href="index.php" class="nav-link flex items-center gap-3 text-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Public Home
                    </a>
                    <a href="login.php" class="nav-link text-red-500 hover:bg-red-50 hover:text-red-600 flex items-center gap-3 text-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </nav>

            <div class="mt-4 pt-4 border-t border-outline-variant/10">
                <div class="bg-surface-low rounded-2xl p-4 flex items-center gap-3 border border-outline-variant/30 hover:bg-white cursor-pointer group transition-all">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-sm shrink-0">EM</div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-primary truncate">Employer Account</p>
                        <p class="text-[9px] text-on-surface-variant/60 font-medium uppercase tracking-tighter">Hub Manager</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN CONTENT ====== -->
    <main class="main-panel bg-surface">
        <div class="px-6 md:px-10 lg:px-14 xl:px-20 py-10">

        <?php if ($view === 'dashboard'): ?>
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-2 tracking-tight">Employer Hub</h1>
                <p class="text-on-surface-variant font-medium italic opacity-80">Orchestrating recruitment for Cameroon's top talent.</p>
            </div>
            <a href="employer.php?view=post-job" class="btn-primary flex items-center gap-3 px-8 py-4 shadow-xl shadow-primary/20 w-full lg:w-auto justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Post Job / Internship
            </a>
        </header>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <?php
            $stats = [
                ['v'=>'12',      'l'=>'Active Posts',     'sub'=>'+2 this week',  'col'=>'primary'],
                ['v'=>'482',     'l'=>'Total Applicants', 'sub'=>'14 new today',  'col'=>'accent'],
                ['v'=>'94%',     'l'=>'Match Rate',       'sub'=>'Avg. AI score', 'col'=>'primary'],
                ['v'=>'FCFA 0',  'l'=>'Spend This Month', 'sub'=>'Free plan',     'col'=>'accent'],
            ];
            foreach ($stats as $s): ?>
            <div class="card p-6 group hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-4"><?= $s['l'] ?></p>
                <p class="text-4xl font-display font-extrabold text-primary leading-none mb-2"><?= $s['v'] ?></p>
                <p class="text-xs font-bold text-<?= $s['col'] ?>/60"><?= $s['sub'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-display font-extrabold text-primary">Recent Postings</h2>
                <a href="employer.php?view=post-job" class="text-sm font-bold text-accent hover:underline">+ New Post</a>
            </div>
            <div class="space-y-5">
                <?php
                $jobs = [
                    ['title'=>'Senior Frontend Architect', 'type'=>'Full-time',   'loc'=>'Douala',  'apps'=>124, 'status'=>'active'],
                    ['title'=>'Software Internship',       'type'=>'Internship',  'loc'=>'Yaoundé', 'apps'=>56,  'status'=>'active'],
                    ['title'=>'Technical Consultant',      'type'=>'Contract',    'loc'=>'Remote',  'apps'=>312, 'status'=>'closed'],
                ];
                foreach ($jobs as $job): ?>
                <div class="card p-6 flex flex-col sm:flex-row items-start sm:items-center gap-6 group hover:border-primary/20 bg-white transition-all hover:shadow-lg hover:-translate-y-0.5">
                    <div class="w-12 h-12 rounded-xl bg-primary/5 flex items-center justify-center text-primary font-bold text-sm shrink-0 group-hover:bg-primary group-hover:text-white transition-all"><?= strtoupper(substr($job['title'],0,2)) ?></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="font-display font-extrabold text-primary truncate"><?= $job['title'] ?></h3>
                            <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded <?= $job['type']==='Internship' ? 'bg-accent/10 text-accent' : 'bg-primary/5 text-primary' ?>"><?= $job['type'] ?></span>
                        </div>
                        <p class="text-[10px] font-bold text-on-surface-variant/40 uppercase tracking-widest"><?= $job['loc'] ?></p>
                    </div>
                    <div class="text-center shrink-0">
                        <p class="text-2xl font-extrabold text-primary leading-none"><?= $job['apps'] ?></p>
                        <p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest">Applicants</p>
                    </div>
                    <?php if ($job['status']==='active'): ?>
                    <a href="employer.php?view=applicants" class="btn-secondary text-xs py-2 px-5 shrink-0">View Pool</a>
                    <?php else: ?>
                    <span class="text-[10px] font-bold text-on-surface-variant/30 uppercase tracking-widest border border-outline-variant/20 px-5 py-2 rounded-xl">Closed</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php elseif ($view === 'post-job'): ?>
        <header class="mb-10">
            <nav class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest mb-4">
                <a href="employer.php" class="hover:text-primary">Dashboard</a> <span class="mx-2">›</span> <span class="text-primary">Post Opening</span>
            </nav>
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Post a Job or Internship</h1>
            <p class="text-on-surface-variant font-medium">Define your requirements. Our AI will intelligently match compatible candidates.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-8">
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">01</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Core Details</h2>
                    </div>
                    <!-- Posting Type Toggle -->
                    <div class="mb-8">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 mb-3 block">Opening Type</label>
                        <div class="flex gap-3">
                            <button onclick="setType('job')" id="btn-job" class="flex-1 py-3 rounded-xl border-2 border-primary bg-primary/5 text-primary font-bold text-sm transition-all">💼 Full-time Job</button>
                            <button onclick="setType('internship')" id="btn-internship" class="flex-1 py-3 rounded-xl border-2 border-outline-variant/30 text-on-surface-variant/60 font-bold text-sm transition-all hover:border-accent hover:text-accent">🎓 Internship</button>
                            <button onclick="setType('contract')" id="btn-contract" class="flex-1 py-3 rounded-xl border-2 border-outline-variant/30 text-on-surface-variant/60 font-bold text-sm transition-all hover:border-primary/40 hover:text-primary">📋 Contract</button>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Job / Role Title</label><input type="text" placeholder="e.g. Senior Software Architect" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Category</label>
                            <select class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium appearance-none">
                                <option>Software & Engineering</option><option>Marketing & Creative</option><option>Finance & Banking</option><option>Human Resources</option><option>Data Science & AI</option>
                            </select>
                        </div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Location</label><input type="text" placeholder="Douala, Cameroon" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Salary / Stipend</label><input type="text" placeholder="FCFA 500k – 800k / month" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Duration (Internships)</label><input type="text" placeholder="e.g. 3 months, 6 months" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Deadline</label><input type="date" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium"></div>
                    </div>
                </div>

                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">02</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Description & Requirements</h2>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Role Description</label><textarea rows="5" placeholder="Describe the role, mission, and impact..." class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none"></textarea></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Key Requirements</label><textarea rows="4" placeholder="5+ years experience in React... strong communication..." class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none"></textarea></div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Required Skills <span class="text-accent">(used for AI matching)</span></label>
                            <div class="flex flex-wrap gap-2 p-4 bg-surface-low rounded-xl border border-outline-variant/30 min-h-[60px]" id="skill-tags">
                                <?php foreach (['JavaScript', 'React', 'Node.js', 'PostgreSQL'] as $sk): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[10px] font-bold uppercase text-primary tracking-widest group cursor-pointer hover:border-red-200" onclick="this.remove()">
                                    <?= $sk ?> <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors">×</span>
                                </span>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="skill-input" placeholder="Add a required skill..." class="flex-1 px-4 py-3 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-sm">
                                <button onclick="addSkill()" class="btn-secondary py-3 px-5 text-sm">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button class="btn-secondary px-10 py-4">Save Draft</button>
                    <button class="btn-primary px-14 py-4 text-base">Publish Opening</button>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="card p-8 border border-primary/20 bg-gradient-to-br from-primary/5 to-accent/5">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">🤖</span>
                        <h3 class="font-display font-bold text-primary text-lg">AI Match Engine</h3>
                    </div>
                    <p class="text-sm text-on-surface-variant font-medium leading-relaxed mb-6">Once you add required skills, our system automatically calculates compatibility scores between candidates' profiles and this posting — surfacing the best matches first.</p>
                    <div class="space-y-3">
                        <div class="flex justify-between text-xs font-bold text-primary/60"><span>React, TypeScript</span><span class="text-green-600">94% avg match</span></div>
                        <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full bg-green-500 rounded-full" style="width:94%"></div></div>
                        <div class="flex justify-between text-xs font-bold text-primary/60"><span>AWS, DevOps</span><span class="text-accent">68% avg match</span></div>
                        <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full bg-accent rounded-full" style="width:68%"></div></div>
                    </div>
                </div>

                <div class="card p-8 border border-outline-variant/10">
                    <h3 class="font-bold text-primary mb-4">Premium Boost</h3>
                    <p class="text-xs text-on-surface-variant/60 font-medium leading-relaxed mb-6">Feature your listing at the top for 30 days. Reach 10× more verified talent.</p>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-display font-extrabold text-primary">FCFA 25k</span>
                        <div class="w-14 h-7 bg-outline-variant/20 rounded-full relative cursor-pointer group"><div class="absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow-md group-hover:translate-x-7 transition-all"></div></div>
                    </div>
                </div>
            </aside>
        </div>

        <script>
        function setType(t) {
            ['job','internship','contract'].forEach(x => {
                document.getElementById('btn-'+x).className = 'flex-1 py-3 rounded-xl border-2 border-outline-variant/30 text-on-surface-variant/60 font-bold text-sm transition-all hover:border-primary/40 hover:text-primary';
            });
            document.getElementById('btn-'+t).className = 'flex-1 py-3 rounded-xl border-2 border-primary bg-primary/5 text-primary font-bold text-sm transition-all';
        }
        function addSkill() {
            const input = document.getElementById('skill-input');
            const val = input.value.trim();
            if (!val) return;
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[10px] font-bold uppercase text-primary tracking-widest group cursor-pointer hover:border-red-200';
            tag.innerHTML = val + ' <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors" onclick="this.parentElement.remove()">×</span>';
            document.getElementById('skill-tags').appendChild(tag);
            input.value = '';
        }
        document.getElementById('skill-input').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); addSkill(); }});
        </script>

        <?php elseif ($view === 'applicants'): ?>
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
            <div>
                <nav class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest mb-3">
                    <a href="employer.php" class="hover:text-primary">Dashboard</a> <span class="mx-2">›</span> <span class="text-primary">Applicants</span>
                </nav>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-1">Applicant Pool</h1>
                <p class="text-on-surface-variant font-medium">AI-ranked candidates based on skill compatibility.</p>
            </div>
            <div class="bg-primary/5 px-6 py-3 rounded-2xl flex items-center gap-3 border border-primary/10">
                <span class="text-2xl font-display font-extrabold text-primary">24</span>
                <span class="text-xs font-bold text-primary/60 uppercase tracking-widest">Candidates</span>
            </div>
        </header>

        <div class="flex gap-3 mb-8 flex-wrap">
            <?php foreach (['All', 'Top Matches', 'Interviewing', 'Pending', 'Rejected'] as $i => $t): ?>
            <button class="px-5 py-2 rounded-xl text-sm font-bold transition-all <?= $i===0 ? 'bg-primary text-white' : 'bg-white text-primary border border-outline-variant/30 hover:border-primary' ?>"><?= $t ?></button>
            <?php endforeach; ?>
        </div>

        <div class="space-y-5">
            <?php
            $applicants = [
                ['name'=>'Sarah Ngo',        'score'=>98, 'title'=>'Senior UX & React specialist, 8+ yrs Fintech.', 'tags'=>['React','Figma','Data Analysis'], 'status'=>'online',   'match'=>'Top Match'],
                ['name'=>'Jean-Paul Kamga',  'score'=>82, 'title'=>'Lead Designer, Silicon Mountain. Systems thinker.', 'tags'=>['Strategy','Leadership','Figma'], 'status'=>'busy', 'match'=>'Good Fit'],
                ['name'=>'Amina Bello',      'score'=>61, 'title'=>'UX Researcher via Psychology. Qualitative expert.', 'tags'=>['User Research','Usability'], 'status'=>'offline', 'match'=>'Partial'],
            ];
            foreach ($applicants as $app):
                $sc = $app['score'] >= 80 ? ['bg-green-100 text-green-700', 'bg-green-500'] : ($app['score'] >= 60 ? ['bg-accent/10 text-accent', 'bg-accent'] : ['bg-surface-low text-on-surface-variant/40', 'bg-outline-variant']);
            ?>
            <div class="card p-6 flex flex-col lg:flex-row items-center gap-6 group transition-all hover:shadow-xl hover:-translate-y-0.5 bg-white">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary font-bold text-xl"><?= strtoupper(substr($app['name'],0,1)) ?></div>
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white <?= $app['status']==='online' ? 'bg-green-500' : ($app['status']==='busy' ? 'bg-blue-400' : 'bg-gray-300') ?>"></span>
                </div>
                <!-- AI Match Score -->
                <div class="flex flex-col items-center justify-center w-24 shrink-0">
                    <div class="relative w-16 h-16">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f4f3f8" stroke-width="3"/>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="<?= $app['score']>=80?'#22c55e':($app['score']>=60?'#FF8C00':'#c3c6d1') ?>" stroke-width="3" stroke-dasharray="<?= $app['score'] ?>,100" stroke-linecap="round"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-sm font-black text-primary"><?= $app['score'] ?>%</span>
                    </div>
                    <span class="text-[9px] font-bold uppercase tracking-widest text-on-surface-variant/40 mt-1">Match</span>
                </div>
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex flex-wrap items-center gap-2 mb-1 justify-center lg:justify-start">
                        <h2 class="text-xl font-display font-extrabold text-primary"><?= $app['name'] ?></h2>
                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-widest <?= $sc[0] ?>"><?= $app['match'] ?></span>
                    </div>
                    <p class="text-sm text-on-surface-variant font-medium mb-3"><?= $app['title'] ?></p>
                    <div class="flex flex-wrap gap-1.5 justify-center lg:justify-start">
                        <?php foreach ($app['tags'] as $tag): ?>
                        <span class="px-3 py-1 rounded-lg bg-surface-low text-[9px] font-bold uppercase tracking-widest text-on-surface-variant/60 border border-outline-variant/10"><?= $tag ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <button class="p-3 rounded-xl bg-surface-low hover:bg-white text-primary text-sm font-bold flex items-center gap-2 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        CV
                    </button>
                    <button class="p-3 rounded-xl bg-red-50 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    <button class="btn-primary flex items-center gap-2 py-3 px-5 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Accept
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($view === 'settings'): ?>
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Company Settings</h1>
            <p class="text-on-surface-variant font-medium">Curate your brand's presence in the MOKUBE ecosystem.</p>
        </header>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-8">
                <div class="card p-8 border border-outline-variant/10">
                    <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest mb-7">Company Info</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Company Name</label><input type="text" value="Mokube Tech" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Industry</label><select class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary appearance-none"><option>Software Development</option><option>Creative Agency</option><option>Finance Hub</option></select></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Location</label><input type="text" value="Douala, Littoral" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Website</label><input type="url" value="https://mokube.cm" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="md:col-span-2 space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Company Description</label><textarea rows="5" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary resize-none">We build digital solutions for Cameroon's growing tech ecosystem.</textarea></div>
                    </div>
                </div>
                <div class="card p-8 border border-outline-variant/10">
                    <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest mb-7">Security</h2>
                    <div class="space-y-5">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Current Password</label><input type="password" value="••••••••" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">New Password</label><input type="password" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                            <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Confirm</label><input type="password" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        </div>
                        <button class="btn-primary py-3 px-8">Update Password</button>
                    </div>
                </div>
            </div>
            <aside class="space-y-6">
                <div class="card p-8 border border-outline-variant/10 text-center">
                    <h3 class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] mb-8 opacity-40">Company Logo</h3>
                    <div class="relative inline-block group mb-6">
                        <div class="w-28 h-28 rounded-3xl bg-primary flex items-center justify-center shadow-xl transition-all group-hover:scale-105">
                            <svg class="w-16 h-16 text-white opacity-80" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"></path></svg>
                        </div>
                        <button class="absolute -bottom-2 -right-2 w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center border-4 border-white shadow-lg hover:scale-110 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                    </div>
                    <p class="text-[9px] text-on-surface-variant/40 font-medium uppercase tracking-widest leading-relaxed mb-6">PNG, JPG or SVG<br>Min 400×400px</p>
                    <button class="w-full py-3 rounded-xl border border-outline-variant/30 text-[10px] font-bold text-primary uppercase tracking-widest hover:border-primary transition-all">Upload Logo</button>
                </div>
                <div class="card p-8 border border-outline-variant/10">
                    <h3 class="text-xs font-bold text-primary uppercase tracking-widest mb-3">Profile Completion</h3>
                    <div class="h-2 w-full bg-surface-low rounded-full overflow-hidden"><div class="h-full bg-accent rounded-full" style="width:75%"></div></div>
                    <p class="text-[9px] font-bold text-accent uppercase tracking-widest text-right mt-2">75% Complete</p>
                </div>
                <button class="w-full btn-primary py-4">Save All Changes</button>
            </aside>
        </div>
        <?php endif; ?>

        </div><!-- end inner padding -->
    </main>
</div>

<?php include 'includes/footer.php'; ?>
