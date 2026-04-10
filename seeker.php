<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
$allowed_views = ['dashboard', 'profile', 'settings'];
if (!in_array($view, $allowed_views)) $view = 'dashboard';
include 'includes/header.php';
?>
<style>
.dashboard-layout { display:flex; height:100svh; overflow:hidden; }
@media(max-width:767px){.dashboard-layout{flex-direction:column;height:auto;overflow:visible;}}
.sidebar-panel{width:272px;flex-shrink:0;height:100%;overflow-y:auto;display:flex;flex-direction:column;}
@media(max-width:767px){.sidebar-panel{width:272px;}}
.main-panel{flex:1;min-width:0;height:100%;overflow-y:auto;}
@media(max-width:767px){.main-panel{height:auto;overflow-y:visible;padding-top:4rem;}}
</style>

<div class="dashboard-layout">
    <!-- ====== MOBILE TOP NAV ====== -->
    <div class="md:hidden fixed top-0 left-0 right-0 h-16 glass z-20 flex items-center justify-between px-6 border-b border-outline-variant/10">
        <div class="flex flex-col">
            <span class="text-xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
            <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-0.5">Seeker Hub</span>
        </div>
        <label for="sidebar-toggle" class="p-2 -mr-2 text-primary cursor-pointer hover:text-accent transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </label>
    </div>

    <input type="checkbox" id="sidebar-toggle" class="hidden peer">
    <label for="sidebar-toggle" class="fixed inset-0 bg-primary/20 backdrop-blur-sm z-30 md:hidden opacity-0 pointer-events-none peer-checked:opacity-100 peer-checked:pointer-events-auto transition-opacity"></label>

    <aside class="sidebar-panel glass border-r border-outline-variant/10 fixed md:static top-0 left-0 bottom-0 -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 peer-checked:translate-x-0">
        <div class="p-6 flex flex-col h-full">
            <div class="mb-8 flex items-center justify-between">
                <a href="index.php" class="flex flex-col">
                    <span class="text-xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
                    <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-1">Seeker Hub</span>
                </a>
                <label for="sidebar-toggle" class="md:hidden p-2 text-primary cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </label>
            </div>

            <!-- AI Match Score Banner -->
            <div class="mb-6 p-4 rounded-2xl bg-gradient-to-br from-primary to-primary-light text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-white/5 rounded-full blur-2xl"></div>
                <p class="text-[9px] font-bold uppercase tracking-widest text-white/60 mb-2">Your AI Match Score</p>
                <div class="flex items-end gap-2">
                    <span class="text-4xl font-display font-extrabold leading-none">87<span class="text-2xl">%</span></span>
                    <span class="text-[9px] text-accent font-bold uppercase tracking-wide mb-1">↑ Strong</span>
                </div>
                <div class="mt-2 h-1.5 bg-white/20 rounded-full"><div class="h-full bg-accent rounded-full transition-all" style="width:87%"></div></div>
                <p class="text-[8px] text-white/50 mt-2 leading-relaxed">Based on your skills vs. available openings</p>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto">
                <?php
                $nav = [
                    ['view'=>'dashboard','label'=>'My Applications','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                    ['view'=>'profile',  'label'=>'My Profile',      'icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['view'=>'settings', 'label'=>'Settings',        'icon'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ];
                foreach ($nav as $item): $active = $view === $item['view']; ?>
                <a href="seeker.php?view=<?= $item['view'] ?>" class="nav-link <?= $active ? 'active' : '' ?> text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"></path></svg>
                    <?= $item['label'] ?>
                </a>
                <?php endforeach; ?>

                <a href="job-listing.php" class="nav-link text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Browse Jobs & Internships
                </a>

                <div class="pt-5 mt-4 border-t border-outline-variant/10">
                    <a href="index.php" class="nav-link text-sm flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Public Home
                    </a>
                    <a href="login.php" class="nav-link text-sm text-red-500 hover:bg-red-50 hover:text-red-600 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </nav>

            <div class="mt-4 pt-4 border-t border-outline-variant/10">
                <div class="bg-surface-low rounded-2xl p-4 flex items-center gap-3 border border-outline-variant/30 hover:bg-white cursor-pointer group transition-all">
                    <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&q=80&w=100" class="w-9 h-9 rounded-xl object-cover ring-2 ring-primary/5 shrink-0">
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-primary truncate">Jean Tchakote</p>
                        <p class="text-[9px] text-green-600 font-bold uppercase tracking-tighter">● Active Seeker</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN ====== -->
    <main class="main-panel bg-surface">
        <div class="px-6 md:px-10 lg:px-14 xl:px-20 py-10">

        <?php if ($view === 'dashboard'): ?>
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-2">My Applications</h1>
                <p class="text-on-surface-variant font-medium">Track your journey across Cameroon's top jobs and internships.</p>
            </div>
            <a href="job-listing.php" class="btn-primary flex items-center gap-2 px-8 py-3.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Find Opportunities
            </a>
        </header>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            <?php
            $stats = [
                ['v'=>'24', 'l'=>'Applied',           'sub'=>'+4 this month',    'color'=>'text-primary'],
                ['v'=>'03', 'l'=>'Interviewing',      'sub'=>'2 this week',      'color'=>'text-accent'],
                ['v'=>'01', 'l'=>'Offers',            'sub'=>'🎉 Congratulations','color'=>'text-green-600'],
                ['v'=>'92%','l'=>'Profile Strength',  'sub'=>'Near perfect',     'color'=>'text-primary'],
            ];
            foreach ($stats as $s): ?>
            <div class="card p-6 hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-3"><?= $s['l'] ?></p>
                <p class="text-4xl font-display font-extrabold <?= $s['color'] ?> leading-none mb-1"><?= $s['v'] ?></p>
                <p class="text-xs <?= $s['color'] ?> opacity-60 font-bold"><?= $s['sub'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- AI Match Insight Banner -->
        <div class="mb-8 p-6 rounded-2xl bg-gradient-to-r from-primary/5 to-accent/5 border border-primary/10 flex flex-col md:flex-row items-start md:items-center gap-6">
            <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-2xl shadow-md shrink-0">🤖</div>
            <div class="flex-1">
                <p class="font-display font-bold text-primary mb-1">Your AI Compatibility Score: <span class="text-accent">87%</span></p>
                <p class="text-sm text-on-surface-variant font-medium">You match strongly with <strong>18 jobs</strong> and <strong>6 internships</strong> currently active. Complete your profile to unlock better matches.</p>
            </div>
            <a href="seeker.php?view=profile" class="btn-primary py-3 px-8 shrink-0 text-sm">Boost Profile</a>
        </div>

        <div class="space-y-4">
            <?php
            $apps = [
                ['title'=>'Senior React Developer',   'comp'=>'MTN Cameroon',  'type'=>'Full-time',  'match'=>91, 'status'=>'Interviewing', 'date'=>'3 days ago'],
                ['title'=>'UI/UX Design Internship',  'comp'=>'Elevate Tech',  'type'=>'Internship', 'match'=>85, 'status'=>'Under Review',  'date'=>'5 days ago'],
                ['title'=>'Full-Stack Developer',     'comp'=>'Fintech CM',    'type'=>'Full-time',  'match'=>62, 'status'=>'Archived',      'date'=>'2 weeks ago'],
            ];
            foreach ($apps as $app):
                $sc = $app['match']>=80?'text-green-600 bg-green-50':($app['match']>=60?'text-accent bg-accent/5':'text-on-surface-variant/40 bg-surface-low');
            ?>
            <div class="card p-5 flex flex-col sm:flex-row items-start sm:items-center gap-5 group bg-white hover:-translate-y-0.5 transition-all hover:shadow-lg">
                <div class="w-12 h-12 rounded-xl bg-primary/5 flex items-center justify-center text-primary font-bold text-sm shrink-0 group-hover:bg-primary group-hover:text-white transition-all"><?= strtoupper(substr($app['title'],0,2)) ?></div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h3 class="font-bold text-primary truncate"><?= $app['title'] ?></h3>
                        <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded <?= $app['type']==='Internship' ? 'bg-accent/10 text-accent' : 'bg-primary/5 text-primary' ?>"><?= $app['type'] ?></span>
                    </div>
                    <p class="text-xs text-on-surface-variant/50 font-semibold uppercase tracking-widest"><?= $app['comp'] ?> · <?= $app['date'] ?></p>
                </div>
                <!-- Match score pill -->
                <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-xl <?= $sc ?>">
                    <span class="text-sm font-black"><?= $app['match'] ?>%</span>
                    <span class="text-[9px] font-bold uppercase tracking-widest">match</span>
                </div>
                <div class="flex items-center gap-3 shrink-0 w-full sm:w-auto">
                    <span class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest <?= $app['status']==='Interviewing'?'bg-accent text-white shadow-sm shadow-accent/20':($app['status']==='Under Review'?'bg-primary/5 text-primary border border-primary/10':'bg-surface-low text-on-surface-variant/40') ?>"><?= $app['status'] ?></span>
                    <a href="job-details.php" class="btn-secondary py-2 px-4 text-xs shrink-0">Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($view === 'profile'): ?>
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">My Profile</h1>
            <p class="text-on-surface-variant font-medium">Build a complete profile to maximize your AI match score and attract top employers.</p>
        </header>

        <!-- Profile Completion Bar -->
        <div class="mb-8 p-5 rounded-2xl border border-outline-variant/20 bg-white flex flex-col sm:flex-row items-start sm:items-center gap-6">
            <div>
                <p class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest mb-1">Profile Completion</p>
                <p class="text-3xl font-display font-extrabold text-primary">92%</p>
            </div>
            <div class="flex-1 min-w-0">
                <div class="h-3 bg-surface-low rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-primary to-accent rounded-full transition-all duration-1000" style="width:92%"></div></div>
                <p class="text-xs text-on-surface-variant/60 font-medium mt-2">Add a Professional Summary to reach 100%</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 space-y-8">
                <!-- Personal Info -->
                <div class="card p-8 border border-outline-variant/10">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-7 flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        Personal Information
                    </h2>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Full Name</label><input type="text" value="Jean Tchakote" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Email</label><input type="email" value="jean.tchakote@email.cm" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Phone</label><input type="text" value="+237 670 000 000" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Location</label><input type="text" value="Douala, Cameroon" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">LinkedIn Profile</label><input type="url" placeholder="https://linkedin.com/in/yourname" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Portfolio / GitHub</label><input type="url" placeholder="https://github.com/yourname" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="md:col-span-2 space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Professional Summary <span class="text-accent">(boosts AI matching)</span></label><textarea rows="4" placeholder="Describe your experience, strengths, and career goals in 2-5 sentences..." class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary resize-none leading-relaxed">Led architectural design of a pan-African fintech gateway. Full-stack engineer with 8+ years in React, Node.js and cloud infrastructure across the CEMAC region.</textarea></div>
                    </div>
                </div>

                <!-- Skills (AI Matching Core) -->
                <div class="card p-8 border border-outline-variant/10 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-full blur-3xl -mr-16 -mt-16"></div>
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-2 flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        Skills
                        <span class="text-[9px] font-bold text-accent bg-accent/10 px-2 py-0.5 rounded-md uppercase tracking-widest ml-2">AI Match Engine</span>
                    </h2>
                    <p class="text-xs text-on-surface-variant/60 font-medium mb-6">These skills are used by the AI to calculate your compatibility with jobs and internships. Add all your relevant skills.</p>

                    <!-- Skill Categories -->
                    <?php
                    $skill_cats = [
                        ['label' => 'Technical Skills', 'color' => 'primary', 'skills' => ['JavaScript', 'React.js', 'Node.js', 'PostgreSQL', 'Docker', 'AWS', 'TypeScript']],
                        ['label' => 'Soft Skills',      'color' => 'accent',  'skills' => ['Leadership', 'Communication', 'Problem Solving']],
                        ['label' => 'Languages',        'color' => 'green',   'skills' => ['English (Fluent)', 'French (Native)']],
                    ];
                    foreach ($skill_cats as $i => $cat): ?>
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-[9px] font-bold text-<?= $cat['color'] === 'green' ? 'green-600' : $cat['color'] ?> uppercase tracking-[0.2em]"><?= $cat['label'] ?></p>
                        </div>
                        <div class="flex flex-wrap gap-2 p-3 bg-surface-low rounded-xl border border-outline-variant/20 min-h-[50px]" id="skills-<?= $i ?>">
                            <?php foreach ($cat['skills'] as $sk): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-<?= $cat['color']==='green'?'green-200':'outline-variant/30' ?> text-[9px] font-bold uppercase tracking-widest text-primary cursor-pointer group hover:border-red-200 transition-all" onclick="this.remove()">
                                <?= $sk ?> <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors text-xs">×</span>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex gap-2 mt-2">
                            <input type="text" placeholder="Add <?= strtolower($cat['label']) ?>..." class="flex-1 px-4 py-2.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none text-sm font-medium skill-inpt-<?= $i ?>">
                            <button onclick="addSkillCat('skills-<?= $i ?>','.skill-inpt-<?= $i ?>')" class="btn-secondary py-2.5 px-4 text-xs">Add</button>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <p class="text-[9px] text-on-surface-variant/40 font-medium italic mt-2">💡 Tip: Adding more skills increases your compatibility score with more openings.</p>
                </div>

                <!-- Education -->
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex justify-between items-center mb-7">
                        <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6-3.3M12 14v7"></path></svg>
                            Education
                        </h2>
                        <button class="text-[9px] font-bold text-primary hover:text-accent uppercase tracking-widest transition-colors">+ Add</button>
                    </div>
                    <div class="space-y-8">
                        <div class="relative pl-7 border-l-2 border-primary/20">
                            <div class="absolute -left-2 top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-primary/5"></div>
                            <h3 class="font-bold text-primary mb-0.5">Master of Computer Science</h3>
                            <p class="text-sm font-semibold text-on-surface-variant/70 mb-1">University of Yaoundé I</p>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest">2018 — 2020</p>
                        </div>
                        <div class="relative pl-7 border-l-2 border-primary/20">
                            <div class="absolute -left-2 top-1 w-4 h-4 rounded-full bg-primary/40 ring-4 ring-primary/5"></div>
                            <h3 class="font-bold text-primary mb-0.5">Bachelor in Software Engineering</h3>
                            <p class="text-sm font-semibold text-on-surface-variant/70 mb-1">ICT University, Cameroon</p>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest">2014 — 2017</p>
                        </div>
                    </div>
                </div>

                <!-- Experience -->
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex justify-between items-center mb-7">
                        <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Professional Experience
                        </h2>
                        <button class="text-[9px] font-bold text-primary hover:text-accent uppercase tracking-widest transition-colors">+ Add Role</button>
                    </div>
                    <div class="space-y-8">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="font-bold text-primary">Senior Software Engineer</h3>
                                    <p class="text-sm font-semibold text-on-surface-variant/70">Digital Solutions SA, Douala</p>
                                    <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mt-1">Jan 2021 — Present</p>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-accent/15 text-accent text-[8px] font-bold uppercase tracking-widest">Current</span>
                            </div>
                            <p class="text-sm text-on-surface-variant leading-relaxed font-medium">Led architectural design of a pan-African fintech payment gateway, reducing latency by 40%. Managed a cross-functional team of 8 developers.</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button class="btn-secondary px-10 py-4">Cancel</button>
                    <button class="btn-primary px-14 py-4">Save Profile</button>
                </div>
            </div>

            <!-- Right Sidebar -->
            <aside class="space-y-6">
                <!-- CV Upload -->
                <div class="card p-7 border border-outline-variant/10 text-center">
                    <h3 class="font-display font-bold text-primary mb-6">CV / Resume</h3>
                    <div class="p-6 border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface-low hover:bg-white hover:border-primary transition-all cursor-pointer group mb-5">
                        <div class="w-12 h-12 rounded-full bg-primary/5 flex items-center justify-center text-primary/30 group-hover:bg-primary group-hover:text-white transition-all mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-primary mb-1">Upload CV</p>
                        <p class="text-[9px] text-on-surface-variant/40 font-medium uppercase tracking-wide">PDF, DOCX · Max 5MB</p>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-primary/5 border border-primary/10">
                        <div class="w-9 h-9 rounded-lg bg-primary text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg>
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <p class="text-xs font-bold text-primary truncate">Jean_Resume.pdf</p>
                            <p class="text-[8px] text-on-surface-variant/40 font-medium uppercase tracking-wide">2 days ago</p>
                        </div>
                    </div>
                </div>

                <!-- AI Score Breakdown -->
                <div class="card p-7 border border-outline-variant/10">
                    <h3 class="font-display font-bold text-primary mb-5 flex items-center gap-2">
                        🤖 <span>AI Score Breakdown</span>
                    </h3>
                    <div class="space-y-4">
                        <?php
                        $breakdown = [
                            ['label'=>'Technical Skills', 'score'=>95, 'color'=>'bg-green-500'],
                            ['label'=>'Experience',       'score'=>88, 'color'=>'bg-primary'],
                            ['label'=>'Education',        'score'=>80, 'color'=>'bg-primary-light'],
                            ['label'=>'Profile Complete', 'score'=>92, 'color'=>'bg-accent'],
                        ];
                        foreach ($breakdown as $b): ?>
                        <div>
                            <div class="flex justify-between text-[9px] font-bold text-primary/60 uppercase tracking-widest mb-1.5">
                                <span><?= $b['label'] ?></span><span><?= $b['score'] ?>%</span>
                            </div>
                            <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full <?= $b['color'] ?> rounded-full" style="width:<?= $b['score'] ?>%"></div></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-[9px] text-on-surface-variant/40 mt-5 font-medium leading-relaxed">Your score is recalculated every time you update skills or experience.</p>
                </div>

                <!-- Visibility -->
                <div class="card p-7 border border-outline-variant/10">
                    <h3 class="font-display font-bold text-primary mb-4">Profile Visibility</h3>
                    <div class="space-y-3">
                        <?php foreach ([['label'=>'Visible to Employers','on'=>true],['label'=>'Open to Internships','on'=>true],['label'=>'Actively Seeking','on'=>true]] as $t): ?>
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-primary"><?= $t['label'] ?></p>
                            <div class="w-11 h-6 <?= $t['on']?'bg-primary':'bg-outline-variant/30' ?> rounded-full relative cursor-pointer">
                                <div class="absolute <?= $t['on']?'right-1':'left-1' ?> top-1 w-4 h-4 bg-white rounded-full shadow-sm"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>

        <?php elseif ($view === 'settings'): ?>
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Account Settings</h1>
            <p class="text-on-surface-variant font-medium">Manage your identity, notifications, and account security.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="relative group">
                            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&q=80&w=200" class="w-24 h-24 rounded-3xl object-cover ring-8 ring-primary/5 group-hover:ring-primary/10 transition-all">
                            <button class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center border-4 border-white shadow-lg hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                        </div>
                        <div>
                            <h2 class="text-2xl font-display font-extrabold text-primary">Jean Tchakote</h2>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mt-1">Software Engineer · Douala, Cameroon</p>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Full Name</label><input type="text" value="Jean Tchakote" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Email</label><input type="email" value="jean.tchakote@email.cm" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Phone</label><input type="text" value="+237 670 000 000" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Location</label><input type="text" value="Douala, Cameroon" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                    </div>
                </div>

                <div class="card p-8 border border-outline-variant/10">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-7">Security</h2>
                    <div class="space-y-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Current Password</label><input type="password" value="••••••••••" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">New Password</label><input type="password" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Confirm</label><input type="password" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        </div>
                        <button class="btn-primary py-3 px-8">Update Password</button>
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="card p-7 border border-outline-variant/10">
                    <h3 class="font-display font-bold text-primary mb-5">Notifications</h3>
                    <div class="space-y-5">
                        <?php foreach ([['l'=>'New Job Matches','on'=>true],['l'=>'Status Updates','on'=>true],['l'=>'Newsletter','on'=>false],['l'=>'Internship Alerts','on'=>true]] as $t): ?>
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-primary"><?= $t['l'] ?></p>
                            <div class="w-11 h-6 <?= $t['on']?'bg-primary':'bg-outline-variant/30' ?> rounded-full relative cursor-pointer">
                                <div class="absolute <?= $t['on']?'right-1':'left-1' ?> top-1 w-4 h-4 bg-white rounded-full shadow-sm"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="p-7 rounded-3xl bg-red-50 border border-red-100 space-y-4">
                    <h3 class="text-sm font-bold text-red-700">Danger Zone</h3>
                    <p class="text-[9px] text-red-600/70 font-medium leading-relaxed">Permanently delete your account and all data.</p>
                    <button class="w-full py-3.5 rounded-xl border-2 border-red-200 text-red-700 font-bold text-sm bg-white hover:bg-red-700 hover:text-white transition-all">Delete Account</button>
                </div>
                <button class="w-full btn-primary py-4">Save Settings</button>
            </aside>
        </div>
        <?php endif; ?>

        </div>
    </main>
</div>

<script>
function addSkillCat(containerId, inputSelector) {
    const input = document.querySelector(inputSelector);
    const val = input.value.trim();
    if (!val) return;
    const tag = document.createElement('span');
    tag.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[9px] font-bold uppercase tracking-widest text-primary cursor-pointer group hover:border-red-200 transition-all';
    tag.innerHTML = val + '<span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors text-xs" onclick="this.parentElement.remove()">×</span>';
    document.getElementById(containerId).appendChild(tag);
    input.value = '';
}
document.querySelectorAll('input[class*="skill-inpt"]').forEach(el => {
    el.addEventListener('keydown', function(e) { if (e.key==='Enter') { e.preventDefault(); const id = this.className.match(/skill-inpt-(\d)/)?.[1]; if(id!==undefined) addSkillCat('skills-'+id,'.skill-inpt-'+id); }});
});
</script>

<?php include 'includes/footer.php'; ?>
