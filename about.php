<?php
// foodfusion/about.php
// This page displays information about FoodFusion's mission, values, and team.

require_once 'includes/db_connect.php'; // Include database connection (though not directly used on this page, good practice)
require_once 'includes/head6.php';     // Include common header
?>

<main class="container mx-auto px-4 py-8">
    <section class="text-center py-12 bg-teal-100 rounded-lg shadow-md mb-12">
        <h1 class="text-4xl font-extrabold text-teal-700 mb-4">About FoodFusion</h1>
        <p class="text-lg text-teal-700">Connecting food lovers through shared culinary experiences.</p>
    </section>

    <!-- Culinary Philosophy -->
    <section class="bg-white p-8 rounded-lg shadow-md mb-12">
        <h2 class="text-3xl font-bold text-teal-600 mb-6 text-center">Our Culinary Philosophy</h2>
        <div class="max-w-3xl mx-auto text-teal-700 leading-relaxed text-lg">
            <p class="mb-4">
                At FoodFusion, we believe that cooking is more than just preparing meals; it's an art, a science, and a profound way to connect with others. Our philosophy centers on empowering home cooks of all skill levels to explore their culinary potential, experiment with new flavors, and find joy in the process of creating delicious food.
            </p>
            <p class="mb-4">
                We advocate for fresh, wholesome ingredients and sustainable practices, encouraging our community to make informed choices that benefit both their health and the planet. We celebrate diversity in cuisine, embracing recipes from every corner of the globe and the unique stories they tell.
            </p>
            <p>
                Ultimately, FoodFusion is about fostering a love for food that goes beyond the plate – a love for the ingredients, the traditions, the innovation, and most importantly, the shared moments around the table.
            </p>
        </div>
    </section>




   <section class="bg-teal-50 p-8 rounded-lg shadow-md mb-12">
    <h2 class="text-3xl font-bold text-teal-600 mb-6 text-center">Our Core Values</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h-1.5a4.5 4.5 0 01-4.5-4.5V12a4.5 4.5 0 014.5-4.5H17m-6 12v-6m0-6V4m0 8h.01M17 12h.01M17 16h.01M17 20h.01M7 12h.01M7 16h.01M7 20h.01">
                    </path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Community</h3>
            <p class="text-gray-600 text-sm">Building a supportive and interactive network of food enthusiasts.</p>
        </div>
        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Creativity</h3>
            <p class="text-gray-600 text-sm">Inspiring innovation and experimentation in the kitchen.</p>
        </div>
        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Sustainability</h3>
            <p class="text-gray-600 text-sm">Promoting responsible sourcing and mindful consumption.</p>
        </div>

        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 10c-4.418 0-8-3.582-8-8s3.582-8 8-8 8 3.582 8 8-3.582 8-8 8z">
                    </path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Inclusivity</h3>
            <p class="text-gray-600 text-sm">Embracing diversity and making everyone feel welcome at our table.</p>
        </div>
        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5zm0 7v-6m0 0l-7-4m7 4l7-4"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Education</h3>
            <p class="text-gray-600 text-sm">Empowering our community with culinary knowledge and skills.</p>
        </div>
        <div class="text-center p-6 bg-white rounded-lg shadow-sm hover:shadow-lg transition duration-300">
            <div class="text-teal-500 mb-4">
                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.364l-7.682-7.682a4.5 4.5 0 010-6.364z">
                    </path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Passion</h3>
            <p class="text-gray-600 text-sm">Driven by a genuine love for food and sharing it with others.</p>
        </div>
    </div>
</section>

    <!-- Team Introduction (Placeholder - you can add real team profiles here) -->
    <section class="bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-3xl font-bold text-teal-600 mb-6 text-center">Meet Our Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="text-center">
                <img src="https://placehold.co/150x150/20B2AA/FFFFFF?text=Chef+A" alt="Team Member 1" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-md">
                <h3 class="text-xl font-semibold text-gray-900">Alice Johnson</h3>
                <p class="text-teal-600 text-sm mb-2">Founder & Head Chef</p>
                <p class="text-teal-700 text-sm">Passionate about global cuisines and sustainable cooking.</p>
            </div>
            <div class="text-center">
                <img src="https://placehold.co/150x150/20B2AA/FFFFFF?text=Dev+B" alt="Team Member 2" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-md">
                <h3 class="text-xl font-semibold text-gray-900">Bob Williams</h3>
                <p class="text-teal-600 text-sm mb-2">Lead Developer</p>
                <p class="text-teal-700 text-sm">Bringing culinary visions to life through technology.</p>
            </div>
            <div class="text-center">
                <img src="https://placehold.co/150x150/20B2AA/FFFFFF?text=Comm+C" alt="Team Member 3" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-md">
                <h3 class="text-xl font-semibold text-gray-900">Carol Davis</h3>
                <p class="text-teal-600 text-sm mb-2">Community Manager</p>
                <p class="text-teal-700 text-sm">Fostering a vibrant and engaging FoodFusion community.</p>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; // Include common footer ?>