<?php
// foodfusion/contact.php
// This page provides a contact form and contact information for FoodFusion.

require_once 'includes/db_connect.php';
require_once 'includes/head6.php';
?>

<main class="container mx-auto px-4 py-8">
    <section class="text-center py-12 bg-teal-100 rounded-lg shadow-md mb-12">
        <h1 class="text-4xl font-extrabold text-teal-700 mb-4">Contact Us</h1>
        <p class="text-lg text-teal-700">We'd love to hear from you! Send us your inquiries, recipe requests, or feedback.</p>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <section class="bg-white p-8 rounded-2xl shadow-lg flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-teal-600 mb-6 text-center">Send Us a Message</h2>
            <form id="contact-form" class="space-y-4">
                <div>
                    <label for="contact-name" class="block text-teal-700 text-sm font-semibold mb-2">Your Name</label>
                    <input type="text" id="contact-name" name="name"
                        class="w-full px-4 py-2 border border-teal-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                </div>
                <div>
                    <label for="contact-email" class="block text-teal-700 text-sm font-semibold mb-2">Your Email</label>
                    <input type="email" id="contact-email" name="email"
                        class="w-full px-4 py-2 border border-teal-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                </div>
                <div>
                    <label for="contact-subject" class="block text-teal-700 text-sm font-semibold mb-2">Subject</label>
                    <input type="text" id="contact-subject" name="subject"
                        class="w-full px-4 py-2 border border-teal-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required>
                </div>
                <div>
                    <label for="contact-message" class="block text-teal-700 text-sm font-semibold mb-2">Message</label>
                    <textarea id="contact-message" name="message" rows="6"
                        class="w-full px-4 py-2 border border-teal-300 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500"
                        required></textarea>
                </div>
                <button type="submit"
                    class="w-full bg-teal-600 text-white py-3 rounded-md hover:bg-teal-700 transition duration-300 font-semibold text-lg shadow">
                    <i class="fa-solid fa-paper-plane mr-2"></i>Send Message
                </button>
                <div id="contact-message-status" class="mt-4 text-center text-sm"></div>
            </form>
        </section>

        <section class="bg-white p-8 rounded-2xl shadow-lg">
            <h2 class="text-3xl font-bold text-teal-600 mb-6 text-center">Our Details</h2>
            <div class="space-y-6 text-teal-700 text-lg mb-8">
                <p class="flex items-center">
                    <svg class="w-6 h-6 text-teal-500 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path>
                    </svg>
                    <strong>Address:</strong> FoodFusion, Yangon, Myanmar
                </p>
                <p class="flex items-center">
                    <svg class="w-6 h-6 text-teal-500 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"></path>
                    </svg>
                    <strong>Email:</strong> <a href="mailto:info@foodfusion.com" class="text-teal-600 hover:underline">info@foodfusion.com</a>
                </p>
                <p class="flex items-center">
                    <svg class="w-6 h-6 text-teal-500 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.46.57 3.58.12.35.03.75-.25 1.02l-2.2 2.2z"></path>
                    </svg>
                    <strong>Phone:</strong> +95 9943092830
                </p>
            </div>
            <h3 class="text-2xl font-bold text-teal-700 mb-4">Our Location</h3>
            <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden shadow-md">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.5398624193564!2d96.1264354148698!3d16.791557088421835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ed0a8a7c293b%3A0x6a3f95d51d45e0d!2sYangon%2C%20Myanmar!5e0!3m2!1sen!2smm!4v1634567890123!5m2!1sen!2smm"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const contactForm = document.getElementById('contact-form');
        const contactMessageStatus = document.getElementById('contact-message-status');

        if (contactForm) {
            contactForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const formData = new FormData(contactForm);
                const data = Object.fromEntries(formData.entries());

                try {
                    const response = await fetch('api/submit_contact.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });
                    const result = await response.json();

                    if (result.success) {
                        contactMessageStatus.textContent = result.message;
                        contactMessageStatus.className = 'mt-4 text-center text-sm text-green-600';
                        contactForm.reset();
                    } else {
                        contactMessageStatus.textContent = result.message;
                        contactMessageStatus.className = 'mt-4 text-center text-sm text-red-600';
                    }
                } catch (error) {
                    console.error('Error:', error);
                    contactMessageStatus.textContent = 'An error occurred. Please try again.';
                    contactMessageStatus.className = 'mt-4 text-center text-sm text-red-600';
                }
            });
        }
    });
</script>