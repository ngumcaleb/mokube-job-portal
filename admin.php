<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
$allowed_views = ['dashboard', 'users', 'jobs', 'settings'];
if (!in_array($view, $allowed_views)) $view = 'dashboard';
include 'includes/header.php';
?>
<style>
.dashboard-layout{display:flex;height:100svh;overflow:hidden;}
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
            <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-0.5">Admin</span>
        </div>
        <label for="sidebar-toggle" class="p-2 -mr-2 text-primary cursor-pointer hover:text-accent transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </label>
    </div>

    <!-- ====== SIDEBAR ====== -->
    <input type="checkbox" id="sidebar-toggle" class="hidden peer">
    <label for="sidebar-toggle" class="fixed inset-0 bg-primary/20 backdrop-blur-sm z-30 md:hidden opacity-0 pointer-events-none peer-checked:opacity-100 peer-checked:pointer-events-auto transition-opacity"></label>

    <aside class="sidebar-panel glass border-r border-outline-variant/10 fixed md:static top-0 left-0 bottom-0 -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 peer-checked:translate-x-0">
        <div class="p-6 flex flex-col h-full">
            <!-- Logo -->
            <div class="mb-8 flex items-center justify-between">
                <a href="index.php" class="flex flex-col">
                    <span class="text-xl font-display font-extrabold text-primary tracking-tight leading-none">MOKUBE</span>
                    <span class="text-[9px] text-on-surface-variant font-medium tracking-widest uppercase opacity-60 mt-1">Admin Control</span>
                </a>
                <label for="sidebar-toggle" class="md:hidden p-2 text-primary cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </label>
            </div>

            <!-- Platform Summary tiles in sidebar -->
            <div class="mb-6 grid grid-cols-2 gap-2">
                <?php
                $tiles = [['v'=>'12.4k','l'=>'Users'],['v'=>'843','l'=>'Posts'],['v'=>'98%','l'=>'Uptime'],['v'=>'18','l'=>'Pending']];
                foreach ($tiles as $t): ?>
                <div class="bg-surface-low rounded-xl p-3 text-center border border-outline-variant/10">
                    <p class="text-lg font-display font-extrabold text-primary leading-none"><?= $t['v'] ?></p>
                    <p class="text-[8px] text-on-surface-variant/40 font-bold uppercase tracking-widest mt-0.5"><?= $t['l'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Nav -->
            <nav class="flex-1 space-y-1 overflow-y-auto">
                <?php
                $nav = [
                    ['view'=>'dashboard','label'=>'Overview',        'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['view'=>'users',    'label'=>'User Management',  'icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['view'=>'jobs',     'label'=>'Job & Internship', 'icon'=>'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['view'=>'settings', 'label'=>'System Settings',  'icon'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ];
                foreach ($nav as $item): $active = $view === $item['view']; ?>
                <a href="admin.php?view=<?= $item['view'] ?>" class="nav-link <?= $active ? 'active' : '' ?> text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"></path></svg>
                    <?= $item['label'] ?>
                </a>
                <?php endforeach; ?>

                <div class="pt-5 mt-4 border-t border-outline-variant/10">
                    <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-3 px-4">General</p>
                    <a href="index.php" class="nav-link text-sm flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Public Site
                    </a>
                    <a href="login.php" class="nav-link text-sm text-red-500 hover:bg-red-50 hover:text-red-600 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </nav>

            <!-- Admin Profile Chip -->
            <div class="mt-4 pt-4 border-t border-outline-variant/10">
                <div class="bg-surface-low rounded-2xl p-4 flex items-center gap-3 border border-outline-variant/30 hover:bg-white cursor-pointer group transition-all">
                    <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?auto=format&fit=crop&q=80&w=100" class="w-9 h-9 rounded-xl object-cover ring-2 ring-primary/5 shrink-0">
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-primary truncate">System Admin</p>
                        <p class="text-[9px] text-on-surface-variant/60 font-medium uppercase tracking-tighter">MOKUBE Ops</p>
                    </div>
                    <div class="ml-auto w-2 h-2 rounded-full bg-green-500 shrink-0"></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN ====== -->
    <main class="main-panel bg-surface">
        <div class="px-6 md:px-10 lg:px-14 xl:px-20 py-10">

        <?php if ($view === 'dashboard'): ?>
        <!-- ==================== OVERVIEW ==================== -->
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 gap-5">
            <div>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Admin Overview</h1>
                <p class="text-on-surface-variant font-medium">Monitor the MOKUBE jobs & internships platform in real time.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="btn-secondary flex items-center gap-2 py-3 px-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export CSV
                </button>
                <button class="btn-primary flex items-center gap-2 py-3 px-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Refresh
                </button>
            </div>
        </header>

        <!-- KPI Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            <?php
            $kpis = [
                ['v'=>'12,482', 'l'=>'Total Users',      'trend'=>'+12%',  'icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'up'=>true],
                ['v'=>'843',    'l'=>'Active Listings',  'trend'=>'+4%',   'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'up'=>true],
                ['v'=>'187',    'l'=>'Internships',      'trend'=>'+22%',  'icon'=>'M12 14l9-5-9-5-9 5 9 5zm0 0l6-3.3M12 14v7', 'up'=>true],
                ['v'=>'18',     'l'=>'Pending Reviews',  'trend'=>'Action','icon'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'up'=>false],
            ];
            foreach ($kpis as $k): ?>
            <div class="card p-6 group hover:-translate-y-1 transition-all bg-white">
                <div class="flex justify-between items-start mb-5">
                    <div class="w-11 h-11 rounded-xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $k['icon'] ?>"></path></svg>
                    </div>
                    <span class="text-[9px] font-bold px-2.5 py-1 rounded-lg <?= $k['up'] ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' ?> uppercase tracking-widest"><?= $k['trend'] ?></span>
                </div>
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-2"><?= $k['l'] ?></p>
                <p class="text-3xl font-display font-extrabold text-primary"><?= $k['v'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Body Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

            <!-- Recent Users Table -->
            <div class="xl:col-span-2 bg-white rounded-3xl border border-outline-variant/20 overflow-hidden">
                <div class="flex justify-between items-center px-8 py-6 border-b border-outline-variant/10">
                    <h2 class="text-xl font-display font-bold text-primary">Recent Users</h2>
                    <a href="admin.php?view=users" class="text-xs font-bold text-accent hover:underline uppercase tracking-widest">Manage All →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-surface-low">
                            <tr class="text-[9px] uppercase tracking-widest text-on-surface-variant/40 font-bold">
                                <th class="py-4 pl-8 text-left font-bold">User</th>
                                <th class="py-4 text-left font-bold">Role</th>
                                <th class="py-4 text-left font-bold">Status</th>
                                <th class="py-4 text-left font-bold pr-8">Since</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/10">
                            <?php
                            $users = [
                                ['name'=>'Ambe Njoh',    'email'=>'ambe@example.cm',   'role'=>'Candidate','status'=>'Verified','joined'=>'Jan 2024','init'=>'AN'],
                                ['name'=>'Sarah Kamga',  'email'=>'sarah.k@tech.cm',   'role'=>'Employer', 'status'=>'Pending', 'joined'=>'Feb 2024','avatar'=>'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=100'],
                                ['name'=>'Njike Clovis', 'email'=>'njike@fintech.cm',  'role'=>'Candidate','status'=>'Verified','joined'=>'Mar 2024','init'=>'NC'],
                                ['name'=>'Bih Agnes',    'email'=>'bih.agnes@gmail.cm','role'=>'Employer', 'status'=>'Flagged', 'joined'=>'Mar 2024','init'=>'BA'],
                            ];
                            foreach ($users as $u):
                                $sc = ['Verified'=>'bg-green-100 text-green-700','Pending'=>'bg-blue-100 text-blue-700','Flagged'=>'bg-red-100 text-red-700'][$u['status']];
                            ?>
                            <tr class="group hover:bg-surface-low/50 transition-colors">
                                <td class="py-4 pl-8">
                                    <div class="flex items-center gap-3">
                                        <?php if (isset($u['init'])): ?>
                                        <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold text-sm shrink-0"><?= $u['init'] ?></div>
                                        <?php else: ?>
                                        <img src="<?= $u['avatar'] ?>" class="w-10 h-10 rounded-xl object-cover shrink-0 grayscale group-hover:grayscale-0 transition-all">
                                        <?php endif; ?>
                                        <div class="min-w-0">
                                            <p class="font-bold text-primary text-sm truncate"><?= $u['name'] ?></p>
                                            <p class="text-[10px] text-on-surface-variant/50 font-medium truncate"><?= $u['email'] ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4"><span class="text-xs font-semibold text-primary/70"><?= $u['role'] ?></span></td>
                                <td class="py-4"><span class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase <?= $sc ?>"><?= $u['status'] ?></span></td>
                                <td class="py-4 pr-8"><span class="text-xs text-on-surface-variant/50 font-medium"><?= $u['joined'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right column -->
            <div class="space-y-6">
                <!-- Recent Listings -->
                <div class="bg-white rounded-3xl border border-outline-variant/20 overflow-hidden">
                    <div class="flex justify-between items-center px-6 py-5 border-b border-outline-variant/10">
                        <h2 class="text-lg font-display font-bold text-primary">Recent Listings</h2>
                        <a href="admin.php?view=jobs" class="text-xs font-bold text-accent hover:underline uppercase tracking-widest">All →</a>
                    </div>
                    <div class="p-4 space-y-3">
                        <?php
                        $recent_jobs = [
                            ['t'=>'React Developer',          'c'=>'MTN Cameroon',  'type'=>'Job',        'color'=>'border-primary'],
                            ['t'=>'Marketing Internship',     'c'=>'Orange CM',     'type'=>'Internship', 'color'=>'border-accent'],
                            ['t'=>'Agricultural Engineer',    'c'=>'AgroBiz',       'type'=>'Job',        'color'=>'border-primary'],
                        ];
                        foreach ($recent_jobs as $j): ?>
                        <div class="p-4 bg-surface-low rounded-xl border-l-4 <?= $j['color'] ?> flex justify-between items-center hover:bg-white hover:shadow-sm transition-all cursor-pointer">
                            <div>
                                <p class="text-sm font-bold text-primary"><?= $j['t'] ?></p>
                                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-tighter"><?= $j['c'] ?></p>
                            </div>
                            <span class="text-[8px] font-bold <?= $j['type']==='Internship'?'bg-accent/10 text-accent':'bg-primary/5 text-primary' ?> px-2 py-0.5 rounded uppercase tracking-widest"><?= $j['type'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- System Notice -->
                <div class="bg-primary p-6 rounded-3xl text-white relative overflow-hidden">
                    <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-white/5 rounded-full blur-3xl"></div>
                    <p class="text-[9px] text-accent font-bold uppercase tracking-widest mb-2">⚡ System Alert</p>
                    <p class="text-xs text-white/70 font-medium leading-relaxed">18 listings are awaiting your review before going live. Flagged users may need account actions.</p>
                    <a href="admin.php?view=jobs" class="mt-4 inline-block text-[9px] font-bold text-white bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg uppercase tracking-widest transition-all">Review Now →</a>
                </div>
            </div>
        </div>

        <?php elseif ($view === 'users'): ?>
        <!-- ==================== USER MANAGEMENT ==================== -->
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 gap-5">
            <div>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-2">User Management</h1>
                <p class="text-on-surface-variant font-medium">Monitor, verify, and manage all registered accounts.</p>
            </div>
            <div class="relative w-full lg:w-72 group">
                <input type="text" placeholder="Search users..." class="w-full pl-11 pr-4 py-3.5 rounded-2xl bg-white border border-outline-variant/30 focus:border-primary transition-all font-medium text-sm outline-none shadow-sm">
                <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/30 group-focus-within:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </header>

        <div class="flex gap-3 mb-8 flex-wrap">
            <?php foreach (['All Users', 'Candidates', 'Employers', 'Pending', 'Flagged'] as $i => $tab): ?>
            <button class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all <?= $i===0?'bg-primary text-white shadow-lg shadow-primary/20':'bg-white text-primary border border-outline-variant/30 hover:border-primary' ?>"><?= $tab ?></button>
            <?php endforeach; ?>
        </div>

        <div class="bg-white rounded-3xl border border-outline-variant/20 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-surface-low">
                        <tr class="text-[9px] uppercase tracking-widest text-on-surface-variant/40 font-bold border-b border-outline-variant/10">
                            <th class="py-5 pl-8 text-left font-bold">User</th>
                            <th class="py-5 text-left font-bold">Role</th>
                            <th class="py-5 text-left font-bold">AI Profile Score</th>
                            <th class="py-5 text-left font-bold">Status</th>
                            <th class="py-5 text-left font-bold">Joined</th>
                            <th class="py-5 text-center font-bold pr-8">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        <?php
                        $all_users = [
                            ['name'=>'Ambe Njoh',    'email'=>'ambe@example.cm',    'role'=>'Candidate','status'=>'Verified','joined'=>'Jan 2024','score'=>87, 'init'=>'AN'],
                            ['name'=>'Sarah Kamga',  'email'=>'sarah.k@tech.cm',    'role'=>'Employer', 'status'=>'Pending', 'joined'=>'Feb 2024','score'=>null,'avatar'=>'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=100'],
                            ['name'=>'Njike Clovis', 'email'=>'njike@fintech.cm',   'role'=>'Candidate','status'=>'Verified','joined'=>'Mar 2024','score'=>72, 'init'=>'NC'],
                            ['name'=>'Bih Agnes',    'email'=>'bih.agnes@gmail.cm', 'role'=>'Employer', 'status'=>'Flagged', 'joined'=>'Mar 2024','score'=>null,'init'=>'BA'],
                            ['name'=>'Roland Mbu',   'email'=>'roland.m@orange.cm', 'role'=>'Candidate','status'=>'Verified','joined'=>'Apr 2024','score'=>93, 'init'=>'RM'],
                        ];
                        foreach ($all_users as $u):
                            $sc = ['Verified'=>'bg-green-100 text-green-700','Pending'=>'bg-blue-100 text-blue-700','Flagged'=>'bg-red-100 text-red-700'][$u['status']];
                        ?>
                        <tr class="group hover:bg-surface-low/40 transition-colors">
                            <td class="py-5 pl-8">
                                <div class="flex items-center gap-4">
                                    <?php if (isset($u['init'])): ?>
                                    <div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold shrink-0"><?= $u['init'] ?></div>
                                    <?php else: ?>
                                    <img src="<?= $u['avatar'] ?>" class="w-11 h-11 rounded-xl object-cover shrink-0 grayscale group-hover:grayscale-0 transition-all">
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="font-bold text-primary text-sm"><?= $u['name'] ?></p>
                                        <p class="text-[10px] text-on-surface-variant/50 font-medium"><?= $u['email'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5"><span class="text-xs font-semibold text-primary/70"><?= $u['role'] ?></span></td>
                            <td class="py-5">
                                <?php if ($u['score']): ?>
                                <div class="flex items-center gap-2">
                                    <div class="w-20 h-1.5 bg-surface-low rounded-full overflow-hidden">
                                        <div class="h-full <?= $u['score']>=80?'bg-green-500':($u['score']>=60?'bg-accent':'bg-red-400') ?> rounded-full" style="width:<?= $u['score'] ?>%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-primary"><?= $u['score'] ?>%</span>
                                </div>
                                <?php else: ?>
                                <span class="text-[9px] text-on-surface-variant/30 font-medium">N/A (Employer)</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-5"><span class="px-3 py-1 rounded-full text-[9px] font-bold uppercase <?= $sc ?>"><?= $u['status'] ?></span></td>
                            <td class="py-5"><span class="text-xs text-on-surface-variant/50 font-medium"><?= $u['joined'] ?></span></td>
                            <td class="py-5 pr-8">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="p-2 rounded-lg hover:bg-primary/5 text-primary/30 hover:text-primary transition-colors" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    <button class="p-2 rounded-lg hover:bg-red-50 text-on-surface-variant/30 hover:text-red-500 transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9z" clip-rule="evenodd"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="flex items-center justify-between px-8 py-5 border-t border-outline-variant/10">
                <p class="text-xs font-medium text-on-surface-variant/50">Showing 5 of 12,482 users</p>
                <div class="flex gap-2">
                    <button class="w-9 h-9 rounded-xl bg-surface-low text-primary/30 hover:text-primary hover:bg-white transition-all flex items-center justify-center">←</button>
                    <button class="w-9 h-9 rounded-xl bg-primary text-white font-bold text-sm">1</button>
                    <button class="w-9 h-9 rounded-xl bg-surface-low text-primary font-bold text-sm hover:bg-white transition-all">2</button>
                    <button class="w-9 h-9 rounded-xl bg-surface-low text-primary/30 hover:text-primary hover:bg-white transition-all flex items-center justify-center">→</button>
                </div>
            </div>
        </div>

        <?php elseif ($view === 'jobs'): ?>
        <!-- ==================== LISTINGS ==================== -->
        <header class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 gap-5">
            <div>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Jobs & Internships</h1>
                <p class="text-on-surface-variant font-medium">Moderate, feature, and manage all platform postings.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="bg-primary/5 text-primary font-bold px-5 py-2.5 rounded-xl border border-primary/10 text-sm">656 Jobs</span>
                <span class="bg-accent/5 text-accent font-bold px-5 py-2.5 rounded-xl border border-accent/10 text-sm">187 Internships</span>
            </div>
        </header>

        <div class="flex gap-3 mb-8 flex-wrap">
            <?php foreach (['All','Active','Internships','Jobs','Pending','Flagged','Expired'] as $i => $tab): ?>
            <button class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all <?= $i===0?'bg-primary text-white shadow-lg shadow-primary/20':'bg-white text-primary border border-outline-variant/30 hover:border-primary' ?>"><?= $tab ?></button>
            <?php endforeach; ?>
        </div>

        <div class="space-y-5">
            <?php
            $all_jobs = [
                ['t'=>'Senior Full-Stack Engineer',   'c'=>'Elevate Tech',   'loc'=>'Douala',  'apps'=>124,'type'=>'Job',        'status'=>'Active', 'featured'=>true],
                ['t'=>'Marketing Internship',         'c'=>'MTN Cameroon',   'loc'=>'Yaoundé', 'apps'=>56, 'type'=>'Internship', 'status'=>'Active', 'featured'=>false],
                ['t'=>'HR Specialist',                'c'=>'Fintech Hub',    'loc'=>'Remote',  'apps'=>89, 'type'=>'Job',        'status'=>'Pending','featured'=>false],
                ['t'=>'Network Security Architect',   'c'=>'Orange CM',      'loc'=>'Douala',  'apps'=>31, 'type'=>'Job',        'status'=>'Flagged','featured'=>false],
                ['t'=>'Data Science Internship',      'c'=>'AgroBiz Ltd',    'loc'=>'Buea',    'apps'=>12, 'type'=>'Internship', 'status'=>'Active', 'featured'=>false],
            ];
            foreach ($all_jobs as $job):
                $sc = ['Active'=>'bg-green-100 text-green-700','Pending'=>'bg-blue-100 text-blue-700','Flagged'=>'bg-red-100 text-red-700','Expired'=>'bg-surface-low text-on-surface-variant/40'][$job['status']];
            ?>
            <div class="card p-5 md:p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5 group bg-white hover:-translate-y-0.5 transition-all hover:shadow-lg">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h3 class="font-display font-extrabold text-primary"><?= $job['t'] ?></h3>
                        <?php if ($job['featured']): ?><span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase bg-accent text-white">Featured</span><?php endif; ?>
                        <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded <?= $job['type']==='Internship'?'bg-accent/10 text-accent':'bg-primary/5 text-primary' ?>"><?= $job['type'] ?></span>
                    </div>
                    <p class="text-xs text-on-surface-variant/50 font-semibold uppercase tracking-widest"><?= $job['c'] ?> · <?= $job['loc'] ?></p>
                </div>
                <div class="flex items-center gap-5 shrink-0">
                    <div class="text-center">
                        <p class="text-2xl font-display font-extrabold text-primary leading-none"><?= $job['apps'] ?></p>
                        <p class="text-[8px] text-on-surface-variant/40 uppercase tracking-widest">Applicants</p>
                    </div>
                    <span class="px-3 py-1.5 rounded-full text-[9px] font-bold uppercase <?= $sc ?>"><?= $job['status'] ?></span>
                    <div class="flex gap-2">
                        <button class="p-2.5 rounded-xl bg-surface-low hover:bg-primary/5 text-on-surface-variant/30 hover:text-primary transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                        <button class="p-2.5 rounded-xl bg-red-50 hover:bg-red-500 text-red-400 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9z" clip-rule="evenodd"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($view === 'settings'): ?>
        <!-- ==================== SETTINGS ==================== -->
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">System Settings</h1>
            <p class="text-on-surface-variant font-medium">Manage admin identity, platform preferences, and API configuration.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <!-- Admin Identity -->
                <div class="card p-8 border border-outline-variant/10 bg-white">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="relative group">
                            <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?auto=format&fit=crop&q=80&w=200" class="w-24 h-24 rounded-3xl object-cover ring-8 ring-primary/5 group-hover:ring-primary/10 transition-all">
                            <button class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center border-4 border-white shadow-lg hover:scale-110 transition-transform">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                        </div>
                        <div>
                            <h2 class="text-2xl font-display font-extrabold text-primary">System Admin</h2>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mt-1">MOKUBE Global Operations</p>
                            <span class="mt-1 inline-flex items-center gap-1 text-[9px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded">● Online</span>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Admin Name</label><input type="text" value="Alexander Sterling" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Email</label><input type="email" value="a.sterling@mokube.io" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                    </div>
                </div>

                <!-- Security -->
                <div class="card p-8 border border-outline-variant/10 bg-white">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-7">Security & Access</h2>
                    <div class="space-y-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Current Password</label><input type="password" value="••••••••••••" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">New Password</label><input type="password" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Confirm</label><input type="password" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        </div>
                        <button class="btn-primary py-3 px-8">Update Password</button>
                    </div>
                </div>
            </div>

            <!-- Right -->
            <aside class="space-y-6">
                <!-- Platform Prefs -->
                <div class="card p-7 border border-outline-variant/10 bg-white">
                    <h3 class="font-display font-bold text-primary mb-6">System Preferences</h3>
                    <div class="space-y-5">
                        <?php
                        $prefs = [
                            ['l'=>'Email Alerts',        'd'=>'Notify on new listings',    'on'=>true],
                            ['l'=>'AI Matching Engine',  'd'=>'Enable skill-job matching',  'on'=>true],
                            ['l'=>'Internship Module',   'd'=>'Allow internship postings',  'on'=>true],
                            ['l'=>'Developer API',       'd'=>'Expose public job feed API', 'on'=>false],
                        ];
                        foreach ($prefs as $p): ?>
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-primary mb-0.5"><?= $p['l'] ?></p>
                                <p class="text-[9px] text-on-surface-variant/40 font-medium"><?= $p['d'] ?></p>
                            </div>
                            <div class="w-11 h-6 <?= $p['on']?'bg-primary':'bg-outline-variant/30' ?> rounded-full relative cursor-pointer shrink-0">
                                <div class="absolute <?= $p['on']?'right-1':'left-1' ?> top-1 w-4 h-4 bg-white rounded-full shadow-sm"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="pt-4 border-t border-outline-variant/10">
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-3">Platform Language</p>
                            <div class="flex gap-2">
                                <span class="flex-1 text-center py-2 rounded-lg bg-primary text-white text-[9px] font-bold uppercase tracking-widest cursor-pointer">English</span>
                                <span class="flex-1 text-center py-2 rounded-lg bg-surface-low text-on-surface-variant/60 text-[9px] font-bold uppercase tracking-widest cursor-pointer hover:bg-white transition-all">Français</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-7 rounded-3xl bg-red-50 border border-red-100 space-y-4">
                    <h3 class="text-sm font-bold text-red-700">Danger Zone</h3>
                    <p class="text-[9px] text-red-600/70 font-medium leading-relaxed">Sensitive system-level operations. Proceed with caution.</p>
                    <button class="w-full py-3.5 rounded-xl border-2 border-red-100 text-red-700 font-bold text-sm bg-white hover:bg-red-700 hover:text-white transition-all">Purge System Cache</button>
                </div>

                <button class="w-full btn-primary py-4 text-base">Save All Settings</button>
            </aside>
        </div>
        <?php endif; ?>

        </div><!-- end inner padding -->
    </main>

</div>

<?php include 'includes/footer.php'; ?>
