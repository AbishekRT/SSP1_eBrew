<?php include('../app/views/partials/header.php'); ?>

<section class="max-w-4xl mx-auto px-6 py-16">
    <h1 class="text-4xl font-bold text-center text-gray-900 mb-12">Frequently Asked Questions</h1>

    <div class="space-y-6">

        <?php
        $faqs = [
            "How should I store my coffee to keep it fresh?" => "To maintain freshness, store your coffee in an airtight container in a cool, dry place away from sunlight, moisture, and strong odors. Avoid refrigerating or freezing as it can affect the flavor.",
            "Is your coffee ground or whole bean?" => "We offer both ground and whole bean options. You can select your preferred type before adding the product to your cart.",
            "How long does your coffee stay fresh?" => "Our coffee is best consumed within 2 to 3 weeks of opening. Unopened, it can remain fresh for up to 6 months if stored properly.",
            "What brewing method works best?" => "Our coffee is suitable for most brewing methods including drip, French press, espresso, and pour-over. For best results, choose the grind that matches your method.",
            "Are your coffee beans organic or fair trade?" => "Yes! We source our beans from ethical and sustainable farms. Many of our products are certified organic and fair trade. Check the product description for details.",
            "How long does shipping take?" => "Orders are usually processed within 1-2 business days. Delivery typically takes 3–7 business days depending on your location.",
            "Do you offer subscriptions?" => "Yes, we offer flexible subscription plans where you can receive your favorite coffee delivered monthly. You can pause or cancel at any time.",
            "Is your packaging eco-friendly?" => "We are committed to sustainability. Our coffee bags are made from recyclable materials and we are working on 100% compostable packaging in the near future."
        ];

        foreach ($faqs as $question => $answer) {
            echo '
                <div class="p-6 bg-white border-l-4 border-yellow-500 shadow hover:shadow-md rounded-md transition">
                    <h2 class="text-lg sm:text-xl font-semibold text-gray-800 flex items-start">
                        <span class="text-yellow-500 text-2xl mr-3">❓</span> ' . htmlspecialchars($question) . '
                    </h2>
                    <p class="text-gray-600 mt-2 text-sm sm:text-base leading-relaxed">' . htmlspecialchars($answer) . '</p>
                </div>
            ';
        }
        ?>

    </div>
</section>

<?php include('../app/views/partials/footer.php'); ?>