<footer class="bg-cooper-dark text-gray-400 mt-16">
    <div class="container-site py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="w-10 h-10 bg-cooper-red flex items-center justify-center text-white font-extrabold text-xs mb-4">
                    CU
                </div>
                <p class="text-sm leading-relaxed">
                    The official merchandise store of The Cooper Union for the Advancement of Science and Art.
                </p>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Shop</h4>
                <ul class="space-y-2 text-sm">
                    @foreach([['featured','The Basics'],['throwback','Throwback'],['athleisure','Athleisure'],['cooper-parent','Cooper Parent'],['wearable-history','Wearable History'],['cooper-made','Cooper Made'],['typographics','Typographics'],['clearance','Clearance']] as [$cat,$label])
                        <li><a href="/category/{{ $cat }}" class="hover:text-white transition-colors">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Customer Service</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">Track Orders</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Shipping Info</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Returns & Exchanges</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Size Guide</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Connect</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="https://www.instagram.com/thecooperunion" target="_blank" rel="noopener" class="hover:text-white transition-colors">Instagram</a></li>
                    <li><a href="https://www.facebook.com/cooperunion" target="_blank" rel="noopener" class="hover:text-white transition-colors">Facebook</a></li>
                    <li><a href="https://twitter.com/cooperunion" target="_blank" rel="noopener" class="hover:text-white transition-colors">Twitter</a></li>
                    <li><a href="https://www.linkedin.com/school/the-cooper-union" target="_blank" rel="noopener" class="hover:text-white transition-colors">LinkedIn</a></li>
                    <li><a href="https://www.youtube.com/user/TheCooperUnion" target="_blank" rel="noopener" class="hover:text-white transition-colors">YouTube</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p>&copy; {{ date('Y') }} Cooper Union Merchandise Store. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
