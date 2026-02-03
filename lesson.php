<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['course_id'])) {
    header("Location: my_learning.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = intval($_GET['course_id']);
$current_lesson_id = isset($_GET['lesson_id']) ? intval($_GET['lesson_id']) : null;

// Verify Enrollment
$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);
if ($stmt->fetchColumn() == 0) {
    header("Location: buy_courses.php");
    exit;
}

// Fetch Course Info
$stmt = $pdo->prepare("SELECT title FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course_title = $stmt->fetchColumn();

// Fetch Lessons
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY order_index ASC");
$stmt->execute([$course_id]);
$lessons = $stmt->fetchAll();

// Determine Completions and Locks
$completed_lesson_ids = [];
$stmt = $pdo->prepare("SELECT lesson_id FROM lesson_completions WHERE user_id = ?");
$stmt->execute([$user_id]);
while($row = $stmt->fetch()) {
    $completed_lesson_ids[] = $row['lesson_id'];
}

$unlocked_lesson_ids = [];
$first_lesson = true;
$previous_completed = true; 

foreach ($lessons as $lesson) {
    if ($first_lesson || $previous_completed) {
        $unlocked_lesson_ids[] = $lesson['id'];
    }
    
    if (in_array($lesson['id'], $completed_lesson_ids)) {
        $previous_completed = true;
    } else {
        $previous_completed = false;
    }
    $first_lesson = false;
}

// Determine Active Lesson
if (!$current_lesson_id) {
    // Default to first incomplete or last unlocked
    foreach ($lessons as $lesson) {
        if (!in_array($lesson['id'], $completed_lesson_ids)) {
            $current_lesson_id = $lesson['id'];
            break;
        }
    }
    if (!$current_lesson_id) {
        // All completed, go to last
        $current_lesson_id = end($lessons)['id'];
    }
}

// Check if current lesson is valid and unlocked
if (!in_array($current_lesson_id, $unlocked_lesson_ids)) {
    // Redirect to safe lesson
    header("Location: lesson.php?course_id=$course_id"); // Will resolve to default
    exit;
}

// Check if current lesson is completed
$is_current_completed = in_array($current_lesson_id, $completed_lesson_ids);

// Fetch Current Lesson Data
$current_lesson = null;
$next_lesson_id = null;
foreach ($lessons as $index => $l) {
    if ($l['id'] == $current_lesson_id) {
        $current_lesson = $l;
        if (isset($lessons[$index + 1])) {
            $next_lesson_id = $lessons[$index + 1]['id'];
        }
        break;
    }
}

// Fetch Quiz
$stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE lesson_id = ?");
$stmt->execute([$current_lesson_id]);
$quiz_questions = $stmt->fetchAll();

// Handle Quiz Submission
$quiz_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    $score = 0;
    $total = count($quiz_questions);
    
    foreach ($quiz_questions as $q) {
        if (isset($_POST['q_' . $q['id']]) && $_POST['q_' . $q['id']] == $q['correct_option']) {
            $score++;
        }
    }
    
    $percentage = ($total > 0) ? ($score / $total) * 100 : 0;
    $passed = $percentage >= 60;
    
    $quiz_result = [
        'score' => $score,
        'total' => $total,
        'percentage' => $percentage,
        'passed' => $passed
    ];

    if ($passed && !$is_current_completed) {
        // Record completion
        $stmt = $pdo->prepare("INSERT INTO lesson_completions (user_id, lesson_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $current_lesson_id]);
        
        // Award points (50)
        $stmt = $pdo->prepare("UPDATE users SET points = points + 50 WHERE id = ?");
        $stmt->execute([$user_id]);
        
        $is_current_completed = true;
        // Refresh unlocked list logic locally or reload page?
        // Let's reload to update sidebar status
        header("Location: lesson.php?course_id=$course_id&lesson_id=$current_lesson_id&success=1");
        exit;
    }
}

// Check for success param
if (isset($_GET['success'])) {
    $quiz_result = ['passed' => true, 'just_completed' => true];
}

?>
<?php include 'includes/header.php'; ?>

<div class="flex flex-col md:flex-row min-h-[calc(100vh-64px)]">
    <!-- Sidebar (Lesson List) -->
    <div class="w-full md:w-80 bg-white border-r border-slate-200 flex-shrink-0 md:h-[calc(100vh-64px)] md:overflow-y-auto">
        <div class="p-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800"><?php echo htmlspecialchars($course_title); ?></h2>
            <a href="my_learning.php" class="text-xs text-brand-600 hover:underline">&larr; <?php echo __('back_to_dashboard'); ?></a>
        </div>
        <ul class="divide-y divide-slate-50">
            <?php foreach ($lessons as $index => $l): 
                $active = $l['id'] == $current_lesson_id;
                $locked = !in_array($l['id'], $unlocked_lesson_ids);
                $completed = in_array($l['id'], $completed_lesson_ids);
            ?>
            <li>
                <?php if ($locked): ?>
                    <div class="px-4 py-3 flex items-center gap-3 opacity-50 bg-slate-50 cursor-not-allowed">
                        <span class="text-xs font-semibold text-slate-400"><?php echo __('locked'); ?></span>
                         <div>
                            <p class="text-sm font-medium text-slate-600"><?php echo htmlspecialchars($l['title']); ?></p>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="lesson.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $l['id']; ?>" class="px-4 py-3 flex items-center gap-3 hover:bg-slate-50 transition-colors <?php echo $active ? 'bg-brand-50 border-l-4 border-brand-500' : ''; ?>">
                         <?php if($completed): ?>
                            <i class="ph ph-check-circle text-green-500 text-lg"></i>
                        <?php else: ?>
                            <i class="ph ph-circle text-slate-300 text-lg"></i>
                        <?php endif; ?>
                        <div>
                            <p class="text-sm font-medium <?php echo $active ? 'text-brand-800' : 'text-slate-700'; ?>"><?php echo htmlspecialchars($l['title']); ?></p>
                            <p class="text-xs text-slate-500"><?php echo __('video_lesson'); ?></p>
                        </div>
                    </a>
                <?php endif; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto bg-slate-50 p-4 md:p-8">
        <div class="max-w-4xl mx-auto">
            <!-- Video Player -->
            <div class="aspect-w-16 aspect-h-9 bg-black rounded-xl overflow-hidden shadow-lg mb-8">
                <iframe src="<?php echo htmlspecialchars($current_lesson['video_url']); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-[400px]"></iframe>
            </div>

            <!-- Header -->
            <div class="mb-8">
                 <div class="flex items-center justify-between mb-2">
                    <h1 class="text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($current_lesson['title']); ?></h1>
                    <?php if($is_current_completed): ?>
                        <span class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-bold"><?php echo __('completed'); ?></span>
                    <?php endif; ?>
                </div>
                <div class="text-slate-600"><?php echo $current_lesson['description']; ?></div>
            </div>

            <!-- Quiz Section -->
            <div class="bg-white rounded-xl shadow border border-slate-200 p-6 md:p-8">
                <h3 class="text-xl font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="ph ph-exam text-brand-600"></i> <?php echo __('lesson_quiz'); ?>
                </h3>

                <?php if (isset($quiz_result) && $quiz_result['passed']): ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                        <i class="ph ph-check-circle text-4xl text-green-500 mb-2"></i>
                        <h4 class="text-lg font-bold text-green-800"><?php echo __('lesson_completed'); ?></h4>
                        <p class="text-green-600 mb-4"><?php echo __('passed_quiz'); ?> +50 <?php echo __('points_earned'); ?></p>
                        
                        <?php if($next_lesson_id): ?>
                            <a href="lesson.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $next_lesson_id; ?>" class="inline-block bg-brand-600 text-white px-6 py-2 rounded-md font-medium hover:bg-brand-700">
                                <?php echo __('next_lesson'); ?> &rarr;
                            </a>
                        <?php else: ?>
                             <p class="font-bold text-brand-600"><?php echo __('completed_course'); ?> 🎉</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php if (isset($quiz_result) && !$quiz_result['passed']): ?>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 text-center text-red-700">
                            <?php echo __('failed_quiz'); ?> <?php echo round($quiz_result['percentage']); ?>%. <?php echo __('required_pass'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if(!$is_current_completed || (isset($quiz_result) && !$quiz_result['passed'])): // Allow reattempt if failed or if not completed. Wait, instructions say "User can reattempt the quiz as many times as he wants even after unlocking" ?>
                        <form method="POST" action="" class="space-y-6">
                            <?php foreach($quiz_questions as $index => $q): ?>
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <p class="font-medium text-slate-800 mb-3"><?php echo $index + 1; ?>. <?php echo htmlspecialchars($q['question_text']); ?></p>
                                    <div class="space-y-2">
                                        <?php for($i=1; $i<=4; $i++): 
                                            $opt_key = 'option_'.$i;
                                        ?>
                                            <label class="flex items-center gap-3 cursor-pointer">
                                                <input type="radio" name="q_<?php echo $q['id']; ?>" value="<?php echo $i; ?>" required class="text-brand-600 focus:ring-brand-500">
                                                <span class="text-slate-600 text-sm"><?php echo htmlspecialchars($q[$opt_key]); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="text-right">
                                <button type="submit" name="submit_quiz" class="bg-brand-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-brand-700 shadow-lg shadow-brand-200 transition-transform hover:-translate-y-0.5">
                                    <?php echo __('submit_answers'); ?>
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- Already completed UI for reattempt -->
                         <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                            <p class="text-blue-800 mb-4">You have already completed this lesson.</p>
                            <form method="POST" action="">
                                <input type="hidden" name="force_retry" value="1">
                                <!-- Re-implement logic to show quiz if user wants to retry? Instructions say "User can reattempt". -->
                                <!-- For simplicity, I'll just show the Form above ALWAYS, and the success message ABOVE it if they just passed. -->
                                <!-- Refactoring: I will show form always, but maybe with a "Restart Quiz" button if completed to declutter? -->
                                <!-- Let's just show the form again below the success message. -->
                            </form>
                             <p class="text-sm text-slate-500">You can practice again below:</p>
                        </div>
                         <form method="POST" action="" class="space-y-6 mt-6">
                            <?php foreach($quiz_questions as $index => $q): ?>
                                <div class="bg-slate-50 p-4 rounded-lg">
                                    <p class="font-medium text-slate-800 mb-3"><?php echo $index + 1; ?>. <?php echo htmlspecialchars($q['question_text']); ?></p>
                                    <div class="space-y-2">
                                        <?php for($i=1; $i<=4; $i++): 
                                            $opt_key = 'option_'.$i;
                                        ?>
                                            <label class="flex items-center gap-3 cursor-pointer">
                                                <input type="radio" name="q_<?php echo $q['id']; ?>" value="<?php echo $i; ?>" required class="text-brand-600 focus:ring-brand-500">
                                                <span class="text-slate-600 text-sm"><?php echo htmlspecialchars($q[$opt_key]); ?></span>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-right">
                                <button type="submit" name="submit_quiz" class="bg-brand-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-brand-700">
                                    Re-submit Quiz
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>