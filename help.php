<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';
?>
<?php include 'includes/header.php'; ?>

<!-- HELP PAGE HERO SECTION -->
<div class="bg-gradient-to-br from-brand-50 to-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4">
                How Can We Help?
            </h1>
            <p class="text-xl text-slate-600">
                Find answers to your questions about Shikho.com and how to make the most of your learning journey
            </p>
        </div>

        <!-- SEARCH BAR -->
        <div class="mt-8 space-y-3">
            <div class="relative">
                <input type="text" placeholder="Search for help..." id="helpSearch" aria-label="Search help topics"
                    class="w-full px-6 py-3 pr-24 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent shadow-sm">
                <i class="ph ph-magnifying-glass absolute right-4 top-3.5 text-slate-400 text-xl"></i>
                <button id="helpClear" type="button" class="hidden absolute right-12 top-2.5 text-xs text-slate-500 bg-slate-100 hover:bg-slate-200 px-3 py-1 rounded-md">Clear</button>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-600">
                <p id="helpStatus" aria-live="polite">Showing all help topics</p>
                <a href="#getting-started" class="text-brand-600 font-semibold hover:text-brand-700">Jump to FAQs</a>
            </div>
        </div>
    </div>
</div>

<!-- QUICK LINKS SECTION -->
<div class="bg-white py-12 border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-slate-900 mb-8 text-center">Quick Links</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <a href="#getting-started" class="p-6 bg-gradient-to-br from-blue-50 to-cyan-50 rounded-lg hover:shadow-lg transition-shadow">
                <div class="text-3xl mb-3 text-blue-600">
                    <i class="ph ph-rocket-launch"></i>
                </div>
                <h3 class="font-semibold text-slate-900 mb-2">Getting Started</h3>
                <p class="text-sm text-slate-600">Learn how to create an account and explore courses</p>
            </a>

            <a href="#accounts" class="p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg hover:shadow-lg transition-shadow">
                <div class="text-3xl mb-3 text-purple-600">
                    <i class="ph ph-user-circle"></i>
                </div>
                <h3 class="font-semibold text-slate-900 mb-2">Account & Profile</h3>
                <p class="text-sm text-slate-600">Manage your account settings and profile information</p>
            </a>

            <a href="#courses" class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg hover:shadow-lg transition-shadow">
                <div class="text-3xl mb-3 text-green-600">
                    <i class="ph ph-book-bookmark"></i>
                </div>
                <h3 class="font-semibold text-slate-900 mb-2">Courses & Learning</h3>
                <p class="text-sm text-slate-600">Questions about courses, lessons, and learning progress</p>
            </a>

            <a href="#billing" class="p-6 bg-gradient-to-br from-orange-50 to-amber-50 rounded-lg hover:shadow-lg transition-shadow">
                <div class="text-3xl mb-3 text-orange-600">
                    <i class="ph ph-credit-card"></i>
                </div>
                <h3 class="font-semibold text-slate-900 mb-2">Billing & Payment</h3>
                <p class="text-sm text-slate-600">Payment methods, refunds, and billing information</p>
            </a>
        </div>
    </div>
</div>

<!-- MAIN HELP SECTIONS -->
<div class="bg-slate-50 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div id="helpNoResults" class="hidden mb-10 rounded-lg border border-amber-200 bg-amber-50 text-amber-800 p-4">
            <div class="flex items-start gap-3">
                <i class="ph ph-info text-xl"></i>
                <div>
                    <p class="font-semibold">No results found</p>
                    <p class="text-sm text-amber-700">Try different keywords or browse the categories below.</p>
                </div>
            </div>
        </div>

        <!-- GETTING STARTED -->
        <section id="getting-started" class="mb-16 scroll-mt-20">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                <span class="text-brand-600"><i class="ph ph-rocket-launch"></i></span>
                Getting Started
            </h2>

            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I create an account?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Click the "Register" button in the navigation menu</li>
                            <li>Enter your email address and create a strong password</li>
                            <li>Fill in your personal information (name, age, etc.)</li>
                            <li>Verify your email by clicking the link sent to your inbox</li>
                            <li>You're all set! Start exploring our courses</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I login to my account?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Go to the login page from the navigation menu</li>
                            <li>Enter your registered email address</li>
                            <li>Enter your password</li>
                            <li>Click the "Login" button</li>
                            <li>You'll be redirected to your dashboard</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">I forgot my password. What should I do?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Click "Forgot Password?" on the login page</li>
                            <li>Enter your registered email address</li>
                            <li>Check your email for a password reset link</li>
                            <li>Click the link and create a new password</li>
                            <li>Login with your new password</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I explore and browse courses?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Click "Browse Courses" in the navigation menu or on the homepage</li>
                            <li>View featured courses or use the search functionality</li>
                            <li>Click on any course card to see detailed information</li>
                            <li>Read the course description, view lessons, and see instructor details</li>
                            <li>Click "Buy Course" to purchase or "Enroll Free" if available</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- ACCOUNT & PROFILE -->
        <section id="accounts" class="mb-16 scroll-mt-20">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                <span class="text-brand-600"><i class="ph ph-user-circle"></i></span>
                Account & Profile
            </h2>

            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I update my profile information?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Log in to your account</li>
                            <li>Click on your profile icon or name in the top-right corner</li>
                            <li>Select "Profile" from the dropdown menu</li>
                            <li>Click the "Edit" button</li>
                            <li>Update your information (name, bio, profile picture, etc.)</li>
                            <li>Click "Save Changes"</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I change my password?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Go to your account settings</li>
                            <li>Navigate to "Security" or "Password" section</li>
                            <li>Click "Change Password"</li>
                            <li>Enter your current password</li>
                            <li>Enter your new password (at least 8 characters)</li>
                            <li>Confirm your new password</li>
                            <li>Click "Update Password"</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">Can I delete my account?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="mb-3 text-sm">Yes, you can delete your account. However, please note:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Account deletion is permanent and cannot be reversed</li>
                            <li>All your learning progress and course data will be lost</li>
                            <li>You will lose access to purchased courses</li>
                        </ul>
                        <p class="mt-3 text-sm">To delete your account, go to Settings &gt; Account &gt; Delete Account and follow the confirmation steps. You may contact our support team if you need assistance.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I view my learning progress?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Log in to your account</li>
                            <li>Click on your profile menu and select "My Learning"</li>
                            <li>You'll see all your enrolled courses with progress bars</li>
                            <li>Click on any course to view lessons and completed modules</li>
                            <li>Your progress is automatically tracked and updated</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- COURSES & LEARNING -->
        <section id="courses" class="mb-16 scroll-mt-20">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                <span class="text-brand-600"><i class="ph ph-book-bookmark"></i></span>
                Courses & Learning
            </h2>

            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I enroll in a course?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Navigate to the course you want to enroll in</li>
                            <li>Click "View Details" to see the full course information</li>
                            <li>Click the "Buy Course" or "Enroll Free" button</li>
                            <li>If purchasing, complete the payment process</li>
                            <li>Once enrolled, the course will appear in "My Learning"</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I access lessons in a course?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Go to "My Learning" from your profile menu</li>
                            <li>Select the course you want to study</li>
                            <li>You'll see a list of all lessons in the course</li>
                            <li>Click on a lesson to open it</li>
                            <li>Watch videos, read materials, and complete exercises</li>
                            <li>Mark lessons as complete to track your progress</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">Can I download course materials?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm">Some courses offer downloadable resources including:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm mt-3">
                            <li>Lecture notes and slides</li>
                            <li>Exercise files and code samples</li>
                            <li>Reference materials and guides</li>
                        </ul>
                        <p class="text-sm mt-3">When available, download buttons will appear in the lesson page. Note that videos cannot be downloaded for offline viewing.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How long do I have access to a course?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm">Once you enroll in a course, you have lifetime access! You can:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm mt-3">
                            <li>Learn at your own pace without time limits</li>
                            <li>Re-watch lectures as many times as you need</li>
                            <li>Access new course materials and updates</li>
                            <li>Review completed lessons anytime</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">Can I get a certificate upon completion?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm">Yes! Most courses offer certificates of completion. To earn your certificate:</p>
                        <ol class="list-decimal list-inside space-y-2 text-sm mt-3">
                            <li>Complete all lessons in the course</li>
                            <li>Pass any required assessments or quizzes</li>
                            <li>Your certificate will be automatically generated</li>
                            <li>You can download and share your certificate</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- BILLING & PAYMENT -->
        <section id="billing" class="mb-16 scroll-mt-20">
            <h2 class="text-3xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                <span class="text-brand-600"><i class="ph ph-credit-card"></i></span>
                Billing & Payment
            </h2>

            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">What payment methods do you accept?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm mb-3">We accept the following payment methods:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Credit and debit cards (Visa, Mastercard)</li>
                            <li>Online banking (bKash, Nagad, Rocket)</li>
                            <li>Mobile money transfers</li>
                            <li>Bank transfers</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">Is the checkout process secure?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm mb-3">Yes, absolutely! Our payment system is fully secure:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>We use SSL encryption for all transactions</li>
                            <li>Payment processing is handled by secure payment gateways</li>
                            <li>Your card information is never stored on our servers</li>
                            <li>We comply with PCI DSS security standards</li>
                        </ul>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">What is your refund policy?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm mb-3">We offer a 30-day money-back guarantee:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Refunds are available within 30 days of purchase</li>
                            <li>No questions asked - we'll process your refund immediately</li>
                            <li>Refunds are issued to your original payment method</li>
                            <li>Processing time is typically 5-7 business days</li>
                        </ul>
                        <p class="text-sm mt-3">To request a refund, contact support@shikho.com with your order details.</p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">How do I view my invoices and purchase history?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <ol class="list-decimal list-inside space-y-2 text-sm">
                            <li>Log in to your account</li>
                            <li>Go to your profile menu and select "Billing"</li>
                            <li>You'll see your complete purchase history</li>
                            <li>Click on any purchase to view the invoice</li>
                            <li>You can download invoices as PDF files</li>
                        </ol>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-6" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
                        <h3 class="text-lg font-semibold text-slate-900">Do you offer discounts or promotions?</h3>
                        <i class="ph ph-caret-down text-brand-600 transition-transform" :class="{ 'rotate-180': open }"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 text-slate-600 border-t border-slate-200 pt-4">
                        <p class="text-sm mb-3">Yes! We frequently offer special promotions:</p>
                        <ul class="list-disc list-inside space-y-2 text-sm">
                            <li>Seasonal sales and discounts</li>
                            <li>Bundle deals for multiple courses</li>
                            <li>Student and educator discounts</li>
                            <li>Early bird pricing for new courses</li>
                        </ul>
                        <p class="text-sm mt-3">Subscribe to our newsletter to be notified about upcoming promotions and special offers.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT SUPPORT -->
        <div class="mt-16 bg-gradient-to-r from-brand-600 to-brand-700 rounded-lg p-8 text-white">
            <div class="flex items-start gap-4">
                <div class="text-3xl flex-shrink-0">
                    <i class="ph ph-headset"></i>
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold mb-3">Still Need Help?</h2>
                    <p class="mb-4">Can't find what you're looking for? Our support team is here to help!</p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="mailto:support@shikho.com" class="inline-flex items-center gap-2 bg-white text-brand-600 px-6 py-2 rounded-lg font-semibold hover:bg-slate-100 transition-colors">
                            <i class="ph ph-envelope"></i>
                            Email Support
                        </a>
                        <a href="#" class="inline-flex items-center gap-2 bg-transparent border-2 border-white text-white px-6 py-2 rounded-lg font-semibold hover:bg-white hover:bg-opacity-10 transition-colors">
                            <i class="ph ph-chat"></i>
                            Live Chat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Enhanced help search with debounce, result count, and graceful empty state
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('helpSearch');
        const clearBtn = document.getElementById('helpClear');
        const status = document.getElementById('helpStatus');
        const noResults = document.getElementById('helpNoResults');
        const sections = Array.from(document.querySelectorAll('section[id]'));
        const items = sections.flatMap(section => Array.from(section.querySelectorAll('[x-data]')));

        const update = () => {
            const term = searchInput.value.trim().toLowerCase();
            let matches = 0;

            items.forEach(item => {
                const text = item.innerText.toLowerCase();
                const hit = term ? text.includes(term) : true;
                item.classList.toggle('hidden', !hit);
                item.classList.toggle('ring-1', hit && !!term);
                item.classList.toggle('ring-brand-200', hit && !!term);
                if (hit) matches += 1;
            });

            sections.forEach(section => {
                const visible = section.querySelectorAll('[x-data]:not(.hidden)').length > 0;
                section.classList.toggle('hidden', !!term && !visible);
            });

            const nothingFound = !!term && matches === 0;
            noResults.classList.toggle('hidden', !nothingFound);
            clearBtn.classList.toggle('hidden', term.length === 0);

            status.textContent = term
                ? `Showing ${matches} match${matches === 1 ? '' : 'es'} for "${term}"`
                : 'Showing all help topics';
        };

        const debounce = (fn, delay = 160) => {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => fn(...args), delay);
            };
        };

        const debouncedUpdate = debounce(update, 120);
        searchInput.addEventListener('input', debouncedUpdate);

        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            searchInput.focus();
            update();
        });

        update();
    });
</script>

<?php include 'includes/footer.php'; ?>
