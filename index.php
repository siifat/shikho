<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';
?>
<?php include 'includes/header.php'; ?>

<!-- HERO SECTION -->
<div class="relative overflow-hidden bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>

            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline"><?php echo __('hero_title'); ?></span>
                        <span class="block text-brand-600 xl:inline">with Shikho.com</span>
                    </h1>
                    <p class="mt-3 text-base text-slate-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        <?php echo __('hero_subtitle'); ?> <?php echo __('master_skills'); ?>
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="buy_courses.php" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 md:py-4 md:text-lg md:px-10">
                                <?php echo __('browse_courses'); ?>
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="#featured" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-brand-700 bg-brand-100 hover:bg-brand-200 md:py-4 md:text-lg md:px-10">
                                <?php echo __('featured_courses'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-slate-50 flex items-center justify-center overflow-hidden">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Student learning online">
    </div>
</div>

<!-- FEATURED COURSES -->
<div id="featured" class="bg-slate-50 py-16 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                <?php echo __('featured_courses'); ?>
            </h2>
            <p class="mt-4 max-w-2xl text-xl text-slate-500 mx-auto">
                <?php echo __('discover_popular_courses'); ?>
            </p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <?php
            // Fetch featured courses (random 3 for demo)
            try {
                $stmt = $pdo->query("SELECT * FROM courses ORDER BY RANDOM() LIMIT 3");
                while ($course = $stmt->fetch()) {
                    ?>
                    <div class="bg-white overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300 flex flex-col">
                        <div class="h-48 w-full overflow-hidden">
                            <img class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500" src="<?php echo htmlspecialchars($course['thumbnail']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <div class="flex items-center justify-between mb-2">
                                <span class="px-3 py-1 bg-brand-100 text-brand-800 text-xs font-semibold rounded-full"><?php echo htmlspecialchars($course['difficulty_level']); ?></span>
                                <span class="text-slate-500 text-sm flex items-center gap-1">
                                    <i class="ph ph-video-camera"></i> 
                                    <?php 
                                        // Count lessons
                                        $l_stmt = $pdo->prepare("SELECT COUNT(*) FROM lessons WHERE course_id = ?");
                                        $l_stmt->execute([$course['id']]);
                                        echo $l_stmt->fetchColumn() . " " . __('lessons');
                                    ?>
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="text-slate-600 text-sm mb-4 line-clamp-2"><?php echo htmlspecialchars($course['description']); ?></p>
                            
                            <div class="mt-auto flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-slate-500"><?php echo __('instructor'); ?></p>
                                    <p class="font-medium text-slate-900"><?php echo htmlspecialchars($course['instructor']); ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-slate-500"><?php echo __('price'); ?></p>
                                    <p class="text-lg font-bold text-brand-600">৳ <?php echo number_format($course['price']); ?></p>
                                </div>
                            </div>
                            
                            <a href="course_details.php?id=<?php echo $course['id']; ?>" class="mt-6 w-full block text-center bg-slate-900 text-white py-2 rounded-md hover:bg-slate-800 transition-colors font-medium">
                                <?php echo __('view_details'); ?>
                            </a>
                        </div>
                    </div>
                    <?php
                }
            } catch (PDOException $e) {
                echo "<p class='text-red-500'>Error loading courses. Please run setup_database.php first.</p>";
            }
            ?>
        </div>
        
        <div class="mt-12 text-center">
            <a href="buy_courses.php" class="text-brand-600 font-semibold hover:text-brand-700 flex items-center justify-center gap-2">
                <?php echo __('see_all_courses'); ?> <i class="ph ph-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- STATS SECTION -->
<div class="bg-brand-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">10k+</div>
                <div class="text-brand-200"><?php echo __('active_students'); ?></div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">50+</div>
                <div class="text-brand-200"><?php echo __('expert_courses'); ?></div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">100+</div>
                <div class="text-brand-200"><?php echo __('instructors'); ?></div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">4.9</div>
                <div class="text-brand-200"><?php echo __('average_rating'); ?></div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>