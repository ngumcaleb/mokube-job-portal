<?php include 'includes/header.php'; ?>
<?php include 'includes/public-nav.php'; ?>

<?php
// 1. Initialize Filter Variables
$searchTerm = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$locationFilter = isset($_GET['location']) ? $conn->real_escape_string($_GET['location']) : '';
$selectedCategories = isset($_GET['category']) ? $_GET['category'] : [];
$selectedTypes = isset($_GET['type']) ? $_GET['type'] : [];
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : 'latest';

// 2. Build the Dynamic SQL Query
$sql = "SELECT j.*, pe.company_name, pe.company_logo_path, u.status as employer_status 
        FROM jobs j 
        JOIN profiles_employer pe ON j.employer_id = pe.user_id 
        JOIN users u ON pe.user_id = u.id 
        WHERE j.status = 'Active'";

// Keyword Search (Title, Description, Requirements, Category, Type, Salary)
if (!empty($searchTerm)) {
    $sql .= " AND (j.title LIKE '%$searchTerm%' 
                OR j.description LIKE '%$searchTerm%' 
                OR j.requirements LIKE '%$searchTerm%' 
                OR j.category LIKE '%$searchTerm%' 
                OR j.salary_range LIKE '%$searchTerm%')";
}

// Location Filter
if (!empty($locationFilter) && $locationFilter !== 'all') {
    $sql .= " AND j.location = '$locationFilter'";
}

// Category Filters (Array)
if (!empty($selectedCategories)) {
    $categoriesStr = "'" . implode("','", array_map([$conn, 'real_escape_string'], $selectedCategories)) . "'";
    $sql .= " AND j.category IN ($categoriesStr)";
}

// Employment Type Filters (Array)
if (!empty($selectedTypes)) {
    $typesStr = "'" . implode("','", array_map([$conn, 'real_escape_string'], $selectedTypes)) . "'";
    $sql .= " AND j.type IN ($typesStr)";
}

// 3. Apply Sorting
switch ($sortOrder) {
    case 'salary_high':
        // Note: Simple alphabetical sort for salary_range string. 
        // For real numeric sorting, the schema would need to be changed to decimal fields.
        $sql .= " ORDER BY j.salary_range DESC";
        break;
    case 'relevant':
        $sql .= " ORDER BY j.is_featured DESC, j.created_at DESC";
        break;
    case 'latest':
    default:
        $sql .= " ORDER BY j.created_at DESC";
        break;
}

$res = $conn->query($sql);
$totalResults = $res->num_rows;

// 4. Fetch Dynamic Locations for the dropdown
$locRes = $conn->query("SELECT DISTINCT location FROM jobs WHERE status = 'Active' ORDER BY location ASC");
?>

<main class="pt-20 pb-20 bg-surface min-h-screen">

    <!-- Page Hero -->
    <section class="bg-white border-b border-outline-variant/10 py-16 relative overflow-hidden">
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-[100px] -mr-48 -mt-24 pointer-events-none">
        </div>
        <div class="w-full px-6 lg:px-20 relative z-10">
            <p class="text-[10px] font-bold text-accent uppercase tracking-[0.3em] mb-4">ALL OPPORTUNITIES</p>
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-display font-extrabold text-primary mb-8 tracking-tighter">
                Browse Hub Opportunities</h1>

            <!-- Search -->
            <form action="job-listing.php" method="GET" id="searchForm"
                class="max-w-5xl p-2.5 rounded-2xl bg-white shadow-xl border border-outline-variant/10 flex flex-col sm:flex-row gap-2">
                <div
                    class="flex-1 flex items-center px-4 gap-3 bg-surface-low rounded-xl border border-outline-variant/20 focus-within:border-primary transition-all">
                    <svg class="w-5 h-5 text-on-surface-variant/40 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="q" value="<?= htmlspecialchars($searchTerm) ?>" placeholder="Job title, skills or keywords"
                        class="w-full py-4 bg-transparent outline-none font-medium text-primary text-sm placeholder:text-on-surface-variant/40">
                </div>
                <div
                    class="flex-1 flex items-center px-4 gap-3 bg-surface-low rounded-xl border border-outline-variant/20 focus-within:border-primary transition-all">
                    <svg class="w-5 h-5 text-on-surface-variant/40 shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                    </svg>
                    <select name="location"
                        class="w-full py-4 bg-transparent outline-none font-medium text-primary text-sm appearance-none cursor-pointer">
                        <option value="all">All Locations</option>
                        <?php while ($loc = $locRes->fetch_assoc()): ?>
                            <option value="<?= htmlspecialchars($loc['location']) ?>" <?= $locationFilter === $loc['location'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($loc['location']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" class="btn-primary sm:px-12 py-4">Filter Hub</button>
            </form>
        </div>
    </section>

    <!-- Listing Layout -->
    <div class="w-full px-6 lg:px-20 py-12">
        <div class="flex flex-col lg:flex-row gap-10">

            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-72 space-y-8 shrink-0">
                <div class="card p-6">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.25em] mb-5 opacity-60">Job
                        Categories</h3>
                    <div class="space-y-4">
                        <?php
                        $catRes = $conn->query("SELECT category, COUNT(*) as count FROM jobs WHERE status = 'Active' GROUP BY category");
                        if ($catRes->num_rows === 0): ?>
                            <p class="text-[10px] text-on-surface-variant/40 font-bold uppercase italic">No active
                                categories</p>
                        <?php endif;
                        while ($cat = $catRes->fetch_assoc()): 
                            $isChecked = in_array($cat['category'], $selectedCategories);
                        ?>
                            <label class="flex justify-between items-center group cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="category[]" value="<?= htmlspecialchars($cat['category']) ?>"
                                        <?= $isChecked ? 'checked' : '' ?>
                                        onchange="document.getElementById('searchForm').submit()"
                                        class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20">
                                    <span
                                        class="text-sm font-semibold text-on-surface-variant group-hover:text-primary transition-colors"><?= htmlspecialchars($cat['category']) ?></span>
                                </div>
                                <span
                                    class="text-[10px] font-bold text-on-surface-variant/40 bg-surface-low px-2 py-0.5 rounded-full"><?= $cat['count'] ?></span>
                            </label>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="text-[10px] font-bold text-primary uppercase tracking-[0.25em] mb-5 opacity-60">
                        Employment Type</h3>
                    <div class="space-y-4">
                        <?php
                        $typeRes = $conn->query("SELECT type, COUNT(*) as count FROM jobs WHERE status = 'Active' GROUP BY type");
                        while ($type = $typeRes->fetch_assoc()): 
                            $isChecked = in_array($type['type'], $selectedTypes);
                        ?>
                            <label class="flex items-center gap-3 group cursor-pointer justify-between">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="type[]" value="<?= htmlspecialchars($type['type']) ?>"
                                        <?= $isChecked ? 'checked' : '' ?>
                                        onchange="document.getElementById('searchForm').submit()"
                                        class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20">
                                    <span
                                        class="text-sm font-semibold text-on-surface-variant group-hover:text-primary transition-colors"><?= htmlspecialchars($type['type']) ?></span>
                                </div>
                                <span
                                    class="text-[10px] font-bold text-on-surface-variant/40 bg-surface-low px-2 py-0.5 rounded-full"><?= $type['count'] ?></span>
                            </label>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="bg-primary rounded-3xl p-6 text-white relative overflow-hidden">
                    <div
                        class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full blur-2xl pointer-events-none">
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-lg font-display font-bold mb-2">Stay Curated</h3>
                        <p class="text-[10px] text-white/60 font-bold mb-5 uppercase tracking-widest">Get top jobs
                            delivered daily.</p>
                        <input type="email" placeholder="Your Email Address"
                            class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-white/30 text-sm mb-3 outline-none focus:border-white/50 transition-colors">
                        <button
                            class="w-full bg-accent text-white font-bold py-3 rounded-xl text-sm hover:opacity-90 transition-all">Subscribe</button>
                    </div>
                </div>
            </aside>

            <!-- Job Cards List -->
            <section class="flex-1 min-w-0">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <p class="text-sm font-bold text-on-surface-variant/60">Showing <span
                            class="text-primary font-extrabold"><?= $totalResults ?></span> results across Cameroon</p>
                    <div class="flex items-center gap-3">
                        <span class="text-[10px] font-bold text-on-surface-variant/40 uppercase tracking-[0.2em]">Sort
                            By:</span>
                        <select name="sort" form="searchForm" onchange="this.form.submit()"
                            class="bg-white border border-outline-variant/30 rounded-xl px-4 py-2 font-bold text-primary text-sm cursor-pointer outline-none focus:border-primary transition-colors">
                            <option value="latest" <?= $sortOrder === 'latest' ? 'selected' : '' ?>>Latest Posts</option>
                            <option value="salary_high" <?= $sortOrder === 'salary_high' ? 'selected' : '' ?>>Highest Salary</option>
                            <option value="relevant" <?= $sortOrder === 'relevant' ? 'selected' : '' ?>>Most Relevant</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-5">
                    <?php
                    // The query execution moved to the top of the file
                    if ($res->num_rows === 0): ?>
                        <div class="card p-20 text-center border-dashed border-2 border-outline-variant/20">
                            <p class="text-on-surface-variant/40 font-bold uppercase tracking-widest">No active
                                opportunities found</p>
                        </div>
                    <?php endif;

                    while ($job = $res->fetch_assoc()):
                        $logo = !empty($job['company_logo_path']) ? $job['company_logo_path'] : '';
                        $initials = strtoupper(substr($job['company_name'], 0, 2));
                        $is_verified = $job['employer_status'] === 'Verified';
                        ?>
                        <div
                            class="card p-6 md:p-8 group hover:border-primary/10 hover:-translate-y-0.5 transition-all bg-white relative overflow-hidden">
                            <?php if ($job['is_featured']): ?>
                                <div class="absolute top-0 right-0">
                                    <div
                                        class="bg-accent text-white text-[9px] font-black px-6 py-1.5 uppercase tracking-widest transform rotate-45 translate-x-5 -translate-y-2 shadow-xl border-b border-white/20 select-none">
                                        Featured</div>
                                </div>
                            <?php endif; ?>

                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                                <div class="flex items-start md:items-center gap-5 flex-1 min-w-0">
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-surface-low p-2 flex items-center justify-center ring-4 ring-primary/5 shrink-0 overflow-hidden">
                                        <?php if ($logo): ?>
                                            <img src="<?= $logo ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <span class="text-primary font-bold text-xl"><?= $initials ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <h3
                                                class="text-xl font-display font-extrabold text-primary group-hover:text-primary-light transition-colors truncate">
                                                <?= htmlspecialchars($job['title']) ?>
                                            </h3>
                                            <div class="flex gap-2">
                                                <?php
                                                $created = new DateTime($job['created_at']);
                                                $now = new DateTime();
                                                if ($created->diff($now)->days < 3): ?>
                                                    <span
                                                        class="px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-accent text-white shrink-0">New</span>
                                                <?php endif; ?>
                                                <?php if ($is_verified): ?>
                                                    <span
                                                        class="flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-widest bg-blue-50 text-blue-600 border border-blue-100 shrink-0">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        Verified
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div
                                            class="flex flex-wrap items-center gap-4 text-xs font-semibold text-on-surface-variant/60">
                                            <a href="company-profile.php?id=<?= $job['employer_id'] ?>"
                                                class="flex items-center gap-1.5 hover:text-primary transition-colors">
                                                <svg class="w-3.5 h-3.5 text-primary/60" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                                    </path>
                                                </svg>
                                                <?= htmlspecialchars($job['company_name']) ?>
                                            </a>
                                            <span class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-accent" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                <?= htmlspecialchars($job['location']) ?>
                                            </span>
                                            <span
                                                class="px-2.5 py-1 rounded-full bg-surface-low text-[10px] font-bold uppercase tracking-widest"><?= htmlspecialchars($job['type']) ?></span>
                                            <span
                                                class="font-bold text-primary/80"><?= htmlspecialchars($job['salary_range']) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 w-full md:w-auto">
                                    <button
                                        class="p-3 text-on-surface-variant/30 hover:text-accent transition-colors hover:bg-surface-low rounded-xl">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                        </svg>
                                    </button>
                                    <a href="job-details.php?id=<?= $job['id'] ?>"
                                        class="flex-1 md:flex-none btn-primary text-sm py-3.5 px-8 text-center">View
                                        Position</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Load More -->
                <div class="flex justify-center mt-12">
                    <button
                        class="btn-secondary px-14 py-4 flex items-center gap-3 group hover:shadow-lg transition-all">
                        Load More Positions
                        <svg class="w-4 h-4 transform group-hover:translate-y-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                </div>
            </section>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>