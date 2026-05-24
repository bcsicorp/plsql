<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - PL/SQL Documentation</title>
    <meta name="description" content="Contact the developer of PL/SQL Documentation.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script>tailwind.config={darkMode:'class'}</script>
    <script src="js/theme.js"></script>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 transition-colors duration-300">

    <!-- Navbar -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-900/80 border-b border-gray-200 dark:border-gray-800">
        <div class="max-w-screen-2xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="index.html" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">PL</span>
                    </div>
                    <span class="font-bold text-lg hidden sm:block">PL/SQL <span class="text-blue-500">Docs</span></span>
                </a>
            </div>
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="index.html" class="hidden md:block text-sm font-medium hover:text-blue-500 transition-colors">Home</a>
                <a href="about.html" class="hidden md:block text-sm font-medium hover:text-blue-500 transition-colors">About</a>
                <a href="contact.php" class="hidden md:block text-sm font-medium text-blue-500 font-bold">Contact</a>
                <button onclick="toggleTheme()" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <svg class="w-5 h-5 theme-icon-moon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg class="w-5 h-5 theme-icon-sun hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </div>
    </nav>

    <div id="sidebar-overlay"></div>

    <div class="pt-16">
        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 animate-fade-in">
            <!-- Breadcrumb -->
            <nav class="breadcrumb flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-8">
                <a href="index.html" class="hover:text-blue-500">Home</a>
                <span>/</span>
                <span class="text-gray-900 dark:text-gray-100 font-medium">Contact</span>
            </nav>

            <h1 class="text-4xl font-extrabold mb-8 gradient-text">Get In Touch</h1>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Contact Form -->
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-8 shadow-sm">
                    <h2 class="text-2xl font-bold mb-6">Send a Message</h2>

                    <?php
                    $success = '';
                    $error = '';

                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $name = htmlspecialchars(trim($_POST['name'] ?? ''));
                        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                        $subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
                        $message = htmlspecialchars(trim($_POST['message'] ?? ''));

                        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                            $error = 'All fields are required.';
                        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $error = 'Please enter a valid email address.';
                        } else {
                            require_once 'php/mailer.php';
                            $result = sendContactEmail($name, $email, $subject, $message);
                            if ($result === true) {
                                $success = 'Your message has been sent successfully! We will get back to you soon.';
                            } else {
                                $error = 'Failed to send message. Please try again later. Error: ' . $result;
                            }
                        }
                    }
                    ?>

                    <?php if ($success): ?>
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg text-green-700 dark:text-green-400 text-sm">
                        <?php echo $success; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-400 text-sm">
                        <?php echo $error; ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="contact.php" class="space-y-6" id="contact-form">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-2">Name <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo isset($name) ? $name : ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                                   placeholder="Your full name">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo isset($email) ? $email : ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                                   placeholder="your@email.com">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium mb-2">Subject <span class="text-red-500">*</span></label>
                            <input type="text" id="subject" name="subject" required
                                   value="<?php echo isset($subject) ? $subject : ''; ?>"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                                   placeholder="Message subject">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium mb-2">Message <span class="text-red-500">*</span></label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors resize-y"
                                      placeholder="Your message..."><?php echo isset($message) ? $message : ''; ?></textarea>
                        </div>
                        <button type="submit"
                                class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all transform hover:scale-[1.02] focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-8 shadow-sm">
                        <h2 class="text-2xl font-bold mb-6">Contact Details</h2>
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">Email</h3>
                                    <a href="mailto:abhay.fsd.dev@gmail.com" class="text-blue-500 hover:underline text-sm">abhay.fsd.dev@gmail.com</a>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">Phone</h3>
                                    <a href="tel:+916200329955" class="text-sm text-gray-600 dark:text-gray-400">+91 6200329955</a>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">Location</h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Hyderabad, India 500055</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-indigo-500" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">LinkedIn</h3>
                                    <a href="https://linkedin.com/in/abhay-kumar" target="_blank" rel="noopener noreferrer" class="text-blue-500 hover:underline text-sm">linkedin.com/in/abhay-kumar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 mt-12">
            <div class="max-w-6xl mx-auto px-6 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center"><span class="text-white font-bold text-sm">PL</span></div>
                            <span class="font-bold text-lg">PL/SQL Docs</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">A comprehensive guide to Oracle PL/SQL programming.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li><a href="index.html" class="hover:text-blue-500">Home</a></li>
                            <li><a href="about.html" class="hover:text-blue-500">About</a></li>
                            <li><a href="contact.php" class="hover:text-blue-500">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Connect</h4>
                        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            <li><a href="https://linkedin.com/in/abhay-kumar" target="_blank" rel="noopener noreferrer" class="hover:text-blue-500">LinkedIn</a></li>
                            <li><a href="https://abhay.bcsicorp.in/" target="_blank" rel="noopener noreferrer" class="hover:text-blue-500">Portfolio</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500 dark:text-gray-400">
                    <p>&copy; 2025 PL/SQL Documentation. Built with HTML + TailwindCSS + PrismJS</p>
                </div>
            </div>
        </footer>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
