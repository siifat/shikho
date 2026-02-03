<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch Enrolled Courses
try {
    $stmt = $pdo->prepare("
        SELECT c.*, e.enrollment_date, e.status as enrollment_status 
        FROM enrollments e 
        JOIN courses c ON e.course_id = c.id 
        WHERE e.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $enrolled_courses = $stmt->fetchAll();

} catch(PDOException $e) {
    die("Database Error");
}
?>
<?php include 'includes/header.php'; ?>

<div class="bg-slate-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-slate-900 mb-8"><?php echo __('dashboard'); ?></h1>
        
        <?php if(empty($enrolled_courses)): ?>
            <div class="text-center py-20 bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="text-6xl mb-4">🎓</div>
                <h3 class="text-xl font-medium text-slate-900">No courses enrolled yet.</h3>
                <p class="text-slate-500 mt-2 mb-8">Start your learning journey today!</p>
                <a href="buy_courses.php" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700">
                    Browse Courses
                </a>
            </div>
        <?php else: ?>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach($enrolled_courses as $course): 
                    // Calculate Progress
                    // Total lessons
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lessons WHERE course_id = ?");
                    $stmt->execute([$course['id']]);
                    $total_lessons = $stmt->fetchColumn();

                    // Completed lessons
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM lesson_completions WHERE user_id = ? AND lesson_id IN (SELECT id FROM lessons WHERE course_id = ?)");
                    $stmt->execute([$user_id, $course['id']]);
                    $completed_lessons = $stmt->fetchColumn();

                    $progress = ($total_lessons > 0) ? round(($completed_lessons / $total_lessons) * 100) : 0;
                ?>
                <div class="bg-white rounded-xl shadow border border-slate-100 overflow-hidden flex flex-col">
                    <div class="h-40 overflow-hidden">
                        <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>" class="w-full h-full object-cover" alt="Thumb">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-slate-900 mb-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                         <div class="mt-auto">
                            <div class="flex items-center justify-between text-sm text-slate-500 mb-1">
                                <span><?php echo __('progress'); ?></span>
                                <span class="font-medium text-brand-600"><?php echo $progress; ?>%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 mb-4">
                                <div class="bg-brand-600 h-2 rounded-full transition-all duration-1000" style="width: <?php echo $progress; ?>%"></div>
                            </div>
                            
                            <a href="lesson.php?course_id=<?php echo $course['id']; ?>" class="w-full block text-center bg-brand-600 text-white py-2 rounded-md hover:bg-brand-700 transition-colors font-medium">
                                <?php echo $progress > 0 ? 'Continue Learning' : 'Start Learning'; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>