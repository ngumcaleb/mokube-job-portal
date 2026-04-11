<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

redirectIfNotLoggedIn();
redirectIfWrongRole(['candidate']);

$userId = $_SESSION['user_id'];
$view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
$allowed_views = ['dashboard', 'profile', 'settings'];
if (!in_array($view, $allowed_views)) $view = 'dashboard';

// Fetch Core Data
$stmt = $conn->prepare("SELECT u.*, pc.* FROM users u LEFT JOIN profiles_candidate pc ON u.id = pc.user_id WHERE u.id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$userProfile = $stmt->get_result()->fetch_assoc();

// Handle POST Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_personal') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $linkedin = trim($_POST['linkedin'] ?? '');
        $portfolio = trim($_POST['portfolio'] ?? '');

        // Update Users table
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, location = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $location, $userId);
        $stmt->execute();

        // Update Profile table
        $stmt = $conn->prepare("UPDATE profiles_candidate SET linkedin_url = ?, portfolio_url = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $linkedin, $portfolio, $userId);
        $stmt->execute();
        
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'update_summary') {
        $summary = trim($_POST['summary'] ?? '');
        $stmt = $conn->prepare("UPDATE profiles_candidate SET professional_summary = ? WHERE user_id = ?");
        $stmt->bind_param("si", $summary, $userId);
        $stmt->execute();
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'update_skills') {
        $skills = $_POST['skills'] ?? [];
        $skill_categories = $_POST['skill_categories'] ?? [];
        
        $conn->query("DELETE FROM user_skills WHERE user_id = $userId");
        
        if (!empty($skills)) {
            $stmtLookup = $conn->prepare("SELECT id FROM skills WHERE LOWER(name) = LOWER(?)");
            $stmtInsertSkill = $conn->prepare("INSERT INTO skills (name, category) VALUES (?, ?)");
            $stmtLink = $conn->prepare("INSERT IGNORE INTO user_skills (user_id, skill_id) VALUES (?, ?)");

            foreach ($skills as $index => $skillName) {
                $skillName = trim($skillName);
                if (empty($skillName)) continue;
                
                $category = $skill_categories[$index] ?? 'Technical';
                
                // 1. Lookup
                $stmtLookup->bind_param("s", $skillName);
                $stmtLookup->execute();
                $res = $stmtLookup->get_result();
                
                if ($row = $res->fetch_assoc()) {
                    $skillId = $row['id'];
                } else {
                    // 2. Create new skill
                    $stmtInsertSkill->bind_param("ss", $skillName, $category);
                    if ($stmtInsertSkill->execute()) {
                        $skillId = $conn->insert_id;
                    } else {
                        // Fallback lookup (maybe someone else created it in the meantime)
                        $stmtLookup->execute();
                        $skillId = $stmtLookup->get_result()->fetch_assoc()['id'] ?? 0;
                    }
                }
                
                // 3. Link to user
                if ($skillId > 0) {
                    $stmtLink->bind_param("ii", $userId, $skillId);
                    $stmtLink->execute();
                }
            }
        }
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'update_cv') {
        if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            
            if (in_array($ext, $allowed)) {
                // Delete old CV if exists
                if (!empty($userProfile['main_cv_path']) && file_exists($userProfile['main_cv_path'])) {
                    unlink($userProfile['main_cv_path']);
                }
                $cvName = "cv_" . $userId . "_" . time() . "." . $ext;
                $cvPath = "uploads/cvs/" . $cvName;
                move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
                $stmt = $conn->prepare("UPDATE profiles_candidate SET main_cv_path = ? WHERE user_id = ?");
                $stmt->bind_param("si", $cvPath, $userId);
                $stmt->execute();
            }
        }
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'update_settings') {
        // Handle Avatar Upload in Settings
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            // Delete old avatar if exists
            if (!empty($userProfile['avatar_path']) && file_exists($userProfile['avatar_path'])) {
                unlink($userProfile['avatar_path']);
            }
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $avatarName = "avatar_" . $userId . "_" . time() . "." . $ext;
            $avatarPath = "uploads/avatars/" . $avatarName;
            move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarPath);
            $stmt = $conn->prepare("UPDATE profiles_candidate SET avatar_path = ? WHERE user_id = ?");
            $stmt->bind_param("si", $avatarPath, $userId);
            $stmt->execute();
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!empty($newPassword)) {
            if ($newPassword === $confirmPassword) {
                // Verify current
                $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $stored = $stmt->get_result()->fetch_assoc()['password_hash'];

                if (password_verify($currentPassword, $stored)) {
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    $stmt->bind_param("si", $newHash, $userId);
                    $stmt->execute();
                }
            }
        }
        header("Location: seeker.php?view=settings&success=1");
        exit();
    }

    if ($action === 'add_education') {
        $inst = $_POST['institution'] ?? '';
        $deg  = $_POST['degree'] ?? '';
        $sY   = $_POST['start_year'] ?? '';
        $eY   = $_POST['end_year'] ?? '';
        $stmt = $conn->prepare("INSERT INTO education (user_id, institution, degree, start_year, end_year) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $userId, $inst, $deg, $sY, $eY);
        $stmt->execute();
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'delete_education') {
        $id = $_POST['id'] ?? 0;
        $conn->query("DELETE FROM education WHERE id = $id AND user_id = $userId");
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'add_experience') {
        $comp = $_POST['company'] ?? '';
        $role = $_POST['role_title'] ?? '';
        $loc  = $_POST['location'] ?? '';
        $sD   = $_POST['start_date'] ?? '';
        $eD   = $_POST['end_date'] ?? '';
        $curr = isset($_POST['is_current']) ? 1 : 0;
        $desc = $_POST['description'] ?? '';
        $stmt = $conn->prepare("INSERT INTO experience (user_id, company, role_title, location, start_date, end_date, is_current, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssis", $userId, $comp, $role, $loc, $sD, $eD, $curr, $desc);
        $stmt->execute();
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'delete_cv') {
        if (!empty($userProfile['main_cv_path']) && file_exists($userProfile['main_cv_path'])) {
            unlink($userProfile['main_cv_path']);
        }
        $conn->query("UPDATE profiles_candidate SET main_cv_path = NULL WHERE user_id = $userId");
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'delete_experience') {
        $id = $_POST['id'] ?? 0;
        $conn->query("DELETE FROM experience WHERE id = $id AND user_id = $userId");
        header("Location: seeker.php?view=profile&success=1");
        exit();
    }

    if ($action === 'delete_account') {
        $conn->query("DELETE FROM users WHERE id = $userId");
        session_destroy();
        header("Location: index.php");
        exit();
    }
}

// Recalculate completion and other dynamic values after potential POST
$profileComp = getSeekerProfileCompletion($conn, $userId);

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
                    <?php
                    // Get Average Match Score for the user
                    $stmt = $conn->prepare("SELECT AVG(match_score) as avg_score FROM applications WHERE seeker_id = ?");
                    $stmt->bind_param("i", $userId);
                    $stmt->execute();
                    $avgScore = round($stmt->get_result()->fetch_assoc()['avg_score'] ?? 0);
                    
                    // If no applications, calculate a "Potential Match Score" based on profile completion and skills
                    if($avgScore == 0) {
                        $skillCount = $conn->query("SELECT COUNT(*) FROM user_skills WHERE user_id = $userId")->fetch_row()[0];
                        $potential = ($profileComp * 0.4) + (min(10, $skillCount) * 6);
                        $avgScore = round($potential);
                        if($avgScore < 40) $avgScore = 40; // Floor
                    }
                    ?>
                    <span class="text-4xl font-display font-extrabold leading-none"><?= $avgScore ?><span class="text-2xl">%</span></span>
                    <span class="text-[9px] text-accent font-bold uppercase tracking-wide mb-1">↑ Strong</span>
                </div>
                <div class="mt-2 h-1.5 bg-white/20 rounded-full"><div class="h-full bg-accent rounded-full transition-all" style="width:<?= $avgScore ?>%"></div></div>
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

                <?php if (!empty($userProfile['main_cv_path'])): ?>
                <a href="<?= htmlspecialchars($userProfile['main_cv_path']) ?>" target="_blank" class="nav-link text-sm flex items-center gap-3 text-accent hover:text-accent-dark">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    View My CV
                </a>
                <?php endif; ?>

                <div class="pt-5 mt-4 border-t border-outline-variant/10">
                    <a href="index.php" class="nav-link text-sm flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Public Home
                    </a>
                    <a href="logout.php" class="nav-link text-sm text-red-500 hover:bg-red-50 hover:text-red-600 flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </a>
                </div>
            </nav>

            <div class="mt-4 pt-4 border-t border-outline-variant/10">
                <div class="bg-surface-low rounded-2xl p-4 flex items-center gap-3 border border-outline-variant/30 hover:bg-white cursor-pointer group transition-all">
                    <?php
                    $avatar = !empty($userProfile['avatar_path']) ? $userProfile['avatar_path'] : 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&q=80&w=100';
                    ?>
                    <img src="<?= $avatar ?>" class="w-9 h-9 rounded-xl object-cover ring-2 ring-primary/5 shrink-0">
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-primary truncate"><?= htmlspecialchars($userProfile['name']) ?></p>
                        <p class="text-[9px] text-green-600 font-bold uppercase tracking-tighter">● Active Seeker</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ====== MAIN ====== -->
    <main class="main-panel bg-surface">
        <div class="px-6 md:px-10 lg:px-14 xl:px-20 py-10">
        <?php if(isset($_GET['success'])): ?>
        <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-100 text-green-700 text-xs font-bold flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            Changes saved successfully!
        </div>
        <?php endif; ?>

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
            // Fetch stats
            $countApplied = $conn->query("SELECT COUNT(*) FROM applications WHERE seeker_id = $userId")->fetch_row()[0];
            $countInterviewing = $conn->query("SELECT COUNT(*) FROM applications WHERE seeker_id = $userId AND status = 'Interviewing'")->fetch_row()[0];
            $countOffers = $conn->query("SELECT COUNT(*) FROM applications WHERE seeker_id = $userId AND status = 'Offered'")->fetch_row()[0];

            $stats = [
                ['v'=> sprintf("%02d", $countApplied),    'l'=>'Applied',           'sub'=>'+' . $countApplied . ' total',    'color'=>'text-primary'],
                ['v'=> sprintf("%02d", $countInterviewing), 'l'=>'Interviewing',      'sub'=>'Current calls',      'color'=>'text-accent'],
                ['v'=> sprintf("%02d", $countOffers),       'l'=>'Offers',            'sub'=>'🎉 Congratulations','color'=>'text-green-600'],
                ['v'=>$profileComp.'%',                     'l'=>'Profile Strength',  'sub'=>'Dynamic score',     'color'=>'text-primary'],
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
                <p class="font-display font-bold text-primary mb-1">Your AI Compatibility Score: <span class="text-accent"><?= $avgScore ?>%</span></p>
                <p class="text-sm text-on-surface-variant font-medium">You match strongly with your current applications. Complete your profile to unlock better matches across all active openings.</p>
            </div>
            <a href="seeker.php?view=profile" class="btn-primary py-3 px-8 shrink-0 text-sm">Boost Profile</a>
        </div>

        <div class="space-y-4">
            <?php
            // Fetch Applications
            $stmt = $conn->prepare("SELECT a.*, j.title, pe.company_name, j.type, a.applied_at 
                                    FROM applications a 
                                    JOIN jobs j ON a.job_id = j.id 
                                    JOIN profiles_employer pe ON j.employer_id = pe.user_id 
                                    WHERE a.seeker_id = ? 
                                    ORDER BY a.applied_at DESC");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $appsResult = $stmt->get_result();

            if($appsResult->num_rows > 0):
                while ($app = $appsResult->fetch_assoc()):
                    $score = $app['match_score'];
                    $scColor = $score >= 80 ? 'text-green-600 bg-green-50' : ($score >= 60 ? 'text-accent bg-accent/5' : 'text-on-surface-variant/40 bg-surface-low');
                    $daysAgo = floor((time() - strtotime($app['applied_at'])) / 86400);
                    $dateStr = $daysAgo == 0 ? "Today" : ($daysAgo == 1 ? "Yesterday" : "$daysAgo days ago");
            ?>
            <div class="card p-5 flex flex-col sm:flex-row items-start sm:items-center gap-5 group bg-white hover:-translate-y-0.5 transition-all hover:shadow-lg">
                <div class="w-12 h-12 rounded-xl bg-primary/5 flex items-center justify-center text-primary font-bold text-sm shrink-0 group-hover:bg-primary group-hover:text-white transition-all"><?= strtoupper(substr($app['title'],0,2)) ?></div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h3 class="font-bold text-primary truncate"><?= htmlspecialchars($app['title']) ?></h3>
                        <span class="text-[9px] font-bold uppercase tracking-widest px-2 py-0.5 rounded <?= $app['type']==='Internship' ? 'bg-accent/10 text-accent' : 'bg-primary/5 text-primary' ?>"><?= $app['type'] ?></span>
                    </div>
                    <p class="text-xs text-on-surface-variant/50 font-semibold uppercase tracking-widest"><?= htmlspecialchars($app['company_name']) ?> · <?= $dateStr ?></p>
                </div>
                <!-- Match score pill -->
                <div class="flex items-center gap-1.5 px-4 py-1.5 rounded-xl <?= $scColor ?>">
                    <span class="text-sm font-black"><?= $score ?>%</span>
                    <span class="text-[9px] font-bold uppercase tracking-widest">match</span>
                </div>
                <div class="flex items-center gap-3 shrink-0 w-full sm:w-auto">
                    <span class="flex-1 sm:flex-none text-center px-4 py-2 rounded-xl text-[10px] font-bold uppercase tracking-widest <?= $app['status']==='Interviewing'?'bg-accent text-white shadow-sm shadow-accent/20':($app['status']==='Under Review'?'bg-primary/5 text-primary border border-primary/10':'bg-surface-low text-on-surface-variant/40') ?>"><?= $app['status'] ?></span>
                    <a href="job-details.php?id=<?= $app['job_id'] ?>" class="btn-secondary py-2 px-4 text-xs shrink-0">Details</a>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="text-center py-20 card bg-white/50 border-dashed border-2 border-outline-variant/20">
                <p class="text-on-surface-variant/40 font-bold uppercase tracking-widest text-xs">No applications yet. Start your journey today.</p>
                <a href="job-listing.php" class="btn-primary mt-6 inline-block">Browse Opportunities</a>
            </div>
            <?php endif; ?>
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
                <p class="text-3xl font-display font-extrabold text-primary"><?= $profileComp ?>%</p>
            </div>
            <div class="flex-1 min-w-0">
                <div class="h-3 bg-surface-low rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-primary to-accent rounded-full transition-all duration-1000" style="width:<?= $profileComp ?>%"></div></div>
                <p class="text-xs text-on-surface-variant/60 font-medium mt-2"><?= $profileComp < 100 ? 'Complete all sections to reach 100%' : 'Your profile is fully optimized!' ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 space-y-8">
                <!-- Personal Info -->
                <form method="POST" action="seeker.php?view=profile" class="card p-8 border border-outline-variant/10">
                    <input type="hidden" name="action" value="update_personal">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-7 flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        Personal Information
                    </h2>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($userProfile['name']) ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Email</label><input type="email" name="email" value="<?= htmlspecialchars($userProfile['email']) ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($userProfile['phone'] ?? '') ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Location</label><input type="text" name="location" value="<?= htmlspecialchars($userProfile['location'] ?? '') ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">LinkedIn Profile</label><input type="url" name="linkedin" value="<?= htmlspecialchars($userProfile['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/yourname" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1">Portfolio / GitHub</label><input type="url" name="portfolio" value="<?= htmlspecialchars($userProfile['portfolio_url'] ?? '') ?>" placeholder="https://github.com/yourname" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn-primary py-2.5 px-8 text-[11px]">Save Personal Info</button>
                    </div>
                </form>

                <!-- Professional Summary -->
                <form method="POST" action="seeker.php?view=profile" class="card p-8 border border-outline-variant/10">
                    <input type="hidden" name="action" value="update_summary">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Professional Summary
                    </h2>
                    <p class="text-xs text-on-surface-variant/60 font-medium mb-6">Describe your experience, strengths, and career goals to boost your AI match score.</p>
                    <textarea name="summary" rows="4" placeholder="e.g. Passionate full-stack developer with 3+ years of experience in building scalable web applications..." class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary resize-none leading-relaxed"><?= htmlspecialchars($userProfile['professional_summary'] ?? '') ?></textarea>
                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="btn-primary py-2.5 px-8 text-[11px]">Save Summary</button>
                    </div>
                </form>

                <!-- Skills (AI Matching Core) -->
                <form method="POST" action="seeker.php?view=profile" class="card p-8 border border-outline-variant/10 relative overflow-hidden">
                    <input type="hidden" name="action" value="update_skills">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-accent/5 rounded-full blur-3xl -mr-16 -mt-16"></div>
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-2 flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        Skills
                        <span class="text-[9px] font-bold text-accent bg-accent/10 px-2 py-0.5 rounded-md uppercase tracking-widest ml-2">AI Match Engine</span>
                    </h2>
                    <p class="text-xs text-on-surface-variant/60 font-medium mb-6">These skills are used by the AI to calculate your compatibility with jobs and internships. Add all your relevant skills.</p>

                    <!-- Skill Categories -->
                    <?php
                    // Fetch User Skills
                    $userSkills = [];
                    $sq = $conn->query("SELECT s.* FROM user_skills us JOIN skills s ON us.skill_id = s.id WHERE us.user_id = $userId");
                    while($sk = $sq->fetch_assoc()) $userSkills[] = $sk;

                    $skill_cats = [
                        ['label' => 'Technical Skills', 'cat'=>'Technical', 'color' => 'primary'],
                        ['label' => 'Soft Skills',      'cat'=>'Soft',      'color' => 'accent'],
                        ['label' => 'Languages',        'cat'=>'Languages', 'color' => 'green'],
                    ];
                    foreach ($skill_cats as $i => $cat): 
                        $catSkills = array_filter($userSkills, function($s) use ($cat) { return $s['category'] === $cat['cat']; });
                    ?>
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-[9px] font-bold text-<?= $cat['color'] === 'green' ? 'green-600' : $cat['color'] ?> uppercase tracking-[0.2em]"><?= $cat['label'] ?></p>
                        </div>
                        <div class="flex flex-wrap gap-2 p-3 bg-surface-low rounded-xl border border-outline-variant/20 min-h-[50px]" id="skills-<?= $i ?>">
                            <?php foreach ($catSkills as $sk): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-<?= $cat['color']==='green'?'green-200':'outline-variant/30' ?> text-[9px] font-bold uppercase tracking-widest text-primary cursor-pointer group hover:border-red-200 transition-all" onclick="this.remove()">
                                <?= htmlspecialchars($sk['name']) ?> 
                                <input type="hidden" name="skills[]" value="<?= htmlspecialchars($sk['name']) ?>">
                                <input type="hidden" name="skill_categories[]" value="<?= $cat['cat'] ?>">
                                <span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors text-xs">×</span>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <div class="flex gap-2 mt-2">
                            <input type="text" placeholder="Add <?= strtolower($cat['label']) ?>..." class="flex-1 px-4 py-2.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none text-sm font-medium skill-inpt-<?= $i ?>">
                            <button type="button" onclick="addSkillCat('skills-<?= $i ?>','.skill-inpt-<?= $i ?>', '<?= $cat['cat'] ?>')" class="btn-secondary py-2.5 px-4 text-xs">Add</button>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <p class="text-[9px] text-on-surface-variant/40 font-medium italic mt-2">💡 Tip: Adding more skills increases your compatibility score with more openings.</p>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn-primary py-2.5 px-8 text-[11px]">Save Skills</button>
                    </div>
                </form>

                <!-- Education -->
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex justify-between items-center mb-7">
                        <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6-3.3M12 14v7"></path></svg>
                            Education
                        </h2>
                        <button type="button" onclick="document.getElementById('add-edu-form').classList.toggle('hidden')" class="text-[9px] font-bold text-primary hover:text-accent uppercase tracking-widest transition-colors">+ Add</button>
                    </div>

                    <!-- Add Education Form (Now a Div to avoid nesting) -->
                    <div id="add-edu-form" class="hidden mb-8 p-6 rounded-2xl bg-surface-low border border-outline-variant/30 animate-fade-in">
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Institution</label><input type="text" id="edu-inst" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Degree / Course</label><input type="text" id="edu-deg" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Start Year</label><input type="text" id="edu-s" placeholder="e.g. 2020" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">End Year</label><input type="text" id="edu-e" placeholder="e.g. 2024" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                        </div>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="document.getElementById('add-edu-form').classList.add('hidden')" class="px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-primary/40 hover:text-primary transition-colors">Cancel</button>
                            <button type="button" onclick="submitAddEducation()" class="px-6 py-2 bg-primary text-white text-[9px] font-bold uppercase tracking-widest rounded-lg hover:bg-primary-dark transition-all">Save Education</button>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <?php
                        $edQuery = $conn->query("SELECT * FROM education WHERE user_id = $userId ORDER BY end_year DESC");
                        if($edQuery->num_rows > 0):
                            while($ed = $edQuery->fetch_assoc()):
                        ?>
                        <div class="relative pl-7 border-l-2 border-primary/20 group">
                            <div class="absolute -left-2 top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-primary/5"></div>
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-primary mb-0.5"><?= htmlspecialchars($ed['degree']) ?></h3>
                                    <p class="text-sm font-semibold text-on-surface-variant/70 mb-1"><?= htmlspecialchars($ed['institution']) ?></p>
                                    <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest"><?= htmlspecialchars($ed['start_year']) ?> — <?= htmlspecialchars($ed['end_year']) ?></p>
                                </div>
                                <button type="button" onclick="confirmDelete('delete_education', <?= $ed['id'] ?>, 'Remove this education entry?')" class="opacity-0 group-hover:opacity-100 transition-opacity text-on-surface-variant/30 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <?php endwhile; else: ?>
                        <p class="text-xs text-on-surface-variant/40 italic">No education history added yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Experience -->
                <div class="card p-8 border border-outline-variant/10">
                    <div class="flex justify-between items-center mb-7">
                        <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Professional Experience
                        </h2>
                        <button type="button" onclick="document.getElementById('add-exp-form').classList.toggle('hidden')" class="text-[9px] font-bold text-primary hover:text-accent uppercase tracking-widest transition-colors">+ Add Role</button>
                    </div>

                    <!-- Add Experience Form (Now a Div to avoid nesting) -->
                    <div id="add-exp-form" class="hidden mb-8 p-6 rounded-2xl bg-surface-low border border-outline-variant/30 animate-fade-in">
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Company</label><input type="text" id="exp-comp" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Role Title</label><input type="text" id="exp-role" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Location</label><input type="text" id="exp-loc" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Start Date</label><input type="date" id="exp-sDate" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">End Date</label><input type="date" id="exp-eDate" class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></div>
                            <div class="col-span-2 flex items-center gap-2">
                                <input type="checkbox" id="exp-isCurr" class="w-4 h-4 rounded border-outline-variant/30 text-primary">
                                <label for="exp-isCurr" class="text-[10px] font-bold text-primary/60 uppercase tracking-widest">I currently work here</label>
                            </div>
                            <div class="col-span-2 space-y-1.5"><label class="text-[8px] font-bold text-primary uppercase opacity-60 ml-1">Description</label><textarea id="exp-desc" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-white border border-outline-variant/20 focus:border-primary outline-none text-xs font-medium"></textarea></div>
                        </div>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="document.getElementById('add-exp-form').classList.add('hidden')" class="px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-primary/40 hover:text-primary transition-colors">Cancel</button>
                            <button type="button" onclick="submitAddExperience()" class="px-6 py-2 bg-primary text-white text-[9px] font-bold uppercase tracking-widest rounded-lg hover:bg-primary-dark transition-all">Save Experience</button>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <?php
                        $exQuery = $conn->query("SELECT * FROM experience WHERE user_id = $userId ORDER BY start_date DESC");
                        if($exQuery->num_rows > 0):
                            while($ex = $exQuery->fetch_assoc()):
                        ?>
                        <div class="group relative">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-3">
                                        <h3 class="font-bold text-primary truncate"><?= htmlspecialchars($ex['role_title']) ?></h3>
                                        <?php if($ex['is_current']): ?><span class="shrink-0 px-2 py-0.5 rounded bg-accent/15 text-accent text-[8px] font-bold uppercase tracking-widest">Current</span><?php endif; ?>
                                    </div>
                                    <p class="text-sm font-semibold text-on-surface-variant/70 italic"><?= htmlspecialchars($ex['company']) ?>, <?= htmlspecialchars($ex['location']) ?></p>
                                    <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mt-1"><?= date('M Y', strtotime($ex['start_date'])) ?> — <?= $ex['is_current'] ? 'Present' : date('M Y', strtotime($ex['end_date'])) ?></p>
                                </div>
                                <button type="button" onclick="confirmDelete('delete_experience', <?= $ex['id'] ?>, 'Remove this work experience?')" class="opacity-0 group-hover:opacity-100 transition-opacity ml-4 text-on-surface-variant/30 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <p class="text-sm text-on-surface-variant leading-relaxed font-normal opacity-80"><?= nl2br(htmlspecialchars($ex['description'])) ?></p>
                        </div>
                        <?php endwhile; else: ?>
                        <p class="text-xs text-on-surface-variant/40 italic">No professional experience added yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Redundant Global Buttons Removed -->
            </div>


            <!-- Right Sidebar -->
            <aside class="space-y-6">
                <!-- CV Upload -->
                <form method="POST" action="seeker.php?view=profile" enctype="multipart/form-data" class="card p-7 border border-outline-variant/10 text-center">
                    <input type="hidden" name="action" value="update_cv">
                    <h3 class="font-display font-bold text-primary mb-6">CV / Resume</h3>
                    <label class="p-6 border-2 border-dashed border-outline-variant/30 rounded-2xl bg-surface-low hover:bg-white hover:border-primary transition-all cursor-pointer group mb-5 block">
                        <input type="file" name="cv" accept=".pdf,.jpg,.jpeg,.png" class="hidden" onchange="this.form.submit()">
                        <div class="w-12 h-12 rounded-full bg-primary/5 flex items-center justify-center text-primary/30 group-hover:bg-primary group-hover:text-white transition-all mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-primary mb-1">Upload New CV</p>
                        <p class="text-[9px] text-on-surface-variant/40 font-medium uppercase tracking-wide">PDF, PNG, JPG · Max 5MB</p>
                    </label>
<?php if(!empty($userProfile['main_cv_path'])): ?>
                    <a href="<?= $userProfile['main_cv_path'] ?>" target="_blank" class="flex items-center gap-3 p-3.5 rounded-xl bg-primary/5 border border-primary/10 hover:bg-primary/10 transition-all group mb-3">
                        <div class="w-9 h-9 rounded-lg bg-primary text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"></path></svg>
                        </div>
                        <div class="flex-1 text-left min-w-0">
                            <p class="text-xs font-bold text-primary truncate group-hover:underline"><?= basename($userProfile['main_cv_path']) ?></p>
                            <p class="text-[8px] text-on-surface-variant/40 font-medium uppercase tracking-wide">View Active Resume</p>
                        </div>
                    </a>
                    <button type="button" onclick="confirmDelete('delete_cv', 0, 'Are you sure you want to completely remove your CV?')" class="w-full text-[8px] font-bold text-red-400 hover:text-red-600 uppercase tracking-widest transition-all">
                        Remove Document
                    </button>
                    <?php endif; ?>
                </form>

                <!-- AI Score Breakdown -->
                <div class="card p-7 border border-outline-variant/10">
                    <h3 class="font-display font-bold text-primary mb-5 flex items-center gap-2">
                        🤖 <span>AI Score Breakdown</span>
                    </h3>
                    <div class="space-y-4">
                        <?php
                        // Mock breakdown based on profileComp
                        $breakdown = [
                            ['label'=>'Technical Skills', 'score'=>min(100, $profileComp + 5), 'color'=>'bg-green-500'],
                            ['label'=>'Experience',       'score'=>min(100, $profileComp - 10), 'color'=>'bg-primary'],
                            ['label'=>'Education',        'score'=>min(100, $profileComp - 5), 'color'=>'bg-primary-light'],
                            ['label'=>'Profile Complete', 'score'=>$profileComp, 'color'=>'bg-accent'],
                        ];
                        foreach ($breakdown as $b): ?>
                        <div>
                            <div class="flex justify-between text-[9px] font-bold text-primary/60 uppercase tracking-widest mb-1.5">
                                <span><?= $b['label'] ?></span><span><?= max(0, $b['score']) ?>%</span>
                            </div>
                            <div class="h-1.5 bg-surface-low rounded-full"><div class="h-full <?= $b['color'] ?> rounded-full" style="width:<?= max(0, $b['score']) ?>%"></div></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-[9px] text-on-surface-variant/40 mt-5 font-medium leading-relaxed">Your score is recalculated every time you update skills or experience.</p>
                </div>

                <!-- Visibility -->
                <div class="card p-7 border border-outline-variant/10">
                    <h3 class="font-display font-bold text-primary mb-4">Profile Visibility</h3>
                    <div class="space-y-3">
                        <?php 
                        $vis = [
                            ['label'=>'Visible to Employers','on'=>true],
                            ['label'=>'Open to Internships','on'=>true],
                            ['label'=>'Actively Seeking','on'=>($userProfile['actively_seeking'] ?? true)]
                        ];
                        foreach ($vis as $t): ?>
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
        </form>

        <?php elseif ($view === 'settings'): ?>
        <header class="mb-10">
            <h1 class="text-4xl font-display font-extrabold text-primary mb-2">Account Settings</h1>
            <p class="text-on-surface-variant font-medium">Manage your identity, notifications, and account security.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <form method="POST" action="seeker.php?view=settings" class="card p-8 border border-outline-variant/10" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_settings">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="relative group">
                            <img src="<?= $avatar ?>" class="w-24 h-24 rounded-3xl object-cover ring-8 ring-primary/5 group-hover:ring-primary/10 transition-all">
                            <label class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center border-4 border-white shadow-lg hover:scale-110 transition-transform cursor-pointer">
                                <input type="file" name="avatar" class="hidden" onchange="this.form.submit()">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </label>
                        </div>
                        <div>
                            <h2 class="text-2xl font-display font-extrabold text-primary"><?= htmlspecialchars($userProfile['name']) ?></h2>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em] mt-1"><?= htmlspecialchars($userProfile['location'] ?? 'Cameroon') ?></p>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($userProfile['name']) ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Email</label><input type="email" name="email" value="<?= htmlspecialchars($userProfile['email']) ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($userProfile['phone'] ?? '') ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="space-y-2"><label class="text-[9px] font-bold text-primary uppercase tracking-[0.2em] ml-1 opacity-60">Location</label><input type="text" name="location" value="<?= htmlspecialchars($userProfile['location'] ?? '') ?>" class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn-primary py-3.5 px-10">Save Changes</button>
                    </div>
                </form>

                <form method="POST" action="seeker.php?view=settings" class="card p-8 border border-outline-variant/10">
                    <input type="hidden" name="action" value="update_settings">
                    <h2 class="text-base font-display font-bold text-primary uppercase tracking-widest mb-7">Security</h2>
                    <div class="space-y-5">
                        <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Current Password</label><input type="password" name="current_password" required class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        <div class="grid md:grid-cols-2 gap-5">
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">New Password</label><input type="password" name="new_password" required class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                            <div class="space-y-2"><label class="text-[9px] font-bold text-on-surface-variant uppercase tracking-[0.2em] ml-1 opacity-60">Confirm</label><input type="password" name="confirm_password" required class="w-full px-5 py-3.5 rounded-xl bg-surface-low border border-outline-variant/20 focus:border-primary transition-all outline-none font-medium text-primary"></div>
                        </div>
                        <button type="submit" class="btn-primary py-3 px-8">Update Password</button>
                    </div>
                </form>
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
                    <form method="POST" onsubmit="return confirm('Are you absolutely sure? This cannot be undone.');">
                        <input type="hidden" name="action" value="delete_account">
                        <button type="submit" class="w-full py-3.5 rounded-xl border-2 border-red-200 text-red-700 font-bold text-sm bg-white hover:bg-red-700 hover:text-white transition-all">Delete Account</button>
                    </form>
                </div>
            </aside>
        </div>
        <?php endif; ?>

        </div>
    </main>
</div>

<form id="global-action-form" method="POST" style="display:none;">
    <input type="hidden" name="action" id="action-type">
    <input type="hidden" name="id" id="item-id">
    <!-- Education fields -->
    <input type="hidden" name="institution" id="h-edu-inst">
    <input type="hidden" name="degree" id="h-edu-deg">
    <input type="hidden" name="start_year" id="h-edu-s">
    <input type="hidden" name="end_year" id="h-edu-e">
    <!-- Experience fields -->
    <input type="hidden" name="company" id="h-exp-comp">
    <input type="hidden" name="role_title" id="h-exp-role">
    <input type="hidden" name="location" id="h-exp-loc">
    <input type="hidden" name="start_date" id="h-exp-sDate">
    <input type="hidden" name="end_date" id="h-exp-eDate">
    <input type="hidden" name="description" id="h-exp-desc">
    <input type="hidden" name="is_current" id="h-exp-isCurr">
</form>

<script>
function confirmDelete(action, id, message) {
    if (confirm(message)) {
        document.getElementById('action-type').value = action;
        document.getElementById('item-id').value = id;
        document.getElementById('global-action-form').submit();
    }
}

function submitAddEducation() {
    const inst = document.getElementById('edu-inst').value;
    const deg = document.getElementById('edu-deg').value;
    const s = document.getElementById('edu-s').value;
    const e = document.getElementById('edu-e').value;
    if(!inst || !deg || !s || !e) { alert('Please fill in all education fields'); return; }
    
    document.getElementById('action-type').value = 'add_education';
    document.getElementById('h-edu-inst').value = inst;
    document.getElementById('h-edu-deg').value = deg;
    document.getElementById('h-edu-s').value = s;
    document.getElementById('h-edu-e').value = e;
    document.getElementById('global-action-form').submit();
}

function submitAddExperience() {
    const comp = document.getElementById('exp-comp').value;
    const role = document.getElementById('exp-role').value;
    const loc = document.getElementById('exp-loc').value;
    const s = document.getElementById('exp-sDate').value;
    if(!comp || !role || !loc || !s) { alert('Please fill in all required experience fields'); return; }
    
    document.getElementById('action-type').value = 'add_experience';
    document.getElementById('h-exp-comp').value = comp;
    document.getElementById('h-exp-role').value = role;
    document.getElementById('h-exp-loc').value = loc;
    document.getElementById('h-exp-sDate').value = s;
    document.getElementById('h-exp-eDate').value = document.getElementById('exp-eDate').value;
    document.getElementById('h-exp-desc').value = document.getElementById('exp-desc').value;
    document.getElementById('h-exp-isCurr').value = document.getElementById('exp-isCurr').checked ? '1' : '0';
    document.getElementById('global-action-form').submit();
}

function addSkillCat(containerId, inputSelector, category) {
    const input = document.querySelector(inputSelector);
    const val = input.value.trim();
    if (!val) return;
    const tag = document.createElement('span');
    tag.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-outline-variant/30 text-[9px] font-bold uppercase tracking-widest text-primary cursor-pointer group hover:border-red-200 transition-all';
    tag.innerHTML = val + `<input type="hidden" name="skills[]" value="${val}"><input type="hidden" name="skill_categories[]" value="${category}">` + '<span class="text-on-surface-variant/30 group-hover:text-red-400 transition-colors text-xs" onclick="this.parentElement.remove()">×</span>';
    document.getElementById(containerId).appendChild(tag);
    input.value = '';
}
document.querySelectorAll('input[class*="skill-inpt"]').forEach(el => {
    el.addEventListener('keydown', function(e) { if (e.key==='Enter') { e.preventDefault(); const id = this.className.match(/skill-inpt-(\d)/)?.[1]; if(id!==undefined) addSkillCat('skills-'+id,'.skill-inpt-'+id); }});
});
</script>

<?php include 'includes/footer.php'; ?>
