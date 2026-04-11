<?php 
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password_hash, role, status FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password_hash'])) {
                // Update last login
                $stmt = $conn->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?");
                $stmt->bind_param("i", $user['id']);
                $stmt->execute();

                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status'];

                // Redirect mapping: candidate -> seeker
                $redirectPage = ($user['role'] === 'candidate') ? 'seeker.php' : $user['role'] . '.php';
                header("Location: " . $redirectPage);
                exit();
            } else {
                $error = "Invalid security matrix (Password).";
            }
        } else {
            $error = "Identity token (Email) not found.";
        }
    }
}

include 'includes/header.php'; 
?>

<main class="flex-1 flex flex-col md:flex-row min-h-screen bg-white">
    <!-- Left Section: Branding & Visuals (Hidden on Mobile) -->
    <section class="hidden md:flex w-full md:w-5/12 lg:w-[45%] bg-primary p-10 lg:p-20 flex-col justify-between text-white relative overflow-hidden shrink-0">
        <!-- Abstract Background Shape -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-primary-light rounded-full blur-[120px] -mr-48 -mt-48 opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-accent rounded-full blur-[140px] -ml-48 -mb-48 opacity-20"></div>

        <div class="relative z-10">
            <a href="index.php" class="flex flex-col mb-12 transition-transform hover:scale-105 origin-left">
                <span class="text-3xl font-display font-extrabold tracking-tight">MOKUBE</span>
                <span class="text-[10px] font-medium tracking-widest uppercase opacity-70">Cameroon's Job Portal</span>
            </a>

            <h1 class="text-4xl lg:text-5xl font-display font-extrabold leading-[1.1] mb-6 tracking-tighter">
                Connect with your <span class="text-accent italic">professional</span> future.
            </h1>
            <p class="text-base text-white/70 max-w-sm font-medium leading-relaxed">
                The curated center for Cameroon's business elite and top-tier talent to build exceptional careers.
            </p>
        </div>

        <div class="relative z-10 space-y-6">
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md border border-white/10 text-accent">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base hover:text-accent transition-colors cursor-pointer">Verified Hubs</h3>
                    <p class="text-xs text-white/60">Manually curated professional opportunities</p>
                </div>
            </div>
            <div class="flex items-center gap-5">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md border border-white/10 text-accent">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path><path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.59.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base hover:text-accent transition-colors cursor-pointer">Direct Access</h3>
                    <p class="text-xs text-white/60">Connect instantly with verified employers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Right Section: Login Form -->
    <section class="flex-1 flex flex-col justify-center items-center py-12 px-8 md:px-12 lg:px-20 bg-surface min-h-screen">
        <div class="w-full max-w-[480px] space-y-8 animate-fade-in">
            <div class="text-center">
                <h2 class="text-4xl font-display font-extrabold text-primary mb-3 tracking-tight">Welcome Back</h2>
                <p class="text-on-surface-variant font-medium text-base italic opacity-80">Enter your credentials to access the hub.</p>
            </div>

            <?php if ($error): ?>
                <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-bold text-center">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-8">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em] ml-1 opacity-70">Email Identity</label>
                        <input type="email" name="email" required placeholder="e.g. contact@domain.cm" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium shadow-sm hover:border-primary/20 placeholder-on-surface-variant/30 text-primary">
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center ml-1 opacity-70">
                            <label class="text-[11px] font-bold text-primary uppercase tracking-[0.1em]">Secret Key</label>
                            <a href="#" class="text-[10px] font-bold text-accent hover:text-primary transition-colors uppercase tracking-widest hidden sm:block">Forgot?</a>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" required value="" class="w-full px-5 py-4 rounded-xl bg-white border border-outline-variant/30 focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all outline-none text-base font-medium shadow-sm hover:border-primary/20 text-primary">
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 ml-1 mb-6 mt-4">
                    <div class="relative flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="w-5 h-5 rounded border-outline-variant bg-white text-primary focus:ring-primary/20 cursor-pointer shadow-sm">
                    </div>
                    <label for="remember" class="text-[13px] font-bold text-on-surface-variant cursor-pointer">Keep me signed in</label>
                </div>

                <button type="submit" class="w-full btn-primary py-4 text-base font-bold tracking-tight flex items-center justify-center gap-3 shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all">
                    Sign In
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </form>

            <div class="relative py-5">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-outline-variant/20"></div></div>
                <div class="relative flex justify-center text-[10px] uppercase tracking-[0.2em] font-bold text-on-surface-variant/40"><span class="bg-surface px-4">New to MOKUBE Hub?</span></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="register.php" class="flex items-center justify-start gap-3 p-4 px-5 rounded-2xl bg-white border border-outline-variant/30 hover:border-primary hover:shadow-lg transition-all group cursor-pointer shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-primary text-[13px]">Join as Seeker</p>
                        <p class="text-[9px] text-on-surface-variant/50 uppercase tracking-widest font-bold mt-0.5">Students / Talent</p>
                    </div>
                </a>
                <a href="register.php" class="flex items-center justify-start gap-3 p-4 px-5 rounded-2xl bg-white border border-outline-variant/30 hover:border-accent hover:shadow-lg transition-all group cursor-pointer shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-accent/5 flex items-center justify-center text-accent group-hover:bg-accent group-hover:text-white transition-all shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-accent text-[13px]">Join as Employer</p>
                        <p class="text-[9px] text-on-surface-variant/50 uppercase tracking-widest font-bold mt-0.5">Companies / Studios</p>
                    </div>
                </a>
            </div>

            <p class="text-center text-[10px] text-on-surface-variant/40 leading-none font-bold uppercase tracking-[0.2em] pt-6 pb-4">
                © 2024 MOKUBE ARCHITECTURAL CURATION
            </p>
        </div>
    </section>
</main>
</body>
</html>
