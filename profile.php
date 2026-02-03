<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);
    $profile_pic = trim($_POST['profile_pic']); // URL input
    $cover_photo = trim($_POST['cover_photo'] ?? '');
    
    // Handle File Uploads
    if (isset($_FILES['profile_upload']) && $_FILES['profile_upload']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['profile_upload']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = 'profile_' . $user_id . '_' . time() . '.' . $ext;
            $destination = 'uploads/profiles/' . $filename;
            if (!is_dir('uploads/profiles')) mkdir('uploads/profiles', 0777, true);
            if (move_uploaded_file($_FILES['profile_upload']['tmp_name'], $destination)) {
                $profile_pic = $destination;
            }
        }
    }

    if (isset($_FILES['cover_upload']) && $_FILES['cover_upload']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['cover_upload']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = 'cover_' . $user_id . '_' . time() . '.' . $ext;
            $destination = 'uploads/covers/' . $filename;
            if (!is_dir('uploads/covers')) mkdir('uploads/covers', 0777, true);
            if (move_uploaded_file($_FILES['cover_upload']['tmp_name'], $destination)) {
                $cover_photo = $destination;
            }
        }
    }
    
    // Simple validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = __('name_required');
    } else {
        try {
            $sql = "UPDATE users SET name = ?, email = ?, mobile = ?, password = ?, profile_pic = ?, cover_photo = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$name, $email, $mobile, $password, $profile_pic, $cover_photo, $user_id])) {
                $message = __('profile_updated');
                // Update session name if changed
                $_SESSION['user_name'] = $name;
            } else {
                $error = __('failed_update');
            }
        } catch (PDOException $e) {
            $error = __('error') . ": " . $e->getMessage();
        }
    }
}

// Fetch User Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<?php include 'includes/header.php'; ?>

<div class="bg-slate-50 min-h-screen pb-12">
    <!-- Cover Photo area -->
    <div class="h-48 md:h-64 w-full bg-slate-800 relative overflow-hidden group">
        <img id="cover-preview" src="<?php echo htmlspecialchars($user['cover_photo'] ?? 'https://images.unsplash.com/photo-1579546929518-9e396f3cc809'); ?>" class="w-full h-full object-cover opacity-75" alt="Cover">
        <!-- Edit Cover Button -->
        <button type="button" onclick="document.getElementById('cover_upload').click()" class="absolute bottom-4 right-4 bg-black/50 hover:bg-black/70 text-white px-4 py-2 rounded-lg text-sm backdrop-blur transition-colors flex items-center gap-2">
            <i class="ph ph-camera"></i> <?php echo __('change_cover'); ?>
        </button>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 md:-mt-20 relative z-10 text-center md:text-left">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Profile Pic -->
            <div class="relative">
                <img id="profile-preview" src="<?php echo htmlspecialchars($user['profile_pic'] ?? 'https://ui-avatars.com/api/?background=0D8ABC&color=fff'); ?>" class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-lg bg-white object-cover" alt="Profile">
                <button type="button" onclick="document.getElementById('profile_upload').click()" class="absolute bottom-2 right-2 bg-brand-600 text-white p-2 rounded-full shadow-lg hover:bg-brand-700 transition-colors">
                    <i class="ph ph-pencil-simple"></i>
                </button>
            </div>
            
            <div class="pt-16 md:pt-20">
                <h1 class="text-3xl font-bold text-slate-900"><?php echo htmlspecialchars($user['name']); ?></h1>
                <p class="text-slate-500 font-medium"><?php echo ucfirst($user['role']); ?> &bull; <?php echo $user['points']; ?> <?php echo __('points'); ?></p>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Left Stats -->
        <div class="col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="font-bold text-slate-900 mb-4"><?php echo __('profile'); ?> Stats</h3>
                <div class="space-y-4">
                     <div class="flex items-center justify-between">
                        <span class="text-slate-600"><?php echo __('points_earned'); ?></span>
                        <span class="font-bold text-brand-600"><?php echo $user['points']; ?></span>
                    </div>
                     <div class="flex items-center justify-between">
                        <span class="text-slate-600">Joined</span>
                        <span class="font-medium text-slate-900">Jan 2024</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form -->
        <div class="col-span-1 md:col-span-2">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-slate-900 text-xl"><?php echo __('edit_profile'); ?></h3>
                    <?php if($message): ?>
                        <span class="text-green-600 text-sm font-medium bg-green-50 px-3 py-1 rounded"><?php echo $message; ?></span>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <span class="text-red-600 text-sm font-medium bg-red-50 px-3 py-1 rounded"><?php echo $error; ?></span>
                    <?php endif; ?>
                </div>

                <form method="POST" action="" class="space-y-6" enctype="multipart/form-data">
                    <input type="file" name="profile_upload" id="profile_upload" class="hidden" accept="image/*" onchange="previewImage(this, 'profile-preview', 'profile-input')">
                    <input type="file" name="cover_upload" id="cover_upload" class="hidden" accept="image/*" onchange="previewImage(this, 'cover-preview', 'cover-input')">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo __('name'); ?></label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo __('mobile_number'); ?></label>
                            <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                        <div class="col-span-full">
                            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo __('email'); ?></label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-brand-500 focus:border-brand-500">
                        </div>
                         <div class="col-span-full">
                            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo __('edit_password'); ?></label>
                            <input type="text" name="password" value="<?php echo htmlspecialchars($user['password']); ?>" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-brand-500 focus:border-brand-500 font-mono text-sm">
                        </div>
                        <div class="col-span-full">
                            <label class="block text-sm font-medium text-slate-700 mb-1"><?php echo __('profile_picture'); ?></label>
                            <input id="profile-input" type="text" name="profile_pic" value="<?php echo htmlspecialchars($user['profile_pic'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-4 py-2 focus:ring-brand-500 focus:border-brand-500 text-sm text-slate-500">
                        </div>
                        <input id="cover-input" type="hidden" name="cover_photo" value="<?php echo htmlspecialchars($user['cover_photo'] ?? ''); ?>">
                    </div>

                    <div class="flex items-center justify-end gap-4 border-t border-slate-100 pt-6">
                        <button type="button" class="text-slate-500 hover:text-slate-700 font-medium"><?php echo __('cancel'); ?></button>
                        <button type="submit" class="bg-brand-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-brand-700 shadow-lg shadow-brand-200 transition-all"><?php echo __('update_profile'); ?></button>
                    </div>
                </form>
            </div>
            
            <div class="mt-6 text-right">
                <a href="logout.php" class="text-red-600 hover:text-red-700 font-medium text-sm flex items-center justify-end gap-2">
                    <i class="ph ph-sign-out"></i> Sign Out from all devices
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input, previewId, urlInputId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'includes/footer.php'; ?>