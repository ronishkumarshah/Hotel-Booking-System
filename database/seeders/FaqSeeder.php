<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How do I make a booking?',
                'answer' => 'Browse available rooms, select dates, and complete the booking form online or via WhatsApp.',
                'sort_order' => 1,
                'is_active' => true
            ],
            [
                'question' => 'What is your cancellation policy?',
                'answer' => 'Free cancellation 24+ hours before check-in. Within 24 hours may incur charges.',
                'sort_order' => 2,
                'is_active' => true
            ],
            [
                'question' => 'What amenities are included?',
                'answer' => 'WiFi, kitchen access, parking, and more. Check individual room listings for specific amenities.',
                'sort_order' => 3,
                'is_active' => true
            ],
            [
                'question' => 'Is breakfast included?',
                'answer' => 'Varies by property. Some include breakfast, others provide kitchen facilities. Check room details.',
                'sort_order' => 4,
                'is_active' => true
            ],
            [
                'question' => 'How do I get to the homestay?',
                'answer' => 'Directions provided upon booking. Accessible by taxi or public transport from Kathmandu landmarks.',
                'sort_order' => 5,
                'is_active' => true
            ],
            [
                'question' => 'Can I extend my stay?',
                'answer' => 'Yes, subject to availability. Contact us early to arrange extension at same rate.',
                'sort_order' => 6,
                'is_active' => true
            ],
            [
                'question' => 'Do you accept international guests?',
                'answer' => 'Yes, all nationalities welcome. We assist with local info, transfers, and tours.',
                'sort_order' => 7,
                'is_active' => true
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'Cash in NPR, major currencies, and bank transfers accepted. Details provided upon booking.',
                'sort_order' => 8,
                'is_active' => true
            ]
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
