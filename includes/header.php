<?php include_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOKUBE - Cameroon's Job Portal</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;700;800;900&display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#003366',
                        'primary-light': '#004d99',
                        'primary-dark': '#001a33',
                        accent: '#FF8C00',
                        surface: '#f9f9fe',
                        'surface-low': '#f4f3f8',
                        'surface-lowest': '#ffffff',
                        'on-surface': '#1a1c1f',
                        'on-surface-variant': '#43474f',
                        outline: '#737780',
                        'outline-variant': '#c3c6d1',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    borderRadius: {
                        'xl': '0.75rem',
                        '2xl': '1rem',
                        '3xl': '1.5rem',
                    },
                    boxShadow: {
                        'ambient': '0px 12px 32px rgba(26, 28, 31, 0.04)',
                        'glass': '0 8px 32px 0 rgba(0, 51, 102, 0.05)',
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply font-sans bg-surface text-on-surface antialiased; }
            h1, h2, h3, h4, h5, h6 { @apply font-display font-bold; }
        }
        @layer components {
            .glass {
                @apply bg-surface/80 backdrop-blur-xl border border-white/20 shadow-glass;
            }
            .card {
                @apply bg-surface-lowest rounded-xl shadow-ambient transition-all duration-300 hover:shadow-lg;
            }
            .btn-primary {
                @apply bg-gradient-to-br from-primary to-primary-light text-white font-semibold py-2.5 px-6 rounded-xl transition-all duration-300 hover:opacity-90 active:scale-95 shadow-md;
            }
            .btn-secondary {
                @apply bg-surface-low text-primary font-semibold py-2.5 px-6 rounded-xl transition-all duration-300 hover:bg-white active:scale-95 border border-outline-variant/30;
            }
            .btn-accent {
                @apply bg-accent text-white font-semibold py-2.5 px-6 rounded-xl transition-all duration-300 hover:opacity-90 active:scale-95 shadow-sm;
            }
            .nav-link {
                @apply flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-on-surface-variant hover:bg-white hover:text-primary font-medium;
            }
            .nav-link.active {
                @apply bg-white text-primary shadow-sm;
            }
        }
    </style>
</head>

<body
    class="min-h-[100svh] flex flex-col bg-surface text-on-surface antialiased selection:bg-primary/20 selection:text-primary w-full overflow-x-hidden">