<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

if (!isset($_GET['id'])) {
    header("Location: buy_courses.php");
    exit;
}

$course_id = $_GET['id'];
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$show_prereq_warning = false;
$prereq_course_name = '';
$is_enrolled = false;

try {
    // Fetch Course
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);
    $course = $stmt->fetch();

    if (!$course) {
        die("Course not found.");
    }
    
    // Check if enrolled
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$user_id, $course_id]);
        if ($stmt->fetchColumn() > 0) {
            $is_enrolled = true;
        }

        // Check Prerequisite
        if ($course['pre_requisite_course_id']) {
            // Check if user has enrolled in prereq
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND course_id = ?");
            $stmt->execute([$user_id, $course['pre_requisite_course_id']]);
            $has_prereq = $stmt->fetchColumn() > 0;
            
            if (!$has_prereq) {
                $show_prereq_warning = true;
                // Get prereq name
                $stmt = $pdo->prepare("SELECT title FROM courses WHERE id = ?");
                $stmt->execute([$course['pre_requisite_course_id']]);
                $prereq_course_name = $stmt->fetchColumn();
            }
        }
    }
    
    // Fetch Lessons (for preview)
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_index ASC");
    $stmt->execute([$course_id]);
    $lessons = $stmt->fetchAll();

} catch(PDOException $e) {
    die("Database Error.");
}
?>
<?php include 'includes/header.php'; ?>

<div class="bg-slate-50 min-h-screen pb-12">
    <!-- Course Header -->
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Thumbnail -->
                <div class="w-full md:w-1/3">
                    <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>" class="w-full rounded-xl shadow-lg border border-slate-100" alt="Thumbnail">
                </div>
                
                <!-- Info -->
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-brand-100 text-brand-800 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wide">
                            <?php echo htmlspecialchars($course['difficulty_level']); ?>
                        </span>
                        <?php if($course['pre_requisite_course_id']): ?>
                             <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wide">
                                Prerequisite: <?php echo htmlspecialchars($prereq_course_name); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4"><?php echo htmlspecialchars($course['title']); ?></h1>
                    <p class="text-lg text-slate-600 mb-6"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                    
                    <div class="flex items-center gap-6 text-sm text-slate-500 mb-8">
                         <div class="flex items-center gap-2">
                            <i class="ph ph-user-circle text-xl"></i>
                            <span><?php echo __('instructor'); ?>: <span class="font-semibold text-slate-900"><?php echo htmlspecialchars($course['instructor']); ?></span></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="ph ph-files text-xl"></i>
                            <span><?php echo count($lessons); ?> <?php echo __('lessons'); ?></span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <?php if ($is_enrolled): ?>
                            <a href="my_learning.php" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 shadow-sm md:text-lg">
                                <?php echo __('continue_learning'); ?>
                            </a>
                        <?php else: ?>
                            <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                                <span class="text-3xl font-bold text-slate-900">৳ <?php echo number_format($course['price']); ?></span>
                                
                                <?php if (!$user_id): ?>
                                    <a href="login.php" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 shadow-sm">
                                        <?php echo __('login_to_buy'); ?>
                                    </a>
                                <?php else: ?>
                                    <!-- Buy Button with Alpine Logic for Warning -->
                                    <div x-data="{ showWarning: <?php echo $show_prereq_warning ? 'true' : 'false'; ?>, modalOpen: false }">
                                        <button @click="showWarning ? modalOpen = true : window.location.href='checkout.php?course_id=<?php echo $course['id']; ?>'" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 shadow-sm md:text-lg">
                                            <?php echo __('buy_this_course'); ?>
                                        </button>

                                        <!-- Prerequisite Warning Modal -->
                                        <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
                                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                                <div x-show="modalOpen" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="modalOpen = false"></div>

                                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                                                <div x-show="modalOpen" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                                        <div class="sm:flex sm:items-start">
                                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10">
                                                                <i class="ph ph-warning text-yellow-600 text-xl"></i>
                                                            </div>
                                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                                                    <?php echo __('recommended_prerequisite'); ?>
                                                                </h3>
                                                                <div class="mt-2">
                                                                    <p class="text-sm text-gray-500">
                                                                        You are about to purchase <strong><?php echo htmlspecialchars($course['title']); ?></strong>, but you haven't taken <strong><?php echo htmlspecialchars($prereq_course_name); ?></strong> yet. We highly recommend completing that course first for the best experience.
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                                        <button @click="window.location.href='checkout.php?course_id=<?php echo $course['id']; ?>'" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-brand-600 text-base font-medium text-white hover:bg-brand-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                                            <?php echo __('buy_anyway'); ?>
                                                        </button>
                                                        <button @click="window.location.href='course_details.php?id=<?php echo $course['pre_requisite_course_id']; ?>'" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                            <?php echo __('check_prerequisite'); ?>
                                                        </button>
                                                        <button @click="modalOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-700 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                                            <?php echo __('cancel'); ?>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content Preview -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold text-slate-900 mb-6"><?php echo __('course_content'); ?></h2>
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 divide-y divide-slate-100">
            <?php foreach($lessons as $index => $lesson): ?>
                <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <span class="flex-shrink-0 h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-medium text-sm">
                            <?php echo $index + 1; ?>
                        </span>
                        <div>
                             <h4 class="text-slate-900 font-medium"><?php echo htmlspecialchars($lesson['title']); ?></h4>
                             <p class="text-xs text-slate-500"><?php echo __('video_lesson'); ?></p>
                        </div>
                    </div>
                    <?php if($is_enrolled): ?>
                         <i class="ph ph-check-circle text-brand-500 text-xl"></i>
                    <?php else: ?>
                         <i class="ph ph-lock text-slate-400 text-xl"></i>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>