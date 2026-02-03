<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>
<nav class="sticky top-0 z-50 bg-white border-b border-slate-200 shadow-sm" x-data="{ mobileMenu: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center cursor-pointer">
                <a href="index.php" class="flex items-center gap-2">
                    <img src="images/logos/shikho-com-logo.png" alt="Shikho.com" class="h-10">
                    <span class="text-xl font-bold tracking-tight text-slate-900">Shikho.com</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'text-brand-600 font-semibold' : 'text-slate-600 hover:text-slate-900'; ?>"><?php echo __('home'); ?></a>
                <a href="buy_courses.php" class="<?php echo $current_page == 'buy_courses.php' ? 'text-brand-600 font-semibold' : 'text-slate-600 hover:text-slate-900'; ?>"><?php echo __('courses'); ?></a>
                <a href="help.php" class="<?php echo $current_page == 'help.php' ? 'text-brand-600 font-semibold' : 'text-slate-600 hover:text-slate-900'; ?>">Help</a>
                
                <?php if ($is_logged_in): ?>
                    <a href="my_learning.php" class="<?php echo $current_page == 'my_learning.php' ? 'text-brand-600 font-semibold' : 'text-slate-600 hover:text-slate-900'; ?>"><?php echo __('dashboard'); ?></a>
                <?php endif; ?>

                <!-- Language Toggle -->
                <div class="border-l pl-6 border-slate-200 flex items-center gap-2">
                    <a href="?lang=en" class="<?php echo $lang == 'en' ? 'font-bold text-slate-900' : 'text-slate-400 hover:text-slate-600'; ?>">EN</a>
                    <span class="text-slate-300">|</span>
                    <a href="?lang=bn" class="<?php echo $lang == 'bn' ? 'font-bold text-slate-900' : 'text-slate-400 hover:text-slate-600'; ?>">বাংলা</a>
                </div>

                <!-- Auth Buttons -->
                <?php if ($is_logged_in): ?>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 focus:outline-none">
                            <span class="font-medium text-slate-700"><?php echo htmlspecialchars($user_name); ?></span>
                            <i class="ph ph-caret-down text-slate-400"></i>
                        </button>
                        <div x-show="open" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-slate-100 z-50" x-cloak>
                            <a href="profile.php" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"><?php echo __('profile'); ?></a>
                            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-slate-50"><?php echo __('logout'); ?></a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="text-slate-600 hover:text-slate-900 font-medium"><?php echo __('login'); ?></a>
                    <a href="register.php" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg font-medium transition-colors shadow-sm shadow-brand-200">
                        <?php echo __('register'); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button @click="mobileMenu = !mobileMenu" class="text-slate-500 hover:text-slate-700 p-2">
                    <i class="ph ph-list text-2xl"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Dropdown -->
    <div x-show="mobileMenu" x-collapse class="md:hidden bg-white border-b border-slate-100">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="index.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md"><?php echo __('home'); ?></a>
            <a href="buy_courses.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md"><?php echo __('courses'); ?></a>
            <a href="help.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md">Help</a>
            <?php if ($is_logged_in): ?>
                <a href="my_learning.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md"><?php echo __('dashboard'); ?></a>
                <a href="profile.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md"><?php echo __('profile'); ?></a>
                <a href="logout.php" class="block px-3 py-2 text-base font-medium text-red-600 hover:bg-slate-50 rounded-md"><?php echo __('logout'); ?></a>
            <?php else: ?>
                <a href="login.php" class="block px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-md"><?php echo __('login'); ?></a>
                <a href="register.php" class="block px-3 py-2 text-base font-medium text-brand-600 hover:bg-slate-50 rounded-md"><?php echo __('register'); ?></a>
            <?php endif; ?>
            <div class="flex gap-4 px-3 py-2 border-t border-slate-100 mt-2">
                <a href="?lang=en" class="<?php echo $lang == 'en' ? 'font-bold' : 'text-slate-500'; ?>">EN</a>
                <a href="?lang=bn" class="<?php echo $lang == 'bn' ? 'font-bold' : 'text-slate-500'; ?>">বাংলা</a>
            </div>
        </div>
    </div>
</nav>