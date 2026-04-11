<?php 
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'candidate';
    $terms = isset($_POST['terms']);

    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!$terms) {
        $error = "You must agree to the Mandate and Privacy Logic.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashedPass = password_hash($password, PASSWORD_DEFAULT);
            $status = 'Pending';
            
            $conn->begin_transaction();
            try {
                // Insert user
                $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $email, $hashedPass, $role, $status);
                $stmt->execute();
                $userId = $conn->insert_id;

                // Create profile based on role
                if ($role === 'candidate') {
                    $stmt = $conn->prepare("INSERT INTO profiles_candidate (user_id) VALUES (?)");
                    $stmt->bind_param("i", $userId);
                } else {
                    $stmt = $conn->prepare("INSERT INTO profiles_employer (user_id, company_name) VALUES (?, ?)");
                    $stmt->bind_param("is", $userId, $name);
                }
                $stmt->execute();

                $conn->commit();
                $success = "Account constructed successfully. Redirecting to login...";
                header("refresh:2;url=login.php");
            } catch (Exception $e) {
                $conn->rollback();
                $error = "An error occurred: " . $e->getMessage();
            }
        }
    }
}

include 'includes/header.php'; 
?>

<main class="flex-1 flex flex-col md:flex-row min-h-screen bg-white">
    <!-- Left Section: Branding & Selling Points (Hidden on Mobile) -->
    <section class="hidden md:flex w-full md:w-5/12 lg:w-[45%] bg-primary p-10 lg:p-20 flex-col justify-between text-white relative overflow-hidden shrink-0">
        <!-- Abstract Background Shape -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-primary-light rounded-full blur-[120px] -mr-48 -mt-48 opacity-40"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-accent rounded-full blur-[140px] -ml-40 -mb-40 opacity-20"></div>

        <div class="relative z-10">
            <a href="index.php" class="flex flex-col mb-12 transition-transform hover:scale-105 origin-left">
                <span class="text-3xl font-display font-extrabold tracking-tight">MOKUBE</span>
                <span class="text-[10px] font-medium tracking-widest uppercase opacity-70">Cameroon's Job Portal</span>
            </a>

            <h1 class="text-4xl lg:text-5xl font-display font-extrabold leading-[1.1] mb-6 tracking-tighter">
                Curating the next generation of <span class="text-accent italic">architectural</span> excellence.
            </h1>
            <p class="text-base text-white/70 max-w-sm font-medium leading-relaxed">
                Join the elite network of career-driven creators and step into a workspace designed for your growth.
            </p>
        </div>

        <div class="relative z-10 space-y-6">
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 rounded-xl bg-accent flex items-center justify-center shadow-lg shadow-accent/20 shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold mb-1 hover:text-accent transition-colors cursor-pointer">Elite Curation</h3>
                    <p class="text-xs text-white/60 leading-relaxed max-w-[240px]">Every job and candidate is manually reviewed for structural integrity.</p>
                </div>
            </div>
            <div class="flex items-start gap-5">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md border border-white/10 shrink-0">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold mb-1 hover:text-accent transition-colors cursor-pointer">Structural Design</h3>
                    <p class="text-xs text-white/60 leading-relaxed max-w-[240px]">Our platform is built to reflect the precision and artistry of your craft.</p>
                </div>
            </div>
        </div>
        
        <p class="relative z-10 text-[10px] text-white/40 font-bold tracking-widest uppercase">© 2024 MOKUBE ARCHITECTURAL CURATION</p>
    </section>

    <!-- Right Section: Registration Form -->
    <section class="flex-1 flex flex-col justify-center items-center py-12 px-8 md:px-12 lg:px-20 bg-surface min-h-screen">
        <div class="w-full max-w-[500px] space-y-8 animate-fade-in">
            <div class="text-center">
                <h2 class="text-4xl font-display font-extrabold text-primary mb-3 tracking-tight">Create Account</h2>
                <p class="text-on-surface-variant font-medium text-base italic opacity-80">Step into a workspace designed for architectural growth.</p>
            </div>

            <?php if ($error): ?>
                <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-bold text-center">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="p-4 rounded-xl bg-green-50 border border-green-100 text-green-600 text-sm font-bold text-center">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <!-- Path Selection -->
            <div class="space-y-4">
                <p class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Select Your Protocol</p>
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" onclick="setRole('candidate')" id="btn-candidate" class="role-btn flex flex-col items-center p-6 rounded-2xl bg-primary text-white shadow-xl shadow-primary/20 ring-4 ring-primary/5 transition-all text-center group">
                        <svg class="w-7 h-7 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l9-5-9-5-9 5 9 5zm0 0v6m0 0l9-5-9-5-9 5 9 5z"></path></svg>
                        <span class="font-bold text-base">Job Seeker</span>
                        <span class="text-[9px] font-bold uppercase tracking-widest opacity-60 mt-1">Student / Graduate</span>
                    </button>
                    <button type="button" onclick="setRole('employer')" id="btn-employer" class="role-btn flex flex-col items-center p-6 rounded-2xl bg-white border border-outline-variant/30 text-on-surface hover:bg-white hover:border-primary hover:shadow-lg transition-all text-center group">
                        <svg class="w-7 h-7 mb-3 text-on-surface-variant/20 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span class="font-bold text-base text-primary">Employer</span>
                        <span class="text-[9px] font-bold uppercase tracking-widest opacity-60 mt-1">Company / Studio</span>
                    </button>
                </div>
            </div>

            <form method="POST" action="register.php" class="space-y-6">
                <input type="hidden" name="role" id="role-input" value="candidate">
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Identity Location (Name)</label>
                        <input type="text" name="name" required placeholder="e.g. A. Sterling" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20 placeholder-on-surface-variant/30">
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Digital Identity (Email)</label>
                        <input type="email" name="email" required placeholder="e.g. alex@studio.cm" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20 placeholder-on-surface-variant/30">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Security Matrix (Password)</label>
                    <div class="relative">
                        <input type="password" name="password" required value="" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium text-primary shadow-sm hover:border-primary/20">
                    </div>
                </div>

                <div class="flex items-center gap-3 ml-1 pb-2 pt-2">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="terms" id="terms" class="w-5 h-5 rounded border-outline-variant bg-white text-primary focus:ring-primary/20 cursor-pointer shadow-sm">
                    </div>
                    <label for="terms" class="text-[11px] font-bold text-on-surface-variant leading-relaxed cursor-pointer">
                        I confirm adherence to the <a href="#" class="text-primary hover:underline">Mandate</a> and <a href="#" class="text-primary hover:underline">Privacy Logic</a>.
                    </label>
                </div>

                <button type="submit" class="w-full btn-primary py-4 text-base font-bold tracking-tight flex items-center justify-center gap-3 shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all">
                    Construct Profile
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </form>

            <div class="flex items-center justify-between pt-8 border-t border-outline-variant/10">
                <p class="text-xs font-bold text-on-surface-variant/60 italic leading-none">Already part of the network?</p>
                <a href="login.php" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-[10px] uppercase tracking-widest hover:scale-105 transition-all shadow-md shadow-primary/20">Sign In</a>
            </div>
        </div>
    </section>
</main>

<script>
function setRole(role) {
    document.getElementById('role-input').value = role;
    
    // Reset styles
    document.querySelectorAll('.role-btn').forEach(btn => {
        btn.classList.replace('bg-primary', 'bg-white');
        btn.classList.replace('text-white', 'text-on-surface');
        btn.classList.add('border', 'border-outline-variant/30');
        btn.classList.remove('shadow-xl', 'shadow-primary/20', 'ring-4', 'ring-primary/5');
        
        const svg = btn.querySelector('svg');
        svg.classList.add('text-on-surface-variant/20');
        svg.classList.remove('text-white');
    });
    
    // Apply active styles
    const activeBtn = document.getElementById('btn-' + role);
    activeBtn.classList.replace('bg-white', 'bg-primary');
    activeBtn.classList.replace('text-on-surface', 'text-white');
    activeBtn.classList.remove('border', 'border-outline-variant/30');
    activeBtn.classList.add('shadow-xl', 'shadow-primary/20', 'ring-4', 'ring-primary/5');
    
    const activeSvg = activeBtn.querySelector('svg');
    activeSvg.classList.remove('text-on-surface-variant/20');
    activeSvg.classList.add('text-white');
}
</script>

</body>
</html>
