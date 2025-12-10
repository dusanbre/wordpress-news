<footer class="border-t border-black/10 dark:border-white/10 bg-neutral-50 dark:bg-neutral-900">
    <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
        <!-- Logo -->
        <div class="mb-12 flex w-full items-center justify-center">
            <x-app.logo />
        </div>
        
        <!-- Links Grid -->
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4 mb-12">
            <!-- Column 1 -->
            <div>
                <h3 class="text-sm font-semibold text-neutral-900 dark:text-white mb-4">Content</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Blog</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Tutorials</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Plugins</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Themes</a></li>
                </ul>
            </div>
            
            <!-- Column 2 -->
            <div>
                <h3 class="text-sm font-semibold text-neutral-900 dark:text-white mb-4">Community</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Forums</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">WordCamps</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Meetups</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Contribute</a></li>
                </ul>
            </div>
            
            <!-- Column 3 -->
            <div>
                <h3 class="text-sm font-semibold text-neutral-900 dark:text-white mb-4">Resources</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Documentation</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Developer</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Support</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Hosting</a></li>
                </ul>
            </div>
            
            <!-- Column 4 -->
            <div>
                <h3 class="text-sm font-semibold text-neutral-900 dark:text-white mb-4">About</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">About Us</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Advertise</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Contact</a></li>
                    <li><a href="#" class="text-sm text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white">Privacy</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Social Links -->
        <div class="flex justify-center gap-6 mb-8">
            {{-- @foreach(['facebook' => 'Facebook', 'x-twitter' => 'X', 'youtube' => 'YouTube', 'github' => 'GitHub'] as $icon => $label)
                <a href="#" class="text-neutral-600 dark:text-neutral-400 hover:text-neutral-900 dark:hover:text-white" aria-label="{{ $label }}">
                    <x-ui.icon :name="$icon" class="size-6" />
                </a>
            @endforeach --}}
        </div>
        
        <!-- Copyright -->
        <p class="text-center text-xs text-neutral-500 dark:text-neutral-500">
            &copy; {{ date('Y') }} WordPress News. All rights reserved.
        </p>
    </div>
</footer>
