<?php 
include 'includes/header.php'; 
include 'includes/public-nav.php'; 
include_once 'includes/functions.php';

$jobId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$seekerId = $_SESSION['user_id'] ?? 0;

// Fetch Job Details
$stmt = $conn->prepare("SELECT j.*, pe.company_name, pe.company_logo_path, pe.company_description, pe.location as company_location, pe.company_industry, u.status as employer_status 
                        FROM jobs j 
                        JOIN profiles_employer pe ON j.employer_id = pe.user_id 
                        JOIN users u ON pe.user_id = u.id
                        WHERE j.id = ?");
$stmt->bind_param("i", $jobId);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if (!$job) {
    echo "<script>window.location='job-listing.php';</script>";
    exit;
}

// Calculate Match Score
$matchScore = 0;
if ($seekerId && $_SESSION['role'] === 'candidate') {
    $matchScore = calculateMatchScore($conn, $seekerId, $jobId);
}

// Handle Application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_now'])) {
    if (!$seekerId || $_SESSION['role'] !== 'candidate') {
        $error = "Please login as a seeker to apply.";
    } else {
        $note = isset($_POST['cover_note']) ? $conn->real_escape_string($_POST['cover_note']) : '';
        
        // Handle CV Upload
        $cvPath = '';
        if (!empty($_FILES['custom_cv']['name'])) {
            $targetDir = "uploads/applications/cvs/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileExt = pathinfo($_FILES['custom_cv']['name'], PATHINFO_EXTENSION);
            $cvPath = $targetDir . "cv_" . $seekerId . "_" . time() . "." . $fileExt;
            move_uploaded_file($_FILES['custom_cv']['tmp_name'], $cvPath);
        } else {
            // Fallback to profile CV
            $profile = $conn->query("SELECT main_cv_path FROM profiles_candidate WHERE user_id = $seekerId")->fetch_assoc();
            $cvPath = $profile['main_cv_path'] ?? '';
        }

        // Check if already applied
        $check = $conn->query("SELECT id FROM applications WHERE seeker_id = $seekerId AND job_id = $jobId");
        if ($check->num_rows > 0) {
            $error = "You have already applied for this position.";
        } else {
            $stmt = $conn->prepare("INSERT INTO applications (seeker_id, job_id, cover_note, submitted_cv_path, status, match_score, applied_at) VALUES (?, ?, ?, ?, 'Pending', ?, NOW())");
            $stmt->bind_param("iissi", $seekerId, $jobId, $note, $cvPath, $matchScore);
            
            if ($stmt->execute()) {
                $applySuccess = true;
            } else {
                $error = "System error initializing protocol: " . $conn->error;
            }
        }
    }
}
?>

<!-- Application Success Alert -->
<?php if (isset($applySuccess)): ?>
<div class="fixed top-24 left-1/2 -translate-x-1/2 z-[110] animate-bounce">
    <div class="bg-green-500 text-white px-8 py-4 rounded-2xl shadow-2xl font-bold flex items-center gap-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        Application Protocol Initialized Successfully!
    </div>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="fixed top-24 left-1/2 -translate-x-1/2 z-[110] animate-shake">
    <div class="bg-red-500 text-white px-8 py-4 rounded-2xl shadow-2xl font-bold flex items-center gap-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
        <?= $error ?>
    </div>
</div>
<?php endif; ?>

<!-- ============================================================
     APPLICATION MODAL — triggered by "Apply Now" button
============================================================ -->
<div id="apply-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <!-- Backdrop -->
    <div id="apply-modal-backdrop" class="absolute inset-0 bg-primary/30 backdrop-blur-sm"></div>

    <!-- Modal Panel -->
    <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[calc(100vh-2rem)] sm:max-h-[90vh] my-auto">
        <form method="POST" enctype="multipart/form-data" class="flex flex-col overflow-hidden">
            <!-- Modal Header -->
            <div class="bg-gradient-to-br from-primary to-primary-light p-6 md:p-8 relative overflow-hidden shrink-0">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[9px] font-bold text-white/50 uppercase tracking-[0.3em] mb-2">Applying for</p>
                        <h2 id="modal-title" class="text-2xl font-display font-extrabold text-white tracking-tight leading-tight"><?= htmlspecialchars($job['title']) ?></h2>
                        <p class="text-white/60 font-medium mt-1 text-sm"><?= htmlspecialchars($job['company_name']) ?></p>
                    </div>
                    <button type="button" id="close-modal-btn" class="shrink-0 w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="overflow-y-auto p-6 md:p-10 custom-scrollbar flex-1 bg-white overscroll-contain">
                <div class="space-y-8">
                    <!-- Intro -->
                    <div class="text-center space-y-4">
                        <div class="w-16 h-16 bg-primary/5 rounded-2xl flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944V21m0 0l-4-4m4 4l4-4"></path></svg>
                        </div>
                        <h3 class="text-xl font-display font-bold text-primary">Initialise Application Protocol</h3>
                        <p class="text-xs text-on-surface-variant/70 font-medium leading-relaxed max-w-sm mx-auto">
                            By proceeding, your professional profile and AI match report will be dispatched to <strong><?= htmlspecialchars($job['company_name']) ?></strong>.
                        </p>
                    </div>

                    <!-- Match Indicator -->
                    <div class="p-5 bg-surface-low rounded-2xl border border-outline-variant/20 flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-bold text-primary/40 uppercase tracking-widest mb-1">AI Verified Match</p>
                            <p class="text-xl font-display font-black text-primary"><?= $matchScore ?>%</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-bold text-accent uppercase tracking-widest mb-1">Status</p>
                            <p class="text-xs font-bold text-primary">High Compatibility</p>
                        </div>
                    </div>

                    <!-- CV Selection -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] opacity-60 ml-1">Attachment Protocol</label>
                        <div class="card p-5 bg-surface-low border border-outline-variant/20">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-10 h-10 bg-white rounded-xl border border-outline-variant/10 flex items-center justify-center text-primary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-primary">Standard Resume</p>
                                    <p class="text-[10px] text-on-surface-variant/40">Defaulting to profile CV unless replaced below.</p>
                                </div>
                            </div>
                            <label class="block">
                                <span class="sr-only">Upload custom CV</span>
                                <input type="file" name="custom_cv" accept=".pdf,.doc,.docx,.jpg,.png" 
                                    class="block w-full text-[10px] text-on-surface-variant/60 
                                    file:mr-4 file:py-2 file:px-4 
                                    file:rounded-xl file:border-0 
                                    file:text-[10px] file:font-bold file:uppercase file:tracking-widest
                                    file:bg-primary/5 file:text-primary 
                                    hover:file:bg-primary/10 transition-all cursor-pointer">
                            </label>
                        </div>
                    </div>

                    <!-- Motivation Field -->
                    <div class="space-y-3">
                        <label for="cover_note" class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] opacity-60 ml-1">Why are you a fit for this curated role?</label>
                        <textarea id="cover_note" name="cover_note" rows="5" class="w-full bg-surface-low border border-outline-variant/20 rounded-2xl p-5 text-sm font-medium text-primary focus:border-primary/30 focus:ring-4 focus:ring-primary/5 outline-none transition-all placeholder:text-on-surface-variant/30" placeholder="Articulate your technical value proposition..."></textarea>
                    </div>

                    <!-- Confirmation -->
                    <div class="p-5 bg-blue-50/50 rounded-2xl border border-blue-100/50 flex gap-4">
                        <div class="w-6 h-6 rounded-full bg-blue-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                        </div>
                        <p class="text-[10px] text-blue-800/80 font-medium font-bold leading-relaxed">System Note: Your latest uploaded CV from your profile will be automatically attached to this submission.</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer (Sticky) -->
            <div class="shrink-0 p-8 border-t border-outline-variant/10 bg-white shadow-2xl z-20">
                <div class="flex flex-col gap-3">
                    <button type="submit" name="apply_now" class="w-full btn-primary py-4 text-base font-bold shadow-xl shadow-primary/20 group hover:-translate-y-0.5 transition-all active:scale-[0.98]">
                        Apply Now & Initialise Protocol
                        <span class="inline-block group-hover:translate-x-1 transition-transform ml-2">→</span>
                    </button>
                    <button type="button" onclick="closeModal()" class="text-xs font-bold text-on-surface-variant/40 uppercase tracking-widest hover:text-primary transition-colors text-center py-2">Return to Hub</button>
                </div>
            </div>
        </form>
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
                        <?php 
                        $logo = !empty($job['company_logo_path']) ? $job['company_logo_path'] : '';
                        $initials = strtoupper(substr($job['company_name'], 0, 2));
                        ?>
                        <div class="w-20 h-20 rounded-2xl bg-surface-low p-3 flex items-center justify-center ring-8 ring-primary/5 shrink-0 overflow-hidden">
                            <?php if($logo): ?>
                                <img src="<?= $logo ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-primary font-bold text-2xl"><?= $initials ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-3">
                                <?php if($job['is_featured']): ?>
                                <span class="relative flex items-center gap-2 px-4 py-1.5 rounded-xl bg-gradient-to-r from-accent to-orange-500 text-white text-[9px] font-black uppercase tracking-widest shadow-xl shadow-accent/20 animate-pulse-subtle">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    MOKUBE Featured Opening
                                </span>
                                <?php endif; ?>
                                
                                <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-[9px] font-bold uppercase tracking-widest border border-green-200">● <?= $job['status'] ?></span>
                                
                                <?php if($job['employer_status'] === 'Verified'): ?>
                                <span class="flex items-center gap-1.5 px-3 py-1 rounded-lg bg-blue-50 text-blue-600 text-[9px] font-bold uppercase tracking-widest border border-blue-100">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Verified Recruiter
                                </span>
                                <?php endif; ?>
                            </div>
                            <h1 class="text-4xl lg:text-5xl font-display font-extrabold text-primary mb-2 leading-tight tracking-tight"><?= htmlspecialchars($job['title']) ?></h1>
                            <a href="company-profile.php?id=<?= $job['employer_id'] ?>" class="text-xl font-bold text-on-surface-variant hover:text-primary transition-colors"><?= htmlspecialchars($job['company_name']) ?></a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 pt-8 border-t border-outline-variant/10">
                        <?php
                        $meta = [
                            ['label'=>'Location', 'v'=>$job['location'],   'icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['label'=>'Type',     'v'=>$job['type'],       'icon'=>'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label'=>'Salary',   'v'=>$job['salary_range'],'icon'=>'M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM2 9v7a2 2 0 002 2h12a2 2 0 002-2V9H2zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z'],
                            ['label'=>'Deadline', 'v'=> date('M d, Y', strtotime($job['deadline'])),'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ];
                        foreach ($meta as $m): ?>
                        <div>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-2"><?= $m['label'] ?></p>
                            <div class="flex items-center gap-1.5 text-sm font-bold text-primary">
                                <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $m['icon'] ?>"></path></svg>
                                <?= htmlspecialchars($m['v']) ?>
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
                            <?= nl2br(htmlspecialchars($job['description'])) ?>
                        </div>
                    </section>

                    <?php if(!empty($job['requirements'])): ?>
                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Requirements</h2>
                        <ul class="space-y-4">
                            <?php 
                            $reqs = explode("\n", $job['requirements']);
                            foreach ($reqs as $r): if(empty(trim($r))) continue; ?>
                            <li class="flex items-start gap-4">
                                <div class="mt-0.5 w-6 h-6 rounded-full bg-accent flex items-center justify-center text-white shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                </div>
                                <span class="text-base text-on-surface-variant font-medium leading-relaxed"><?= htmlspecialchars($r) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                    <?php endif; ?>

                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Strictly Required Skills</h2>
                        <div class="flex flex-wrap gap-2">
                            <?php 
                            $skRes = $conn->query("SELECT s.name FROM job_skills js JOIN skills s ON js.skill_id = s.id WHERE js.job_id = $jobId");
                            while($sk = $skRes->fetch_assoc()): ?>
                            <span class="px-4 py-2 rounded-xl bg-primary/5 text-primary text-[10px] font-bold uppercase tracking-widest border border-primary/10"><?= htmlspecialchars($sk['name']) ?></span>
                            <?php endwhile; ?>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-2xl font-display font-extrabold text-primary mb-5">Benefits</h2>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <?php
                            $benefits = [
                                ['t'=>'Competitive Salary', 'd'=>'Above-market rates for talent.', 'c'=>'primary'],
                                ['t'=>'Health Insurance',   'd'=>'Comprehensive coverage for you and family.',   'c'=>'accent'],
                                ['t'=>'Remote Flexibility',  'd'=>'Work hybrid or remote options available.',           'c'=>'primary'],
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
                </div> <!-- End Description & Benefits Card -->

                <!-- Mobile Apply Button -->
                <div class="lg:hidden">
                    <button onclick="openModal()" class="w-full btn-primary py-5 text-base font-bold flex items-center justify-center gap-2 shadow-xl shadow-primary/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Apply Now
                    </button>
                </div>
            </div> <!-- End lg:col-span-8 -->

            <!-- ===== RIGHT: Sticky Sidebar ===== -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky top-28">

                <!-- AI Compatibility Card -->
                <div class="card overflow-hidden border border-outline-variant/10 bg-white shadow-2xl">
                    <div class="bg-gradient-to-br from-primary to-primary-light p-6 relative overflow-hidden">
                        <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="relative z-10 flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[9px] font-bold text-white/60 uppercase tracking-widest mb-1">Your Compatibility</p>
                                <p class="text-5xl font-display font-extrabold text-white leading-none"><?= $matchScore ?><span class="text-2xl">%</span></p>
                                <p class="text-xs text-accent font-bold mt-1.5">
                                    <?php 
                                    if($matchScore >= 80) echo "Strong Match 🎯";
                                    elseif($matchScore >= 50) echo "Good Potential 🚀";
                                    else echo "Needs Skill Boost 💡";
                                    ?>
                                </p>
                            </div>
                            <div class="relative w-20 h-20 shrink-0">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="3"/>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#FF8C00" stroke-width="3" stroke-dasharray="<?= $matchScore ?>,100" stroke-linecap="round"/>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-white font-black text-sm"><?= $matchScore ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Skill Analysis -->
                    <div class="p-6 border-b border-outline-variant/10">
                        <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-4">Skill-by-Skill Analysis</p>
                        <?php
                        // Fetch Job Skills
                        $jobSkillsRes = $conn->query("SELECT s.id, s.name FROM job_skills js JOIN skills s ON js.skill_id = s.id WHERE js.job_id = $jobId");
                        $jobSkills = [];
                        while($row = $jobSkillsRes->fetch_assoc()) $jobSkills[$row['id']] = $row['name'];

                        // Fetch Seeker Skills
                        $seekerSkills = [];
                        if($seekerId) {
                            $seekerSkillsRes = $conn->query("SELECT skill_id FROM user_skills WHERE user_id = $seekerId");
                            while($row = $seekerSkillsRes->fetch_assoc()) $seekerSkills[] = $row['skill_id'];
                        }

                        $missingSkills = [];
                        foreach ($jobSkills as $sid => $sname): 
                            $isMatch = in_array($sid, $seekerSkills);
                            if(!$isMatch) $missingSkills[] = $sname;
                        ?>
                        <div class="flex items-center gap-3 py-2 border-b border-outline-variant/5 last:border-0">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 <?= $isMatch ? 'bg-green-100 text-green-600' : 'bg-red-50 text-red-400' ?>">
                                <?php if ($isMatch): ?>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                <?php else: ?>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                <?php endif; ?>
                            </div>
                            <span class="flex-1 text-sm font-bold <?= $isMatch ? 'text-primary' : 'text-on-surface-variant/40' ?>"><?= htmlspecialchars($sname) ?></span>
                            <span class="text-[9px] font-bold uppercase tracking-widest <?= $isMatch ? 'text-green-600 bg-green-50' : 'text-red-400 bg-red-50' ?> px-2 py-0.5 rounded">
                                <?= $isMatch ? 'Match' : 'Missing' ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Improve tip -->
                    <?php if(!empty($missingSkills)): ?>
                    <div class="p-5 bg-amber-50 border-b border-amber-100">
                        <p class="text-xs font-bold text-amber-700 mb-2">🚀 Potential Score: 100%</p>
                        <p class="text-[10px] text-amber-600/80 font-medium leading-relaxed">
                            Add <strong><?= htmlspecialchars(implode(', ', array_slice($missingSkills, 0, 2))) ?></strong> to your profile to maximize compatibility.
                        </p>
                        <a href="seeker.php?view=profile" class="mt-3 inline-block text-[9px] font-bold text-accent uppercase tracking-widest hover:underline">Update Profile →</a>
                    </div>
                    <?php endif; ?>

                    <div class="p-6 space-y-3">
                        <?php
                        // Get real application count
                        $appCount = $conn->query("SELECT COUNT(*) as count FROM applications WHERE job_id = $jobId")->fetch_assoc()['count'];
                        // Mock views and days left based on DB data
                        $views = rand(100, 999);
                        $deadline = new DateTime($job['deadline']);
                        $now = new DateTime();
                        $daysLeft = $now->diff($deadline)->format("%a");
                        ?>
                        <button onclick="openModal()" class="w-full btn-primary py-4 text-base font-bold flex items-center justify-center gap-2 shadow-lg shadow-primary/20 hover:scale-[1.02] transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Apply Now
                        </button>
                        <button class="w-full btn-secondary flex items-center justify-center gap-2 py-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                            Save for Later
                        </button>
                        <div class="flex justify-between pt-2 text-xs font-bold uppercase tracking-widest text-on-surface-variant/40">
                            <span><?= $appCount ?> applied</span>
                            <span><?= $views ?> views</span>
                            <span class="text-accent"><?= $daysLeft ?> days left</span>
                        </div>
                    </div>
                </div>

                <!-- About Company -->
                <div class="card overflow-hidden border border-outline-variant/10 bg-white">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=600" class="w-full h-36 object-cover">
                    <div class="p-7">
                        <h3 class="text-lg font-bold text-primary mb-3"><?= htmlspecialchars($job['company_name']) ?></h3>
                        <p class="text-xs font-bold text-accent uppercase tracking-widest mb-3"><?= htmlspecialchars($job['company_industry']) ?></p>
                        <p class="text-sm text-on-surface-variant font-medium leading-relaxed mb-5"><?= htmlspecialchars($job['company_description']) ?></p>
                        <a href="company-profile.php?id=<?= $job['employer_id'] ?>" class="text-sm font-bold text-primary hover:text-accent underline-offset-4 underline transition-colors">View Company Profile →</a>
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
                        <p class="text-xs font-bold text-primary"><?= htmlspecialchars($job['location']) ?></p>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Similar Opportunities -->
        <section class="mt-24">
            <h2 class="text-4xl font-display font-extrabold text-primary mb-10 tracking-tight">Similar Opportunities</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $simQuery = "SELECT j.*, pe.company_name FROM jobs j 
                             JOIN profiles_employer pe ON j.employer_id = pe.user_id 
                             WHERE j.id != $jobId AND j.status = 'Active' 
                             LIMIT 3";
                $simRes = $conn->query($simQuery);
                while($sim = $simRes->fetch_assoc()):
                ?>
                <div class="card p-8 group border border-outline-variant/10 hover:border-primary/20 hover:-translate-y-1 transition-all bg-white cursor-pointer" onclick="window.location='job-details.php?id=<?= $sim['id'] ?>'">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest"><?= htmlspecialchars($sim['type']) ?></span>
                        <span class="text-[9px] font-bold px-2.5 py-1 rounded-full bg-surface-low text-primary">Explore Position</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2 group-hover:text-primary-light transition-colors"><?= htmlspecialchars($sim['title']) ?></h3>
                    <p class="text-sm font-semibold text-on-surface-variant mb-8"><?= htmlspecialchars($sim['company_name']) ?> · <?= htmlspecialchars($sim['location']) ?></p>
                    <div class="flex justify-between items-center pt-6 border-t border-outline-variant/10">
                        <span class="text-[9px] font-bold text-accent uppercase tracking-widest">Active</span>
                        <span class="text-sm font-bold text-primary group-hover:text-accent transition-colors">View →</span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
    </div>
</main>

<script>
function openModal() {
    document.getElementById('apply-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('apply-modal').classList.add('hidden');
    document.body.style.overflow = '';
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
