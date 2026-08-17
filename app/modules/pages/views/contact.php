<?php
$pageTitle = $pageTitle ?? 'Contact Us';
include BASE_PATH . '/app/shared/layouts/header.php';
?>

<main class="flex-1">
    <!-- Header -->
    <div class="bg-gradient-to-r from-primary-600 to-purple-700 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white">Get in Touch</h1>
            <p class="text-purple-100 mt-2">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form action="/contact" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="contact-name" class="block text-sm font-medium text-gray-700 mb-1.5">Your Name</label>
                        <input type="text" id="contact-name" name="name" value="<?= old('name') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="John Doe">
                    </div>
                    <div>
                        <label for="contact-email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" id="contact-email" name="email" value="<?= old('email') ?>" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                               placeholder="you@example.com">
                    </div>
                </div>

                <div>
                    <label for="contact-subject" class="block text-sm font-medium text-gray-700 mb-1.5">Subject</label>
                    <input type="text" id="contact-subject" name="subject" value="<?= old('subject') ?>" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all"
                           placeholder="How can we help?">
                </div>

                <div>
                    <label for="contact-message" class="block text-sm font-medium text-gray-700 mb-1.5">Message</label>
                    <textarea id="contact-message" name="message" rows="5" required minlength="10"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all resize-none"
                              placeholder="Tell us more..."><?= old('message') ?></textarea>
                </div>

                <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-primary-500 to-purple-600 text-white font-semibold rounded-lg hover:from-primary-600 hover:to-purple-700 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</main>

<?php include BASE_PATH . '/app/shared/layouts/footer.php'; ?>
