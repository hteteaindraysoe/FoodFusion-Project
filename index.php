<?php
// foodfusion/index.php
// Main homepage of the FoodFusion application.
// Includes the header, footer, and displays featured recipes and events.

// Start session at the very beginning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Debug session information
error_log("Index.php - Session ID: " . session_id());
error_log("Index.php - User ID: " . ($_SESSION['user_id'] ?? 'Not set'));

require_once 'includes/db_connect.php'; // Database connection

// Fetch featured recipes
$featured_recipes = [];
$sql_recipes = "SELECT recipe_id, title, description, media_url
FROM recipes
WHERE is_featured = TRUE AND is_approved = TRUE
ORDER BY date_created DESC LIMIT 6";

if ($stmt_recipes = $conn->prepare($sql_recipes)) {
    $stmt_recipes->execute();
    $result_recipes = $stmt_recipes->get_result();
    while ($row = $result_recipes->fetch_assoc()) {
        $featured_recipes[] = $row;
    }
    $stmt_recipes->close();
} else {
    error_log("Failed to prepare statement for featured recipes: " . $conn->error);
}

// Fetch featured events (where type is 'event')
$featured_events = [];
$sql_events = "SELECT event_id, title, description, event_date, location, image_url, registration_link
               FROM events
               WHERE event_date >= NOW() AND is_featured = TRUE AND type = 'event'
               ORDER BY event_date ASC LIMIT 3";
if ($stmt_events = $conn->prepare($sql_events)) {
    $stmt_events->execute();
    $result_events = $stmt_events->get_result();
    while ($row = $result_events->fetch_assoc()) {
        $featured_events[] = $row;
    }
    $stmt_events->close();
} else {
    error_log("Failed to prepare statement for featured events: " . $conn->error);
}

// Fetch news articles (where type is 'news')
$news_articles = [];
$sql_news = "SELECT title, description, image_url, registration_link AS link_url
             FROM events
             WHERE type = 'news'
             ORDER BY created_at DESC LIMIT 2";
if ($stmt_news = $conn->prepare($sql_news)) {
    $stmt_news->execute();
    $result_news = $stmt_news->get_result();
    while ($row = $result_news->fetch_assoc()) {
        $news_articles[] = $row;
    }
    $stmt_news->close();
} else {
    error_log("Failed to prepare statement for news articles: " . $conn->error);
}


// Now include the header which uses the session data
require_once 'includes/head6.php';
?>
<?php
if (isset($_GET['upload']) && $_GET['upload'] == 'success') {
    echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border: 1px solid #c3e6cb; border-radius: 5px; text-align: center; margin-bottom: 20px;">
              Recipe uploaded successfully!
          </div>';
}
?>
<div class="hero-banner relative bg-cover bg-center h-[100vh]" 
     style="background-image: url('./uploads/img1.jpeg');">
  <div class="absolute inset-0 flex flex-col justify-center items-center text-white bg-black/40">
    <h1 class="text-4xl md:text-6xl font-bold mb-4 text-shadow-lg">FoodFusion</h1>
    <p class="text-xl md:text-2xl mb-8 text-shadow-md">
      Your journey to culinary creativity starts here.
    </p>
    <a href="upload_recipe.php" 
       class="bg-teal-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-teal-700 transition duration-300">
        Share Your Recipe
    </a>
  </div>
</div>

<section class="mb-12 py-12 bg-emerald-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-extrabold text-center text-teal-600 mb-4">Our Mission</h2>
        <p class="text-lg text-gray-700 text-center max-w-3xl mx-auto mb-12">
            At FoodFusion, we're building more than a recipe website—we're cultivating a community where every culinary voice can be heard.
        </p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            
            <div class="bg-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                <div class="text-5xl text-teal-500 mb-4">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Share & Discover</h3>
                <p class="text-gray-600">
                    A platform for everyone to share their unique recipes and discover a world of new flavors from our diverse community.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                <div class="text-5xl text-teal-500 mb-4">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Ignite Creativity</h3>
                <p class="text-gray-600">
                    Spark your inner chef. Experiment with new ingredients and techniques to unlock your full culinary potential.
                </p>
            </div>
            
            <div class="bg-white p-8 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                <div class="text-5xl text-teal-500 mb-4">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Connect & Learn</h3>
                <p class="text-gray-600">
                    Join a passionate community. Exchange cooking tips, ask questions, and grow your skills with fellow food lovers.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="mb-12 py-12 bg-emerald-50">
    <h2 class="text-3xl font-bold text-teal-600 mb-8 text-center">Featured Recipes</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (!empty($featured_recipes)): ?>
            <?php foreach ($featured_recipes as $recipe): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition duration-300">
                    <img src="<?php
                        $media_url = $recipe['media_url'];
                        if ($media_url && !preg_match('/^https?:\/\//', $media_url) && strpos($media_url, 'uploads/') !== 0) {
                            $media_url = 'uploads/' . ltrim($media_url, '/');
                        }
                        echo htmlspecialchars($media_url ?: 'https://placehold.co/600x400/A7F3D0/0F766E?text=FoodFusion');
                    ?>"
                    alt="<?php echo htmlspecialchars($recipe['title']); ?>"
                    class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-teal-700 mb-2">
                            <?php echo htmlspecialchars($recipe['title']); ?>
                        </h3>
                        <p class="text-teal-600 text-sm mb-4 line-clamp-3">
                            <?php echo htmlspecialchars($recipe['description']); ?>
                        </p>
                        <a href="recipe_detail.php?id=<?php echo $recipe['recipe_id']; ?>" 
                           class="text-teal-600 hover:text-teal-800 font-medium transition duration-300">
                            View Recipe &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-600 col-span-full">
                No featured recipes available at the moment. Check back soon!
            </p>
        <?php endif; ?>
    </div>
</section>

<section class="mb-12 py-12 bg-emerald-50">
    <h3 class="text-4xl font-bold text-center text-teal-600 mb-8">Upcoming Cooking Events</h3>
    <div class="relative flex items-center justify-center">
        <?php if (!empty($featured_events)) : ?>
            <button id="carousel-prev"
                    class="absolute left-0 bg-red-600 text-white p-3 rounded-full shadow-lg hover:bg-red-700 z-10 focus:outline-none focus:ring-4 focus:ring-red-300">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
        <?php endif; ?>

        <div id="event-carousel" class="w-full max-w-3xl bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-500 ease-in-out">
            <?php if (!empty($featured_events)) : ?>
                <?php foreach ($featured_events as $index => $event) : ?>
                    <div class="event-card w-full md:w-[700px] flex flex-col md:flex-row items-center <?php echo ($index === 0) ? '' : 'hidden'; ?>">
                        <img src="<?php 
                            $image_url = $event['image_url'];
                            if ($image_url && !preg_match('/^https?:\/\//', $image_url) && strpos($image_url, 'uploads/') !== 0) {
                                $image_url = 'uploads/' . ltrim($image_url, '/');
                            }
                            echo htmlspecialchars($image_url ?: 'https://placehold.co/600x400/FECACA/7F1D1D?text=Food+Event');
                        ?>" 
                        alt="<?php echo htmlspecialchars($event['title']); ?>" 
                        class="w-full md:w-[350px] aspect-video object-cover rounded-t-xl md:rounded-l-xl md:rounded-t-none"/>

                        <div class="p-6 md:p-8 md:w-[350px] text-center md:text-left">
                            <h4 class="text-2xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($event['title']); ?></h4>
                            <p class="text-red-500 text-lg mb-2">
                                <i class="far fa-calendar-alt mr-2"></i>
                                <?php echo date('F j, Y', strtotime($event['event_date'])); ?>
                            </p>
                            <?php if (!empty($event['location'])): ?>
                            <p class="text-gray-600 mb-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                            <?php endif; ?>
                            <p class="text-gray-700 mb-4"><?php echo htmlspecialchars($event['description']); ?></p>
                            <a href="<?php echo htmlspecialchars($event['registration_link'] ?? 'events.php'); ?>" 
                               class="inline-block px-6 py-3 bg-teal-500 text-white font-semibold rounded-full hover:bg-teal-600 transition-colors duration-200" 
                               target="_blank">
                                Register Now
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="p-8 text-center">
                    <i class="fas fa-calendar-times text-4xl text-gray-400 mb-4"></i>
                    <p class="text-xl text-gray-600">
                        No upcoming events at the moment. Check back soon!
                    </p>
                    <a href="events.php" class="inline-block mt-4 px-4 py-2 bg-teal-500 text-white rounded-full hover:bg-teal-600">
                        View All Events
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($featured_events)) : ?>
            <button id="carousel-next"
                    class="absolute right-0 bg-red-600 text-white p-3 rounded-full shadow-lg hover:bg-red-700 z-10 focus:outline-none focus:ring-4 focus:ring-red-300">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        <?php endif; ?>
    </div>
</section>
<section class="mb-12 py-12 bg-emerald-50">
    <h2 class="text-3xl font-bold text-teal-600 mb-8 text-center">Latest Culinary Trends</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php if (!empty($news_articles)): ?>
            <?php foreach ($news_articles as $article): ?>
                <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col transform hover:scale-105 transition duration-300">
                    <img src="<?php echo htmlspecialchars($article['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($article['title']); ?>"
                         class="w-full aspect-video object-cover rounded mb-4">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?php echo htmlspecialchars($article['description']); ?></p>
                    <a href="<?php echo htmlspecialchars($article['link_url']); ?>"
                       class="mt-auto text-teal-600 hover:text-teal-800 font-medium transition duration-300">
                        Read More &rarr;
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-600 col-span-full">No latest culinary trends available at the moment. Check back soon!</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('event-carousel');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');

    if (!carousel || !prevBtn || !nextBtn) {
        return;
    }

    const items = carousel.querySelectorAll('.event-card');
    const totalItems = items.length;
    let currentIndex = 0;

    function updateCarouselDisplay() {
        if (totalItems > 0) {
            for (let i = 0; i < totalItems; i++) {
                items[i].classList.add('hidden');
            }
            items[currentIndex].classList.remove('hidden');
        }
    }

    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex > 0) ? currentIndex - 1 : totalItems - 1;
        updateCarouselDisplay();
    });

    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex < totalItems - 1) ? currentIndex + 1 : 0;
        updateCarouselDisplay();
    });

    setInterval(() => {
        if (totalItems > 1) {
            currentIndex = (currentIndex < totalItems - 1) ? currentIndex + 1 : 0;
            updateCarouselDisplay();
        }
    }, 5000);

    updateCarouselDisplay();
});
</script>

<?php require_once 'includes/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('event-carousel');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');

    // Check if carousel and buttons exist before proceeding
    if (!carousel || !prevBtn || !nextBtn) {
        return;
    }

    const items = carousel.querySelectorAll('.event-card');
    const totalItems = items.length;
    let currentIndex = 0;

    // Function to show the current item and hide others
    function updateCarouselDisplay() {
        if (totalItems > 0) {
            // Hide all items
            for (let i = 0; i < totalItems; i++) {
                items[i].classList.add('hidden');
            }
            // Show the current item
            items[currentIndex].classList.remove('hidden');
        }
    }

    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex > 0) ? currentIndex - 1 : totalItems - 1;
        updateCarouselDisplay();
    });

    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex < totalItems - 1) ? currentIndex + 1 : 0;
        updateCarouselDisplay();
    });

    // Auto-rotate the carousel every 5 seconds
    setInterval(() => {
        if (totalItems > 1) {
            currentIndex = (currentIndex < totalItems - 1) ? currentIndex + 1 : 0;
            updateCarouselDisplay();
        }
    }, 5000);

    // Initial display update
    updateCarouselDisplay();
});
</script>