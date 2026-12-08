<!-- Footer -->
<footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex-shrink-0">
    <div class="px-6 py-4">
        <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-gray-600 dark:text-gray-400">
            <div class="mb-2 sm:mb-0">
                © {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Homestay Admin') }}. All rights reserved.
            </div>
            <div class="flex items-center space-x-4">
                <span>Version 1.0.0</span>
                <span>•</span>
                <a href="#" class="hover:text-gray-900 dark:hover:text-white transition-colors">Support</a>
            </div>
        </div>
    </div>
</footer>