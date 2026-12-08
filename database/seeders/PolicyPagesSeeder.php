<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PolicyPagesSeeder extends Seeder
{
    public function run(): void
    {
        // Privacy Policy
        Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => '<h2>Privacy Policy</h2>
                <p>Last updated: ' . date('F d, Y') . '</p>
                
                <h3>Information We Collect</h3>
                <p>We collect information you provide directly to us, such as when you create an account, make a reservation, or contact us for support.</p>
                
                <h3>How We Use Your Information</h3>
                <p>We use the information we collect to provide, maintain, and improve our services, process transactions, and communicate with you.</p>
                
                <h3>Information Sharing</h3>
                <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy.</p>
                
                <h3>Data Security</h3>
                <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                
                <h3>Contact Us</h3>
                <p>If you have any questions about this Privacy Policy, please contact us at info@sahilandhotel.com</p>',
                'meta_title' => 'Privacy Policy - Sahi Land Hotel',
                'meta_description' => 'Privacy Policy for Sahi Land Hotel. Learn how we collect, use, and protect your personal information.',
                'is_active' => true
            ]
        );

        // Refund Policy
        Page::updateOrCreate(
            ['slug' => 'refund-policy'],
            [
                'title' => 'Refund Policy',
                'content' => '<h2>Refund Policy</h2>
                <p>Last updated: ' . date('F d, Y') . '</p>
                
                <h3>Cancellation Policy</h3>
                <p>Guests may cancel their reservation up to 24 hours before check-in for a full refund. Cancellations made within 24 hours of check-in are subject to a one-night charge.</p>
                
                <h3>No-Show Policy</h3>
                <p>Guests who fail to check-in without prior notice will be charged for the full reservation amount.</p>
                
                <h3>Early Departure</h3>
                <p>No refunds will be provided for early departures unless due to circumstances beyond the guest\'s control.</p>
                
                <h3>Refund Processing</h3>
                <p>Approved refunds will be processed within 5-7 business days to the original payment method.</p>
                
                <h3>Force Majeure</h3>
                <p>In cases of natural disasters, government restrictions, or other circumstances beyond our control, we will work with guests to reschedule or provide appropriate compensation.</p>
                
                <h3>Contact Us</h3>
                <p>For refund requests or questions about this policy, please contact us at info@sahilandhotel.com or +977-984-0266633</p>',
                'meta_title' => 'Refund Policy - Sahi Land Hotel',
                'meta_description' => 'Refund and cancellation policy for Sahi Land Hotel reservations.',
                'is_active' => true
            ]
        );
    }
}