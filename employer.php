<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

redirectIfNotLoggedIn();
redirectIfWrongRole(['employer']);

$userId = $_SESSION['user_id'];
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
$allowed_views = ['dashboard', 'post-job', 'edit-job', 'applicants', 'settings'];
if (!in_array($view, $allowed_views)) $view = 'dashboard';

// --- DATA LAYER: Fetch Employer Profile ---
// ... (rest of data layer)
// (Note: I'll actually just provide the full block to avoid confusion)
$profileQuery = "SELECT * FROM profiles_employer WHERE user_id = $userId";
$res = $conn->query($profileQuery);
if ($res->num_rows === 0) {
    $conn->query("INSERT INTO profiles_employer (user_id, company_name) SELECT id, name FROM users WHERE id = $userId");
    $res = $conn->query($profileQuery);
}
$employerProfile = $res->fetch_assoc();

// Branding Helpers
$logo = !empty($employerProfile['company_logo_path']) ? $employerProfile['company_logo_path'] : '';
$avatarLabel = strtoupper(substr($employerProfile['company_name'], 0, 2));

// --- POST HANDLERS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'post_job' || $action === 'update_job') {
        $title = $conn->real_escape_string($_POST['title']);
        $type = $conn->real_escape_string($_POST['type']);
        $cat = $conn->real_escape_string($_POST['category']);
        $loc = $conn->real_escape_string($_POST['location']);
        $sal = $conn->real_escape_string($_POST['salary']);
        $dur = $conn->real_escape_string($_POST['duration']);
        $dl = $conn->real_escape_string($_POST['deadline']);
        $desc = $conn->real_escape_string($_POST['description']);
        $req = $conn->real_escape_string($_POST['requirements']);

        if ($action === 'post_job') {
            $conn->query("INSERT INTO jobs (employer_id, title, type, category, location, salary_range, duration, deadline, description, requirements, status) 
                          VALUES ($userId, '$title', '$type', '$cat', '$loc', '$sal', '$dur', '$dl', '$desc', '$req', 'Active')");
            $jobId = $conn->insert_id;
            $success = "Opening published successfully!";
        } else {
            $jobId = (int)$_POST['job_id'];
            $conn->query("UPDATE jobs SET title='$title', type='$type', category='$cat', location='$loc', salary_range='$sal', duration='$dur', deadline='$dl', description='$desc', requirements='$req' 
                          WHERE id=$jobId AND employer_id=$userId");
            // Clear old skills
            $conn->query("DELETE FROM job_skills WHERE job_id=$jobId");
            $success = "Opening updated successfully!";
        }

        // Skills Sync
        if (!empty($_POST['skills'])) {
            foreach ($_POST['skills'] as $skillName) {
                $skillName = trim($conn->real_escape_string($skillName));
                $conn->query("INSERT IGNORE INTO skills (name) VALUES ('$skillName')");
                $skId = $conn->query("SELECT id FROM skills WHERE name = '$skillName'")->fetch_row()[0];
                $conn->query("INSERT INTO job_skills (job_id, skill_id) VALUES ($jobId, $skId)");
            }
        }
    }

    if ($action === 'delete_job') {
        $jobId = (int)$_POST['job_id'];
        $conn->query("DELETE FROM jobs WHERE id=$jobId AND employer_id=$userId");
        $success = "Opening deleted successfully!";
    }

    if ($action === 'update_company') {
        // ... (existing update_company logic)
        $name = $conn->real_escape_string($_POST['company_name']);
        $ind = $conn->real_escape_string($_POST['industry']);
        $loc = $conn->real_escape_string($_POST['location']);
        $web = $conn->real_escape_string($_POST['website']);
        $desc = $conn->real_escape_string($_POST['description']);

        $conn->query("UPDATE profiles_employer SET company_name='$name', company_industry='$ind', location='$loc', company_website='$web', company_description='$desc' WHERE user_id=$userId");
        $success = "Company profile updated!";
        $employerProfile = $conn->query($profileQuery)->fetch_assoc();
    }
    // ... rest of handlers

    if ($action === 'update_logo' && !empty($_FILES['logo']['name'])) {
        $targetDir = "uploads/logos/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileExt = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $fileName = "logo_" . $userId . "_" . time() . "." . $fileExt;
        $targetPath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            // Delete old logo
            if ($logo && file_exists($logo)) unlink($logo);
            
            $conn->query("UPDATE profiles_employer SET company_logo_path='$targetPath' WHERE user_id=$userId");
            $success = "Logo updated!";
            $logo = $targetPath;
        }
    }

    if ($action === 'update_app_status') {
        $appId = (int)$_POST['app_id'];
        $status = $conn->real_escape_string($_POST['status']);
        $conn->query("UPDATE applications SET status='$status' WHERE id=$appId");
        $success = "Application status updated!";
    }
}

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
                    <a href="logout.php" class="nav-link text-red-500 hover:bg-red-50 hover:text-red-600 flex items-center gap-3 text-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </nav>

            <div class="mt-4 pt-4 border-t border-outline-variant/10">
                <div class="bg-surface-low rounded-2xl p-4 flex items-center gap-3 border border-outline-variant/30 hover:bg-white cursor-pointer group transition-all">
                    <?php if($logo): ?>
                    <img src="<?= $logo ?>" class="w-9 h-9 rounded-xl object-cover shrink-0">
                    <?php else: ?>
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold text-sm shrink-0"><?= $avatarLabel ?></div>
                    <?php endif; ?>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-primary truncate"><?= htmlspecialchars($employerProfile['company_name']) ?></p>
                        <p class="text-[9px] text-on-surface-variant/60 font-medium uppercase tracking-tighter"><?= htmlspecialchars($employerProfile['company_industry'] ?? 'Hub Manager') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN CONTENT ====== -->
    <main class="main-panel bg-surface">
        <div class="px-6 md:px-10 lg:px-14 xl:px-20 py-10">
            <?php if (isset($success)): ?>
            <div class="mb-8 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-500">
                <svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="text-xs font-bold uppercase tracking-widest text-green-700"><?= $success ?></span>
            </div>
            <?php endif; ?>

        <?php if ($view === 'dashboard'): 
            // Fetch Stats
            $activeJobs = $conn->query("SELECT COUNT(*) FROM jobs WHERE employer_id = $userId AND status = 'Active'")->fetch_row()[0];
            $totalApps  = $conn->query("SELECT COUNT(*) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = $userId")->fetch_row()[0];
            $avgMatch   = $conn->query("SELECT AVG(match_score) FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = $userId")->fetch_row()[0] ?? 0;
        ?>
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
            <div class="card p-6 group hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-4">Active Posts</p>
                <p class="text-4xl font-display font-extrabold text-primary leading-none mb-2"><?= $activeJobs ?></p>
                <p class="text-xs font-bold text-primary/60">Live listings</p>
            </div>
            <div class="card p-6 group hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-4">Total Applicants</p>
                <p class="text-4xl font-display font-extrabold text-primary leading-none mb-2"><?= $totalApps ?></p>
                <p class="text-xs font-bold text-accent/60">Across all roles</p>
            </div>
            <div class="card p-6 group hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-4">Match Rate</p>
                <p class="text-4xl font-display font-extrabold text-primary leading-none mb-2"><?= round($avgMatch) ?>%</p>
                <p class="text-xs font-bold text-primary/60">Avg. AI score</p>
            </div>
            <div class="card p-6 group hover:-translate-y-1 transition-all">
                <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mb-4">Account Status</p>
                <p class="text-4xl font-display font-extrabold text-primary leading-none mb-2">Free</p>
                <p class="text-xs font-bold text-accent/60">Standard access</p>
            </div>
        </div>

        <div>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-display font-extrabold text-primary">Recent Postings</h2>
                <a href="employer.php?view=post-job" class="text-sm font-bold text-accent hover:underline">+ New Post</a>
            </div>
            <div class="space-y-5">
                <?php
                $sq = $conn->query("SELECT * FROM jobs WHERE employer_id = $userId ORDER BY created_at DESC LIMIT 5");
                while ($job = $sq->fetch_assoc()):
                    $appCount = $conn->query("SELECT COUNT(*) FROM applications WHERE job_id = {$job['id']}")->fetch_row()[0];
                ?>
                <div class="card p-6 flex flex-col sm:flex-row items-start sm:items-center gap-6 group hover:border-primary/20 bg-white transition-all hover:shadow-lg hover:-translate-y-0.5">
                    <div class="w-12 h-12 rounded-xl bg-primary/5 flex items-center justify-center text-primary font-bold text-sm shrink-0 group-hover:bg-primary group-hover:text-white transition-all"><?= strtoupper(substr($job['title'],0,2)) ?></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <h3 class="font-display font-extrabold text-primary truncate"><?= htmlspecialchars($job['title']) ?></h3>
                            <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded <?= $job['type']==='Internship' ? 'bg-accent/10 text-accent' : 'bg-primary/5 text-primary' ?>"><?= $job['type'] ?></span>
                        </div>
                        <p class="text-[10px] font-bold text-on-surface-variant/40 uppercase tracking-widest"><?= htmlspecialchars($job['location']) ?></p>
                    </div>
                    <div class="text-center shrink-0">
                        <p class="text-2xl font-extrabold text-primary leading-none"><?= $appCount ?></p>
                        <p class="text-[9px] text-on-surface-variant/40 uppercase tracking-widest">Applicants</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="employer.php?view=edit-job&job_id=<?= $job['id'] ?>" class="p-2 rounded-lg bg-surface-low text-primary/40 hover:text-primary transition-all" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form method="POST" onsubmit="return confirm('Archive this posting permanently?');" class="inline">
                            <input type="hidden" name="action" value="delete_job">
                            <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                            <button type="submit" class="p-2 rounded-lg bg-surface-low text-red-300 hover:text-red-500 transition-all" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                    <?php if ($job['status']==='Active'): ?>
                    <a href="employer.php?view=applicants&job_id=<?= $job['id'] ?>" class="btn-secondary text-[10px] font-bold py-2 px-5 shrink-0">Pool</a>
                    <?php else: ?>
                    <span class="text-[10px] font-bold text-on-surface-variant/30 uppercase tracking-widest border border-outline-variant/20 px-5 py-2 rounded-xl"><?= $job['status'] ?></span>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
                <?php if ($sq->num_rows === 0): ?>
                    <div class="text-center py-12 card bg-surface-low/30 border-dashed">
                        <p class="text-sm font-medium text-on-surface-variant/40 mb-4">No job postings found yet.</p>
                        <a href="employer.php?view=post-job" class="btn-primary inline-flex py-3 px-8 text-xs">Create your first post</a>
                    </div>
                <?php endif; ?>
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

        <form method="POST" action="employer.php?view=post-job" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <input type="hidden" name="action" value="post_job">
            <input type="hidden" name="type" id="job-type-input" value="Full-time">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">01</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Core Details</h2>
                    </div>
                    <div class="mb-8">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 mb-3 block">Opening Type</label>
                        <div class="flex gap-3">
                            <button type="button" onclick="setType('Full-time', 'job')" id="btn-job" class="flex-1 py-3 rounded-xl border-2 border-primary bg-primary/5 text-primary font-bold text-sm transition-all">💼 Full-time Job</button>
                            <button type="button" onclick="setType('Internship', 'internship')" id="btn-internship" class="flex-1 py-3 rounded-xl border-2 border-outline-variant/30 text-on-surface-variant/60 font-bold text-sm transition-all hover:border-accent hover:text-accent">🎓 Internship</button>
                            <button type="button" onclick="setType('Contract', 'contract')" id="btn-contract" class="flex-1 py-3 rounded-xl border-2 border-outline-variant/30 text-on-surface-variant/60 font-bold text-sm transition-all hover:border-primary/40 hover:text-primary">📋 Contract</button>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Job / Role Title</label>
                            <input type="text" name="title" required placeholder="e.g. Senior Software Architect" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Category</label>
                            <select name="category" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium appearance-none">
                                <option>Software & Engineering</option>
                                <option>Marketing & Creative</option>
                                <option>Finance & Banking</option>
                                <option>Human Resources</option>
                                <option>Data Science & AI</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Location</label>
                            <input type="text" name="location" placeholder="Douala, Cameroon" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Salary / Stipend</label>
                            <input type="text" name="salary" placeholder="FCFA 500k – 800k / month" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Duration (Internships)</label>
                            <input type="text" name="duration" placeholder="e.g. 3 months, 6 months" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Deadline</label>
                            <input type="date" name="deadline" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium">
                        </div>
                    </div>
                </div>

                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">02</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Description & Requirements</h2>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Role Description</label>
                            <textarea name="description" rows="5" placeholder="Describe the role, mission, and impact..." class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none"></textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Key Requirements</label>
                            <textarea name="requirements" rows="4" placeholder="5+ years experience in React... strong communication..." class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none"></textarea>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Required Skills <span class="text-accent">(used for AI matching)</span></label>
                            <div class="flex flex-wrap gap-2 p-4 bg-surface-low rounded-xl border border-outline-variant/30 min-h-[60px]" id="skill-tags">
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="skill-input" placeholder="Add a required skill..." class="flex-1 px-4 py-3 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-sm">
                                <button type="button" onclick="addSkill()" class="btn-secondary py-3 px-5 text-sm">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="button" class="btn-secondary px-10 py-4 opacity-50 cursor-not-allowed">Save Draft</button>
                    <button type="submit" class="btn-primary px-14 py-4 text-base">Publish Opening</button>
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
                        <div class="flex justify-between text-xs font-bold text-primary/60"><span>Tech Skills Alignment</span><span class="text-green-600">Primary Weight</span></div>
                        <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full bg-green-500 rounded-full" style="width:100%"></div></div>
                        <div class="flex justify-between text-xs font-bold text-primary/60"><span>Soft Skills & Bio</span><span class="text-accent">Boost Weight</span></div>
                        <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full bg-accent rounded-full" style="width:25%"></div></div>
                    </div>
                </div>
            </aside>
        </form>

        </script>

        <?php elseif ($view === 'edit-job'): 
            $jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
            $jobQuery = $conn->query("SELECT * FROM jobs WHERE id=$jobId AND employer_id=$userId");
            if ($jobQuery->num_rows === 0) {
                echo "<script>window.location='employer.php';</script>";
                exit;
            }
            $job = $jobQuery->fetch_assoc();
            
            // Skills for pre-filling
            $currentSkills = [];
            $skRes = $conn->query("SELECT s.name FROM job_skills js JOIN skills s ON js.skill_id = s.id WHERE js.job_id = $jobId");
            while($s = $skRes->fetch_assoc()) $currentSkills[] = $s['name'];
        ?>
        <header class="mb-10">
            <nav class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest mb-4">
                <a href="employer.php" class="hover:text-primary">Dashboard</a> <span class="mx-2">›</span> <span class="text-primary">Edit Opening</span>
            </nav>
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Refine Opening</h1>
            <p class="text-on-surface-variant font-medium">Update requirements or listing details for your active requisition.</p>
        </header>

        <form method="POST" action="employer.php?view=dashboard" class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <input type="hidden" name="action" value="update_job">
            <input type="hidden" name="job_id" value="<?= $jobId ?>">
            <input type="hidden" name="type" id="job-type-input" value="<?= $job['type'] ?>">
            
            <div class="lg:col-span-2 space-y-8">
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">01</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Core Details</h2>
                    </div>
                    <div class="mb-8">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 mb-3 block">Opening Type</label>
                        <div class="flex gap-3">
                            <?php $types = ['Full-time'=>'job', 'Internship'=>'internship', 'Contract'=>'contract']; 
                            foreach($types as $label => $id): $isAct = ($job['type'] === $label); ?>
                            <button type="button" onclick="setType('<?= $label ?>', '<?= $id ?>')" id="btn-<?= $id ?>" class="flex-1 py-3 rounded-xl border-2 transition-all font-bold text-sm <?= $isAct ? 'border-primary bg-primary/5 text-primary' : 'border-outline-variant/30 text-on-surface-variant/60 hover:border-accent hover:text-accent' ?>">
                                <?= $label === 'Full-time' ? '💼' : ($label === 'Internship' ? '🎓' : '📋') ?> <?= $label ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Job / Role Title</label>
                            <input type="text" name="title" required value="<?= htmlspecialchars($job['title']) ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-primary">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Category</label>
                            <select name="category" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium appearance-none text-primary">
                                <?php $cats = ['Software & Engineering', 'Marketing & Creative', 'Finance & Banking', 'Human Resources', 'Data Science & AI']; 
                                foreach($cats as $c): ?>
                                <option <?= ($job['category'] === $c) ? 'selected' : '' ?>><?= $c ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Location</label>
                            <input type="text" name="location" value="<?= htmlspecialchars($job['location']) ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-primary">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Salary / Stipend</label>
                            <input type="text" name="salary" value="<?= htmlspecialchars($job['salary_range']) ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-primary">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Duration</label>
                            <input type="text" name="duration" value="<?= htmlspecialchars($job['duration']) ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-primary">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Deadline</label>
                            <input type="date" name="deadline" value="<?= $job['deadline'] ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-primary">
                        </div>
                    </div>
                </div>

                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex items-center gap-3 mb-7">
                        <div class="w-7 h-7 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-xs">02</div>
                        <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest">Description & Requirements</h2>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Role Description</label>
                            <textarea name="description" rows="5" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none text-primary"><?= htmlspecialchars($job['description']) ?></textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Key Requirements</label>
                            <textarea name="requirements" rows="4" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium resize-none text-primary"><?= htmlspecialchars($job['requirements']) ?></textarea>
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Required Skills <span class="text-accent">(used for AI matching)</span></label>
                            <div class="flex flex-wrap gap-2 p-4 bg-surface-low rounded-xl border border-outline-variant/30 min-h-[60px]" id="skill-tags">
                                <?php foreach($currentSkills as $cs): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[10px] font-bold uppercase text-primary tracking-widest group cursor-pointer hover:border-red-200" onclick="this.remove()">
                                    <?= htmlspecialchars($cs) ?> 
                                    <input type="hidden" name="skills[]" value="<?= htmlspecialchars($cs) ?>"> 
                                    <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors">×</span>
                                </span>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="skill-input" placeholder="Add a required skill..." class="flex-1 px-4 py-3 rounded-xl bg-surface-low border border-outline-variant/30 focus:border-primary transition-all outline-none font-medium text-sm">
                                <button type="button" onclick="addSkill()" class="btn-secondary py-3 px-5 text-sm">Add</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <a href="employer.php" class="btn-secondary px-10 py-4 flex items-center justify-center">Cancel</a>
                    <button type="submit" class="btn-primary px-14 py-4 text-base">Update Requisition</button>
                </div>
            </div>

            <aside class="space-y-6">
                <!-- AI Engine info etc. remains same -->
                <div class="card p-8 border border-primary/20 bg-gradient-to-br from-primary/5 to-accent/5">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-2xl">🤖</span>
                        <h3 class="font-display font-bold text-primary text-lg">AI Sync Active</h3>
                    </div>
                    <p class="text-sm text-on-surface-variant font-medium leading-relaxed">Updating skills will instantly recalculate match scores for all current applicants in the pool.</p>
                </div>
            </aside>
        </form>

        <!-- JS will be injected at bottom to be shared across views -->

        <?php elseif ($view === 'applicants'): 
            $filterJobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
            
            // Build Query
            $sql = "SELECT a.*, u.name, pc.professional_summary, pc.avatar_path, j.title as job_title 
                    FROM applications a 
                    JOIN users u ON a.seeker_id = u.id 
                    JOIN profiles_candidate pc ON u.id = pc.user_id 
                    JOIN jobs j ON a.job_id = j.id 
                    WHERE j.employer_id = $userId";
            
            if ($filterJobId > 0) $sql .= " AND a.job_id = $filterJobId";
            $sql .= " ORDER BY a.match_score DESC";
            
            $appsSq = $conn->query($sql);
            $count = $appsSq->num_rows;
        ?>
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
            <div>
                <nav class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest mb-3">
                    <a href="employer.php" class="hover:text-primary">Dashboard</a> <span class="mx-2">›</span> <span class="text-primary">Applicants</span>
                </nav>
                <h1 class="text-4xl font-display font-extrabold text-primary mb-1">Applicant Pool</h1>
                <p class="text-on-surface-variant font-medium">AI-ranked candidates based on skill compatibility.</p>
            </div>
            <div class="bg-primary/5 px-6 py-3 rounded-2xl flex items-center gap-3 border border-primary/10">
                <span class="text-2xl font-display font-extrabold text-primary"><?= $count ?></span>
                <span class="text-xs font-bold text-primary/60 uppercase tracking-widest">Candidates</span>
            </div>
        </header>

        <div class="flex gap-3 mb-8 flex-wrap">
            <a href="employer.php?view=applicants" class="px-5 py-2 rounded-xl text-sm font-bold transition-all <?= !$filterJobId ? 'bg-primary text-white' : 'bg-white text-primary border border-outline-variant/30' ?>">All Postings</a>
            <?php 
            $jobsList = $conn->query("SELECT id, title FROM jobs WHERE employer_id = $userId AND status = 'Active'");
            while($jl = $jobsList->fetch_assoc()): ?>
            <a href="employer.php?view=applicants&job_id=<?= $jl['id'] ?>" class="px-5 py-2 rounded-xl text-sm font-bold transition-all <?= $filterJobId == $jl['id'] ? 'bg-primary text-white' : 'bg-white text-primary border border-outline-variant/30' ?>"><?= htmlspecialchars($jl['title']) ?></a>
            <?php endwhile; ?>
        </div>

        <div class="space-y-5">
            <?php while ($app = $appsSq->fetch_assoc()): 
                $sc = $app['match_score'] >= 80 ? ['bg-green-100 text-green-700', 'Top Match'] : ($app['match_score'] >= 60 ? ['bg-accent/10 text-accent', 'Good Fit'] : ['bg-surface-low text-on-surface-variant/40', 'Partial Match']);
                $avatarPath = !empty($app['avatar_path']) ? $app['avatar_path'] : '';
            ?>
            <div class="card p-6 flex flex-col lg:flex-row items-center gap-6 group transition-all hover:shadow-xl hover:-translate-y-0.5 bg-white">
                <div class="relative shrink-0">
                    <?php if($avatarPath): ?>
                    <img src="<?= $avatarPath ?>" class="w-16 h-16 rounded-2xl object-cover">
                    <?php else: ?>
                    <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary font-bold text-xl"><?= strtoupper(substr($app['name'],0,1)) ?></div>
                    <?php endif; ?>
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white bg-green-500"></span>
                </div>
                <!-- AI Match Score -->
                <div class="flex flex-col items-center justify-center w-24 shrink-0">
                    <div class="relative w-16 h-16">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f4f3f8" stroke-width="3"/>
                            <circle cx="18" cy="18" r="15.9" fill="none" stroke="<?= $app['match_score']>=80?'#22c55e':($app['match_score']>=60?'#FF8C00':'#c3c6d1') ?>" stroke-width="3" stroke-dasharray="<?= $app['match_score'] ?>,100" stroke-linecap="round"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-sm font-black text-primary"><?= $app['match_score'] ?>%</span>
                    </div>
                    <span class="text-[9px] font-bold uppercase tracking-widest text-on-surface-variant/40 mt-1">Match</span>
                </div>
                <div class="flex-1 text-center lg:text-left">
                    <div class="flex flex-wrap items-center gap-2 mb-1 justify-center lg:justify-start">
                        <h2 class="text-xl font-display font-extrabold text-primary"><?= htmlspecialchars($app['name']) ?></h2>
                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-widest <?= $sc[0] ?>"><?= $sc[1] ?></span>
                    </div>
                    <p class="text-xs text-primary/60 font-bold uppercase tracking-widest mb-1">Applied for: <?= htmlspecialchars($app['job_title']) ?></p>
                    <p class="text-sm text-on-surface-variant font-medium mb-3 line-clamp-2"><?= htmlspecialchars($app['professional_summary'] ?? 'No summary provided.') ?></p>
                    <div class="flex flex-wrap gap-1.5 justify-center lg:justify-start">
                        <?php 
                        // Fetch some seeker skills for preview
                        $skSq = $conn->query("SELECT s.name FROM user_skills us JOIN skills s ON us.skill_id = s.id WHERE us.user_id = {$app['seeker_id']} LIMIT 3");
                        while($sk = $skSq->fetch_assoc()): ?>
                        <span class="px-3 py-1 rounded-lg bg-surface-low text-[9px] font-bold uppercase tracking-widest text-on-surface-variant/60 border border-outline-variant/10"><?= htmlspecialchars($sk['name']) ?></span>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="flex flex-col lg:flex-row items-center gap-3 shrink-0">
                    <?php if(!empty($app['submitted_cv_path'])): ?>
                    <a href="<?= $app['submitted_cv_path'] ?>" target="_blank" class="p-3 rounded-xl bg-primary/5 text-primary hover:bg-primary hover:text-white transition-all border border-primary/10" title="View CV">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <span class="lg:hidden ml-2 text-[10px] font-bold uppercase">View CV</span>
                    </a>
                    <?php endif; ?>
                    
                    <form method="POST" action="employer.php?view=applicants" class="flex items-center gap-3">
                        <input type="hidden" name="action" value="update_app_status">
                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                        <div class="flex gap-2">
                            <button name="status" value="Rejected" class="p-3 rounded-xl bg-red-50 text-red-400 hover:bg-red-500 hover:text-white transition-all border border-red-100" title="Reject">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <?php if($app['status'] !== 'Interviewing'): ?>
                            <button name="status" value="Interviewing" class="btn-primary flex items-center gap-2 py-3 px-5 text-sm whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Shortlist
                            </button>
                            <?php else: ?>
                            <span class="px-5 py-3 rounded-xl bg-green-50 text-green-600 text-xs font-bold uppercase tracking-widest border border-green-100 italic">Shortlisted</span>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
            <?php if ($appsSq->num_rows === 0): ?>
                <div class="text-center py-20 card border-dashed">
                    <p class="text-on-surface-variant/40 font-bold uppercase tracking-widest">No applications found</p>
                </div>
            <?php endif; ?>
        </div>

        <?php elseif ($view === 'settings'): ?>
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Company Settings</h1>
            <p class="text-on-surface-variant font-medium">Curate your brand's presence in the MOKUBE ecosystem.</p>
        </header>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-8">
                <form method="POST" action="employer.php?view=settings" class="card p-8 border border-outline-variant/10">
                    <input type="hidden" name="action" value="update_company">
                    <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest mb-7">Company Info</h2>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Company Name</label><input type="text" name="company_name" value="<?= htmlspecialchars($employerProfile['company_name']) ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Industry</label>
                            <select name="industry" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary appearance-none">
                                <?php $inds = ['Software Development', 'Creative Agency', 'Finance Hub', 'Construction', 'Healthcare', 'Education']; 
                                foreach($inds as $in): ?>
                                <option <?= ($employerProfile['company_industry'] === $in) ? 'selected' : '' ?>><?= $in ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Location</label><input type="text" name="location" value="<?= htmlspecialchars($employerProfile['location'] ?? 'Douala, Cameroon') ?>" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Website</label><input type="url" name="website" value="<?= htmlspecialchars($employerProfile['company_website'] ?? '') ?>" placeholder="https://..." class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="md:col-span-2 space-y-2"><label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Company Description</label><textarea name="description" rows="5" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary resize-none"><?= htmlspecialchars($employerProfile['company_description'] ?? '') ?></textarea></div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn-primary py-3 px-8">Save Company Info</button>
                    </div>
                </form>

                <div class="card p-8 border border-outline-variant/10">
                    <h2 class="text-lg font-display font-bold text-primary uppercase tracking-widest mb-7">Security</h2>
                    <div class="space-y-5 opacity-50 cursor-not-allowed">
                        <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Current Password</label><input type="password" disabled value="••••••••" class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">New Password</label><input type="password" disabled class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                            <div class="space-y-2"><label class="text-[10px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Confirm</label><input type="password" disabled class="w-full px-5 py-4 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        </div>
                        <button disabled class="btn-primary py-3 px-8 opacity-50">Update Password</button>
                    </div>
                </div>
            </div>
            <aside class="space-y-6">
                <form method="POST" action="employer.php?view=settings" enctype="multipart/form-data" class="card p-8 border border-outline-variant/10 text-center">
                    <input type="hidden" name="action" value="update_logo">
                    <h3 class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] mb-8 opacity-40">Company Logo</h3>
                    <div class="relative inline-block group mb-6">
                        <?php if($logo): ?>
                        <img src="<?= $logo ?>" class="w-28 h-28 rounded-3xl object-cover shadow-xl transition-all group-hover:scale-105">
                        <?php else: ?>
                        <div class="w-28 h-28 rounded-3xl bg-primary flex items-center justify-center shadow-xl transition-all group-hover:scale-105 text-white font-bold text-3xl"><?= $avatarLabel ?></div>
                        <?php endif; ?>
                        <label class="absolute -bottom-2 -right-2 w-9 h-9 rounded-full bg-primary text-white flex items-center justify-center border-4 border-white shadow-lg hover:scale-110 transition-transform cursor-pointer">
                            <input type="file" name="logo" class="hidden" onchange="this.form.submit()">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </label>
                    </div>
                    <p class="text-[9px] text-on-surface-variant/40 font-medium uppercase tracking-widest leading-relaxed mb-6">PNG, JPG or SVG<br>Min 400×400px</p>
                    <button type="button" onclick="this.previousElementSibling.previousElementSibling.querySelector('input').click()" class="w-full py-3 rounded-xl border border-outline-variant/30 text-[10px] font-bold text-primary uppercase tracking-widest hover:border-primary transition-all">Upload Logo</button>
                </form>
                <div class="card p-8 border border-outline-variant/10">
                    <h3 class="text-xs font-bold text-primary uppercase tracking-widest mb-3">Profile Completion</h3>
                    <?php
                    // Simple completion logic
                    $comp = 20;
                    if(!empty($employerProfile['company_description'])) $comp += 30;
                    if(!empty($employerProfile['company_logo_path'])) $comp += 30;
                    if(!empty($employerProfile['company_website'])) $comp += 20;
                    ?>
                    <div class="h-2 w-full bg-surface-low rounded-full overflow-hidden"><div class="h-full bg-accent rounded-full" style="width:<?= $comp ?>%"></div></div>
                    <p class="text-[9px] font-bold text-accent uppercase tracking-widest text-right mt-2"><?= $comp ?>% Complete</p>
                </div>
            </aside>
        </div>
        <?php endif; ?>

        <script>
        function setType(label, type) {
            document.getElementById('job-type-input').value = label;
            ['job', 'internship', 'contract'].forEach(id => {
                const btn = document.getElementById('btn-' + id);
                if (!btn) return;
                if (id === type) {
                    btn.classList.add('border-primary', 'bg-primary/5', 'text-primary');
                    btn.classList.remove('border-outline-variant/30', 'text-on-surface-variant/60');
                } else {
                    btn.classList.remove('border-primary', 'bg-primary/5', 'text-primary');
                    btn.classList.add('border-outline-variant/30', 'text-on-surface-variant/60');
                }
            });
        }

        function addSkill() {
            const input = document.getElementById('skill-input');
            const container = document.getElementById('skill-tags');
            if (!input || !container) return;
            const val = input.value.trim();
            if (val) {
                const tag = document.createElement('span');
                tag.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[10px] font-bold uppercase text-primary tracking-widest group cursor-pointer hover:border-red-200';
                tag.innerHTML = `${val} <input type="hidden" name="skills[]" value="${val}"> <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors">×</span>`;
                tag.onclick = () => tag.remove();
                container.appendChild(tag);
                input.value = '';
            }
        }
        document.getElementById('skill-input')?.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); addSkill(); }});
        </script>
        </div><!-- end inner padding -->
    </main>
</div>

<?php include 'includes/footer.php'; ?>
