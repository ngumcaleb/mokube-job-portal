<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
include 'includes/public-nav.php';

$companyId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Fetch Company & Employer Details
$stmt = $conn->prepare("SELECT pe.*, u.name as admin_name, u.email as admin_email, u.status, u.location as user_loc, u.created_at as joined_at, u.avatar_path
                        FROM profiles_employer pe 
                        JOIN users u ON pe.user_id = u.id 
                        WHERE pe.user_id = ?");
$stmt->bind_param("i", $companyId);
$stmt->execute();
$company = $stmt->get_result()->fetch_assoc();

if (!$company) {
    echo "<script>window.location='job-listing.php';</script>";
    exit;
}

// Stats
$jobCountQuery = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE employer_id = $companyId AND status = 'Active'");
$jobCount = $jobCountQuery ? $jobCountQuery->fetch_assoc()['count'] : 0;

$totalAppsQuery = $conn->query("SELECT COUNT(*) as count FROM applications a JOIN jobs j ON a.job_id = j.id WHERE j.employer_id = $companyId");
$totalApps = $totalAppsQuery ? $totalAppsQuery->fetch_assoc()['count'] : 0;
?>

<main class="pt-20 pb-20 bg-surface min-h-screen">

    <!-- Company Hero -->
    <section class="bg-white border-b border-outline-variant/10 py-16 relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/5 rounded-full blur-[120px] -mr-64 -mt-32 pointer-events-none">
        </div>
        <div class="w-full px-6 lg:px-20 relative z-10">
            <div class="flex flex-col lg:flex-row gap-10 items-start lg:items-center">
                <div
                    class="w-32 h-32 rounded-[2.5rem] bg-surface-low p-5 flex items-center justify-center ring-[12px] ring-primary/5 shrink-0 overflow-hidden">
                    <?php if (!empty($company['company_logo_path'])): ?>
                        <img src="<?= $company['company_logo_path'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span
                            class="text-primary font-bold text-4xl"><?= strtoupper(substr($company['company_name'], 0, 2)) ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-4 mb-4">
                        <?php if ($company['status'] === 'Verified'): ?>
                            <span
                                class="flex items-center gap-1.5 px-4 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-blue-50 text-blue-600 border border-blue-100 shadow-sm">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Verified Recruiter
                            </span>
                        <?php endif; ?>
                        <span
                            class="text-[10px] font-bold text-accent uppercase tracking-[0.3em]"><?= htmlspecialchars($company['company_industry']) ?></span>
                    </div>
                    <h1 class="text-4xl lg:text-7xl font-display font-extrabold text-primary mb-4 tracking-tighter">
                        <?= htmlspecialchars($company['company_name']) ?></h1>
                    <div class="flex flex-wrap gap-6 text-sm font-bold text-on-surface-variant/60">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <?= htmlspecialchars($company['location']) ?>
                        </span>
                        <?php if ($company['company_website']): ?>
                            <a href="<?= $company['company_website'] ?>" target="_blank"
                                class="flex items-center gap-2 hover:text-primary transition-colors">
                                <svg class="w-5 h-5 text-primary/40" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                Official Website
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex gap-4 lg:self-end">
                    <div
                        class="bg-surface-low rounded-[2rem] p-6 text-center min-w-[120px] border border-outline-variant/10 shadow-sm">
                        <p class="text-3xl font-display font-extrabold text-primary leading-none mb-1"><?= $jobCount ?>
                        </p>
                        <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest">Active Jobs
                        </p>
                    </div>
                    <div class="bg-primary rounded-[2rem] p-6 text-center min-w-[120px] shadow-xl shadow-primary/20">
                        <p class="text-3xl font-display font-extrabold text-white leading-none mb-1"><?= $totalApps ?>
                        </p>
                        <p class="text-[9px] font-bold text-white/40 uppercase tracking-widest">Applicants</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Grid -->
    <div class="w-full px-6 lg:px-20 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-12">

                <!-- About -->
                <section>
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.3em] mb-6 opacity-60">Company
                        Intelligence</h3>
                    <div class="prose prose-slate max-w-none">
                        <p class="text-xl font-medium text-primary leading-relaxed mb-6">
                            <?= htmlspecialchars($company['company_name']) ?> is an established leader in the
                            <?= htmlspecialchars($company['company_industry']) ?> sector, currently scaling its presence
                            through MOKUBE's curated hub.</p>
                        <div class="text-on-surface-variant/80 font-medium leading-[1.8] space-y-4">
                            <?= nl2br(htmlspecialchars($company['company_description'])) ?>
                        </div>
                    </div>
                </section>

                <!-- Portfolio of Roles -->
                <section>
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.3em] opacity-60">Active
                            Portfolio</h3>
                        <span
                            class="bg-primary/5 text-primary text-[10px] font-bold px-3 py-1 rounded-lg"><?= $jobCount ?>
                            Openings</span>
                    </div>

                    <div class="space-y-4">
                        <?php
                        $ops = $conn->query("SELECT * FROM jobs WHERE employer_id = $companyId AND status = 'Active' ORDER BY created_at DESC");
                        while ($op = $ops->fetch_assoc()): ?>
                            <a href="job-details.php?id=<?= $op['id'] ?>"
                                class="card p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:border-primary/20 transition-all group group bg-white shadow-sm">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h4
                                            class="text-lg font-display font-extrabold text-primary group-hover:text-primary-light transition-colors">
                                            <?= htmlspecialchars($op['title']) ?></h4>
                                        <?php if ($op['is_featured']): ?>
                                            <span
                                                class="text-[8px] font-bold uppercase tracking-widest px-2 py-0.5 rounded bg-accent/10 text-accent">Featured</span>
                                        <?php endif; ?>
                                    </div>
                                    <div
                                        class="flex items-center gap-4 text-[10px] font-bold text-on-surface-variant/40 uppercase tracking-widest">
                                        <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                </path>
                                            </svg><?= htmlspecialchars($op['location']) ?></span>
                                        <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg><?= htmlspecialchars($op['type']) ?></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <p class="text-sm font-bold text-primary"><?= htmlspecialchars($op['salary_range']) ?>
                                    </p>
                                    <span
                                        class="w-10 h-10 rounded-full bg-surface-low text-primary flex items-center justify-center transform group-hover:translate-x-1 transition-transform">→</span>
                                </div>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-8">

                <!-- Quick Contact -->
                <div class="card p-8 bg-white border border-outline-variant/10">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.3em] mb-6 opacity-60">Corporate
                        Context</h3>

                    <div class="space-y-6">
                        <div>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-1.5">
                                Primary Contact</p>
                            <p class="text-sm font-bold text-primary"><?= htmlspecialchars($company['admin_name']) ?>
                            </p>
                            <p class="text-xs font-medium text-on-surface-variant/60">
                                <?= htmlspecialchars($company['admin_email']) ?></p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-1.5">
                                Official Locale</p>
                            <p class="text-sm font-bold text-primary"><?= htmlspecialchars($company['location']) ?></p>
                            <p class="text-xs font-medium text-on-surface-variant/60">Registered Republic of Cameroon
                            </p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold text-on-surface-variant/40 uppercase tracking-widest mb-1.5">
                                Hub Tenure</p>
                            <p class="text-sm font-bold text-primary">Member since
                                <?= date('M Y', strtotime($company['joined_at'])) ?></p>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-outline-variant/10 space-y-3">
                        <button class="w-full btn-primary py-4 text-sm font-bold shadow-lg shadow-primary/20">Follow
                            Company Updates</button>
                        <a href="mailto:<?= $company['admin_email'] ?>"
                            class="block w-full text-center py-4 text-xs font-bold text-primary uppercase tracking-widest hover:bg-surface-low rounded-2xl transition-all">Send
                            Inquiry</a>
                    </div>
                </div>

                <!-- Trusted Infrastructure -->
                <div
                    class="card p-8 bg-gradient-to-br from-primary to-primary-light text-white relative overflow-hidden">
                    <div
                        class="absolute -top-10 -right-10 w-40 h-40 bg-white/5 rounded-full blur-3xl pointer-events-none">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center mb-6 border border-white/20">
                            <svg class="w-6 h-6 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4
                            class="text-xl font-display font-extrabold mb-2 underline decoration-accent decoration-4 underline-offset-4">
                            Secured Presence</h4>
                        <p class="text-xs text-white/60 font-medium leading-relaxed mb-6">MOKUBE's verification protocol
                            guarantees that this employer is a legitimate operational entity within the Cameroon market.
                        </p>
                        <div class="flex items-center gap-2">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full border-2 border-primary bg-accent/20"></div>
                                <div class="w-8 h-8 rounded-full border-2 border-primary bg-primary/40"></div>
                                <div class="w-8 h-8 rounded-full border-2 border-primary bg-primary-light"></div>
                            </div>
                            <span class="text-[9px] font-bold uppercase tracking-widest text-accent">TRUSTED BY 500+
                                SEEKERS</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>