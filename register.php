<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        try {
            // Check email
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $error = "Email already registered.";
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, points) VALUES (?, ?, ?, 'student', 0)");
                if ($stmt->execute([$name, $email, $password])) { // Raw password
                     header("Location: login.php?registered=1");
                     exit;
                } else {
                    $error = "Registration failed. Try again.";
                }
            }
        } catch(PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="min-h-[calc(100vh-140px)] flex items-center justify-center bg-slate-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg border border-slate-100">
        <div>
            <div class="flex justify-center">
                 <div class="w-12 h-12 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold text-2xl">S</div>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-slate-900">
                Create new account
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Already have an account?
                <a href="login.php" class="font-medium text-brand-600 hover:text-brand-500">
                    Sign in
                </a>
            </p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-700 p-4 rounded-md text-sm text-center border border-red-200">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-4" action="register.php" method="POST">
             <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                <div class="mt-1">
                    <input id="name" name="name" type="text" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
            </div>
            
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email address</label>
                <div class="mt-1">
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
            </div>

            <div>
                 <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                 <div class="mt-1">
                    <input id="password" name="password" type="password" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
            </div>
            
            <div>
                 <label for="confirm_password" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                 <div class="mt-1">
                    <input id="confirm_password" name="confirm_password" type="password" required class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm placeholder-slate-400 focus:outline-none focus:ring-brand-500 focus:border-brand-500 sm:text-sm">
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors">
                    Register
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>