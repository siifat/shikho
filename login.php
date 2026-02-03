<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && $user['password'] === $password) { // Using raw passwords as requested
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                header("Location: my_learning.php");
                exit;
            } else {
                $error = "Invalid email or password.";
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
                Sign in to your account
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Or
                <a href="register.php" class="font-medium text-brand-600 hover:text-brand-500">
                    create a new account
                </a>
            </p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-50 text-red-700 p-4 rounded-md text-sm text-center border border-red-200">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['registered'])): ?>
            <div class="bg-green-50 text-green-700 p-4 rounded-md text-sm text-center border border-green-200">
                Registration successful! Please sign in.
            </div>
        <?php endif; ?>

        <form class="mt-8 space-y-6" action="login.php" method="POST">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="email-address" class="sr-only">Email address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-slate-300 placeholder-slate-500 text-slate-900 rounded-t-md focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm" placeholder="Email address">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-slate-300 placeholder-slate-500 text-slate-900 rounded-b-md focus:outline-none focus:ring-brand-500 focus:border-brand-500 focus:z-10 sm:text-sm" placeholder="Password">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-brand-600 focus:ring-brand-500 border-slate-300 rounded">
                    <label for="remember-me" class="ml-2 block text-sm text-slate-900">
                        Remember me
                    </label>
                </div>

                <div class="text-sm">
                    <a href="#" class="font-medium text-brand-600 hover:text-brand-500">
                        Forgot your password?
                    </a>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="ph ph-lock-key text-brand-500 group-hover:text-brand-400"></i>
                    </span>
                    Sign in
                </button>
            </div>
        </form>

        <div class="mt-6 border-t border-slate-200 pt-6">
            <div class="flex items-center justify-center space-x-2 text-xs text-slate-500">
                <span>Demo Student: sifat@shikho.com / 123456</span>
            </div>
             <div class="flex items-center justify-center space-x-2 text-xs text-slate-500 mt-1">
                <span>Demo Admin: admin@shikho.com / admin123</span>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>