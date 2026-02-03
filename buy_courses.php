<?php
require_once 'includes/db_connect.php';
require_once 'includes/lang.php';

// Get all courses for display and search
$allCourses = [];
try {
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY title ASC");
    $allCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $allCourses = [];
}
?>
<?php include 'includes/header.php'; ?>

<div class="bg-brand-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl font-extrabold sm:text-4xl"><?php echo __('courses'); ?></h1>
        <p class="mt-4 text-xl text-brand-200"><?php echo __('start_learning_best'); ?></p>
    </div>
</div>

<div class="bg-slate-50 py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Search Bar -->
        <div class="mb-8" x-data="courseSearch()">
            <div class="max-w-2xl mx-auto relative">
                <div class="relative">
                    <input 
                        type="text" 
                        x-model="searchQuery" 
                        @input="performSearch()" 
                        placeholder="<?php echo __('search_courses'); ?>" 
                        class="w-full px-4 py-3 pl-12 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent"
                    >
                    <i class="ph ph-magnifying-glass absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-lg"></i>
                </div>
                
                <!-- Search Results Dropdown -->
                <div 
                    x-show="searchQuery.length > 0 && searchResults.length > 0" 
                    class="absolute top-full left-0 right-0 mt-2 bg-white border border-slate-300 rounded-lg shadow-lg z-10"
                    style="display: none;"
                >
                    <ul class="max-h-64 overflow-y-auto">
                        <template x-for="(course, index) in searchResults.slice(0, 8)" :key="index">
                            <li>
                                <a 
                                    :href="'course_details.php?id=' + course.id"
                                    class="flex items-center gap-3 px-4 py-3 hover:bg-slate-100 border-b border-slate-100 last:border-b-0 transition-colors"
                                >
                                    <img :src="course.thumbnail" :alt="course.title" class="w-12 h-12 rounded object-cover">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-900 truncate" x-text="course.title"></p>
                                        <p class="text-xs text-slate-500" x-text="'by ' + course.instructor"></p>
                                    </div>
                                    <span class="text-xs font-bold text-brand-600 px-2 py-1 bg-brand-50 rounded" x-text="'৳ ' + course.price.toLocaleString()"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                    <div x-show="searchResults.length > 8" class="px-4 py-2 text-center text-xs text-slate-500 border-t border-slate-100">
                        +<span x-text="searchResults.length - 8"></span> more results
                    </div>
                </div>

                <!-- No Results Message -->
                <div 
                    x-show="searchQuery.length > 0 && searchResults.length === 0" 
                    class="absolute top-full left-0 right-0 mt-2 bg-white border border-slate-300 rounded-lg shadow-lg p-4 text-center"
                    style="display: none;"
                >
                    <p class="text-slate-600 text-sm"><?php echo __('no_courses_found'); ?> "<span x-text="searchQuery"></span>"</p>
                </div>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" x-data="courseDisplay()" id="courses-grid">
             <?php
            if (count($allCourses) > 0) {
                foreach ($allCourses as $course) {
                    ?>
                     <a href="course_details.php?id=<?php echo $course['id']; ?>" class="course-card group block bg-white rounded-xl shadow border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" data-course-id="<?php echo $course['id']; ?>" data-search-text="<?php echo htmlspecialchars(strtolower($course['title'] . ' ' . $course['instructor'] . ' ' . $course['difficulty_level'])); ?>">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo htmlspecialchars($course['thumbnail']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                            <div class="absolute top-2 right-2 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-slate-800 shadow-sm">
                                <?php echo htmlspecialchars($course['difficulty_level']); ?>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-brand-600 transition-colors"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="text-sm text-slate-500 mb-4"><?php echo __('by'); ?> <?php echo htmlspecialchars($course['instructor']); ?></p>
                            
                            <div class="flex items-center justify-between mt-4 border-t border-slate-100 pt-4">
                                <span class="text-brand-600 font-bold text-lg">৳ <?php echo number_format($course['price']); ?></span>
                                <span class="text-xs text-slate-400 font-medium px-2 py-1 bg-slate-100 rounded">
                                     <?php echo __('view_details'); ?>
                                </span>
                            </div>
                        </div>
                    </a>
                    <?php
                }
            } else {
                echo "<p class='col-span-full text-center text-red-500'>Error loading courses.</p>";
            }
            ?>
        </div>
    </div>
</div>

<script>
// Fuzzy search implementation
function levenshteinDistance(str1, str2) {
    const len1 = str1.length;
    const len2 = str2.length;
    const d = [];
    
    for (let i = 0; i <= len1; i++) {
        d[i] = [i];
    }
    for (let j = 0; j <= len2; j++) {
        d[0][j] = j;
    }
    
    for (let i = 1; i <= len1; i++) {
        for (let j = 1; j <= len2; j++) {
            const cost = str1[i - 1] === str2[j - 1] ? 0 : 1;
            d[i][j] = Math.min(
                d[i - 1][j] + 1,
                d[i][j - 1] + 1,
                d[i - 1][j - 1] + cost
            );
        }
    }
    
    return d[len1][len2];
}

function fuzzyMatch(query, text) {
    query = query.toLowerCase();
    text = text.toLowerCase();
    
    // Exact match gets highest score
    if (text.includes(query)) {
        return 100 - text.indexOf(query);
    }
    
    // Levenshtein distance for fuzzy matching
    const distance = levenshteinDistance(query, text);
    const maxLen = Math.max(query.length, text.length);
    const similarity = Math.max(0, 100 - (distance * 10));
    
    return similarity > 30 ? similarity : 0;
}

function courseSearch() {
    return {
        searchQuery: '',
        searchResults: [],
        allCourses: <?php echo json_encode($allCourses); ?>,
        performSearch() {
            if (this.searchQuery.length === 0) {
                this.searchResults = [];
                this.showAllCourses();
                return;
            }
            
            // Fuzzy search through all courses
            const results = this.allCourses.map(course => ({
                ...course,
                score: Math.max(
                    fuzzyMatch(this.searchQuery, course.title),
                    fuzzyMatch(this.searchQuery, course.instructor),
                    fuzzyMatch(this.searchQuery, course.difficulty_level)
                )
            }))
            .filter(course => course.score > 0)
            .sort((a, b) => b.score - a.score);
            
            this.searchResults = results;
            this.filterCourseCards();
        },
        filterCourseCards() {
            const cards = document.querySelectorAll('.course-card');
            const visibleCourseIds = new Set(this.searchResults.map(c => c.id));
            
            cards.forEach(card => {
                const courseId = parseInt(card.dataset.courseId);
                card.style.display = visibleCourseIds.has(courseId) ? '' : 'none';
            });
        },
        showAllCourses() {
            document.querySelectorAll('.course-card').forEach(card => {
                card.style.display = '';
            });
        }
    };
}

function courseDisplay() {
    return {};
}
</script>

<?php include 'includes/footer.php'; ?>