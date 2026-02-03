<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

// Auth Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['course_id'])) {
    header("Location: buy_courses.php");
    exit;
}

$course_id = intval($_GET['course_id']);
$user_id = $_SESSION['user_id'];

// Check if already enrolled
$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND course_id = ?");
$stmt->execute([$user_id, $course_id]);
if ($stmt->fetchColumn() > 0) {
    header("Location: my_learning.php");
    exit;
}

// Fetch user data for prefill and points
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
$user_points = $user['points'];

// Fetch Course
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();
if (!$course) die("Course not found.");

// Calculate Max Discount
// 10 points = 1 BDT.
// Max 500 tk discount.
$max_discount_from_points = floor($user_points / 10);
$max_discount_cap = 500;
$actual_max_discount = min($max_discount_from_points, $max_discount_cap, $course['price']);
$course_price = $course['price'];

// Handle POST (Purchase)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $use_points = isset($_POST['use_points']);
    $discount = 0;
    
    try {
        $pdo->beginTransaction();

        if ($use_points) {
            $discount = $actual_max_discount;
            $points_to_deduct = $discount * 10;
            
            // Deduct points
            $stmt = $pdo->prepare("UPDATE users SET points = points - ? WHERE id = ?");
            if (!$stmt->execute([$points_to_deduct, $user_id])) {
                throw new Exception("Error deducting points.");
            }
        }
        
        // Create Enrollment
        $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id, status) VALUES (?, ?, 'active')");
        if (!$stmt->execute([$user_id, $course_id])) {
            throw new Exception("Error enrolling.");
        }
        
        $pdo->commit();
        header("Location: my_learning.php");
        exit;
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="bg-slate-50 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900"><?php echo __('checkout'); ?></h1>
            <p class="text-slate-500"><?php echo __('complete_purchase'); ?></p>
        </div>
        
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Left: Form -->
            <div class="flex-1 space-y-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h3 class="text-lg font-semibold mb-4 text-slate-800"><?php echo __('billing_details'); ?></h3>
                    <form id="checkout-form" action="" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700"><?php echo __('name'); ?></label>
                            <input type="text" value="<?php echo htmlspecialchars($user['name']); ?>" readonly class="mt-1 block w-full bg-slate-50 border border-slate-300 rounded-md shadow-sm py-2 px-3 text-slate-500 sm:text-sm">
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700"><?php echo __('email'); ?></label>
                            <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" readonly class="mt-1 block w-full bg-slate-50 border border-slate-300 rounded-md shadow-sm py-2 px-3 text-slate-500 sm:text-sm">
                        </div>
                         <div>
                            <label class="block text-sm font-medium text-slate-700"><?php echo __('mobile_number'); ?></label>
                            <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm py-2 px-3 focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                        </div>
                    </form>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                     <h3 class="text-lg font-semibold mb-4 text-slate-800"><?php echo __('payment_method'); ?></h3>
                     <!-- Hidden Input for Payment Method -->
                     <input type="hidden" name="payment_method" id="selected_payment_method" value="bkash">
                     
                     <div class="grid grid-cols-2 gap-4" x-data="{ selected: 'bkash' }">
                         <!-- Bkash -->
                         <div @click="selected = 'bkash'; document.getElementById('selected_payment_method').value = 'bkash'" 
                              :class="selected === 'bkash' ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-slate-300'"
                              class="border p-4 rounded-lg flex flex-col items-center justify-center cursor-pointer transition-all h-24">
                             <img src="images/logos/Bkash-logo.jpg" class="h-8 object-contain mb-2" alt="bKash">
                             <span :class="selected === 'bkash' ? 'text-brand-700' : 'text-slate-500'" class="font-bold text-sm">Bkash</span>
                         </div>
                         
                         <!-- Nagad -->
                         <div @click="selected = 'nagad'; document.getElementById('selected_payment_method').value = 'nagad'" 
                              :class="selected === 'nagad' ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-slate-300'"
                              class="border p-4 rounded-lg flex flex-col items-center justify-center cursor-pointer transition-all h-24">
                             <img src="images/logos/Nagad-Logo.png" class="h-8 object-contain mb-2" alt="Nagad">
                             <span :class="selected === 'nagad' ? 'text-brand-700' : 'text-slate-500'" class="font-bold text-sm">Nagad</span>
                         </div>
                         
                         <!-- Card -->
                         <div @click="selected = 'card'; document.getElementById('selected_payment_method').value = 'card'" 
                              :class="selected === 'card' ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-slate-300'"
                              class="border p-4 rounded-lg flex flex-col items-center justify-center cursor-pointer transition-all h-24">
                             <img src="images/logos/Visa-card.png" class="h-8 object-contain mb-2" alt="Card">
                             <span :class="selected === 'card' ? 'text-brand-700' : 'text-slate-500'" class="font-bold text-sm"><?php echo __('card'); ?></span>
                         </div>
                     </div>
                </div>
            </div>
            
            <!-- Right: Summary -->
            <div class="md:w-80">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200 sticky top-24">
                    <h3 class="text-lg font-semibold mb-4 text-slate-800"><?php echo __('order_summary'); ?></h3>
                    
                    <div class="flex items-start gap-3 mb-6">
                        <img src="<?php echo htmlspecialchars($course['thumbnail']); ?>" class="w-16 h-16 rounded object-cover" alt="Thumb">
                        <div>
                            <h4 class="font-medium text-slate-900 text-sm line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h4>
                            <p class="text-xs text-slate-500"><?php echo __('difficulty'); ?>: <?php echo htmlspecialchars($course['difficulty_level']); ?></p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 border-t border-slate-100 pt-4 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600"><?php echo __('course_price'); ?></span>
                            <span class="font-medium text-slate-900">৳ <?php echo number_format($course['price']); ?></span>
                        </div>
                        
                        <!-- Discount Logic -->
                        <div class="flex justify-between text-sm text-green-600 font-medium" id="discount-row" style="display: none;">
                            <span>Discount Used</span>
                            <span>- ৳ <span id="discount-amount"><?php echo $actual_max_discount; ?></span></span>
                        </div>
                        
                         <div class="border-t border-slate-100 pt-3 flex justify-between text-base font-bold">
                            <span class="text-slate-900"><?php echo __('total'); ?></span>
                            <span class="text-brand-600">৳ <span id="total-price"><?php echo $course['price']; ?></span></span>
                        </div>
                    </div>
                    
                    <?php if ($actual_max_discount > 0): ?>
                    <div class="bg-orange-50 p-3 rounded-md mb-6 border border-orange-100">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="use_points" form="checkout-form" name="use_points" type="checkbox" class="focus:ring-brand-500 h-4 w-4 text-brand-600 border-gray-300 rounded">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="use_points" class="font-medium text-orange-800 cursor-pointer"><?php echo __('use_points'); ?> <?php echo $actual_max_discount * 10; ?> <?php echo __('points'); ?></label>
                                <p class="text-orange-600"><?php echo __('you_have'); ?> <?php echo $user_points; ?> <?php echo __('points'); ?>. <?php echo __('save_taka'); ?> <?php echo $actual_max_discount; ?>.</p>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                        <p class="text-xs text-slate-400 mb-6 text-center">Earn points to get discounts on next purchase!</p>
                    <?php endif; ?>

                    <button type="submit" form="checkout-form" class="w-full bg-brand-600 text-white py-3 rounded-lg font-bold hover:bg-brand-700 transition-colors shadow-lg shadow-brand-200">
                        <?php echo __('confirm_payment'); ?>
                    </button>
                    
                    <p class="mt-4 text-xs text-center text-slate-400">
                        <?php echo __('by_confirming'); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const checkbox = document.getElementById('use_points');
    const discountRow = document.getElementById('discount-row');
    const totalPriceEl = document.getElementById('total-price');
    const basePrice = <?php echo $course_price; ?>;
    const discount = <?php echo $actual_max_discount; ?>;

    if(checkbox) {
        checkbox.addEventListener('change', function() {
            if(this.checked) {
                discountRow.style.display = 'flex';
                totalPriceEl.textContent = (basePrice - discount).toLocaleString();
            } else {
                discountRow.style.display = 'none';
                totalPriceEl.textContent = basePrice.toLocaleString();
            }
        });
    }
</script>

<?php include 'includes/footer.php'; ?>