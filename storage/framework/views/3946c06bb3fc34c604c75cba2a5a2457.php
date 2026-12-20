<footer class="bg-[#170F0A] text-[#D0C5BA] border-t border-[#2F1F14] pt-16 pb-10">
    <div class="mx-auto max-w-[1320px] px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12 border-b border-white/10">
            <!-- Brand Section -->
            <div class="lg:col-span-4 space-y-4">
                <a href="<?php echo e(route('beranda')); ?>" class="flex items-center gap-3.5 group w-fit">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white overflow-hidden shrink-0 shadow-md ring-2 ring-white/20 transition duration-300 group-hover:scale-105 group-hover:ring-[#C59A58]">
                        <img
                            src="<?php echo e(asset('assets/images/logo-sembada.png')); ?>"
                            alt="Logo Sembada Coffee &amp; Eatery"
                            class="w-full h-full object-contain block"
                        >
                    </div>
                    <div class="leading-none">
                        <span class="block font-sans font-bold tracking-[0.22em] text-sm uppercase text-white group-hover:text-[#C59A58] transition">S E M B A D A</span>
                        <span class="block text-[10px] tracking-wide text-[#B8A99D] font-serif italic mt-1">Coffee &amp; Eatery</span>
                    </div>
                </a>
                <p class="text-xs text-[#B8A99D] leading-relaxed max-w-xs font-light">
                    Menyajikan kehangatan rasa kopi asli Nusantara yang dipetik langsung dari petani lokal terbaik dengan penuh dedikasi dan cinta rasa.
                </p>
                <div class="pt-2 text-[11px] text-[#A6998C] space-y-1">
                    <p class="flex items-start gap-2">
                        <span class="text-[#C59A58] shrink-0 mt-0.5">📍</span>
                        <span>Jl. Batu Ampar 3, RT.7/RW.3, Batu Ampar, Kec. Kramat jati, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13520</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="text-[#C59A58]">⏰</span> Buka Setiap Hari: 13.00 - 23.00 WIB
                    </p>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold tracking-wider uppercase text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-xs text-[#B8A99D]">
                    <li><a href="<?php echo e(route('beranda')); ?>" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="<?php echo e(route('pelanggan.katalog')); ?>" class="hover:text-white transition">Daftar Menu</a></li>
                    <li><a href="<?php echo e(route('pelanggan.tentang')); ?>" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="<?php echo e(route('pelanggan.cerita')); ?>" class="hover:text-white transition">Cerita Kopi</a></li>
                    <li><a href="<?php echo e(route('pelanggan.lokasi')); ?>" class="hover:text-white transition">Lokasi &amp; Jam Buka</a></li>
                    <li><a href="<?php echo e(route('pelanggan.promo')); ?>" class="hover:text-white transition">Promo &amp; Voucher</a></li>
                </ul>
            </div>

            <!-- Bantuan -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold tracking-wider uppercase text-white mb-4">Bantuan &amp; Info</h4>
                <ul class="space-y-2.5 text-xs text-[#B8A99D]">
                    <li><a href="<?php echo e(route('pelanggan.bantuan')); ?>" class="hover:text-white transition">FAQ &amp; Panduan</a></li>
                    <li><a href="<?php echo e(route('pelanggan.lokasi')); ?>" class="hover:text-white transition">Kontak &amp; Rute</a></li>
                    <li><a href="<?php echo e(route('pelanggan.lacak')); ?>" class="hover:text-white transition">Lacak Pesanan</a></li>
                </ul>
            </div>

            <!-- Legal -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold tracking-wider uppercase text-white mb-4">Kebijakan</h4>
                <ul class="space-y-2.5 text-xs text-[#B8A99D]">
                    <li><a href="<?php echo e(route('pelanggan.syarat')); ?>" class="hover:text-white transition">Syarat &amp; Ketentuan</a></li>
                    <li><a href="<?php echo e(route('pelanggan.privasi')); ?>" class="hover:text-white transition">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <!-- Temukan Kami -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold tracking-wider uppercase text-white mb-4">Terhubung</h4>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <a href="https://www.instagram.com/kedaisembada?utm_source=ig_web_button_share_sheet&hvrq=ZDNlZDc0MzIxNw==" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-[#C59A58] hover:text-[#140D08] border border-white/15 flex items-center justify-center text-white transition-all duration-300 shadow-sm hover:scale-105" title="Instagram @kedaisembada" aria-label="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/@kedaisembada" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-[#C59A58] hover:text-[#140D08] border border-white/15 flex items-center justify-center text-white transition-all duration-300 shadow-sm hover:scale-105" title="TikTok @kedaisembada" aria-label="TikTok">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.29 0 .58.04.85.12V9.4a6.33 6.33 0 00-.85-.06A6.34 6.34 0 003.15 15.7a6.34 6.34 0 009.61 5.37V12.9a8.27 8.27 0 005.18 1.83v-3.46c-1.43 0-2.74-.58-3.71-1.52.88-1.02 1.42-2.34 1.42-3.8z"/></svg>
                    </a>
                    <a href="https://wa.me/6282124940012" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-emerald-600 border border-white/15 flex items-center justify-center text-white transition-all duration-300 shadow-sm hover:scale-105" title="WhatsApp +62 821-2494-0012" aria-label="WhatsApp">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2C6.496 2 2 6.505 2 12.052c0 1.97.57 3.816 1.564 5.385L2.094 22l4.734-1.437A9.97 9.97 0 0012.03 22c5.534 0 10.03-4.505 10.03-10.048C22.06 6.505 17.565 2 12.031 2zm5.836 14.237c-.244.686-1.427 1.319-1.97 1.378-.506.056-1.157.08-3.415-.853-2.71-1.12-4.44-3.864-4.576-4.045-.135-.181-1.096-1.458-1.096-2.78 0-1.323.693-1.974.94-2.24.246-.266.536-.333.715-.333.178 0 .356.002.511.01.166.008.388-.063.606.463.224.542.766 1.868.833 2.003.067.135.111.293.022.47-.089.178-.133.289-.267.444-.133.156-.28.349-.4.469-.133.133-.271.277-.117.542.155.265.688 1.134 1.474 1.834 1.013.901 1.868 1.18 2.134 1.313.267.133.422.111.578-.067.155-.178.666-.777.844-1.044.178-.266.356-.222.6-.133.244.089 1.554.733 1.821.866.267.133.444.2.511.311.066.111.066.644-.178 1.33z"/></svg>
                    </a>
                    <a href="https://youtube.com/@kopisembada" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-rose-600 border border-white/15 flex items-center justify-center text-white transition-all duration-300 shadow-sm hover:scale-105" title="YouTube @kopisembada" aria-label="YouTube">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-[11px] text-[#9E8E82] gap-4">
            <p>&copy; 2026 Kopi Sembada. Seluruh Hak Cipta Dilindungi.</p>
            <p class="font-medium tracking-wide flex items-center gap-2">
                <span>Handcrafted with dedication</span>
                <span class="text-[#C59A58]">✦</span>
                <span>Artisan Coffee Indonesia</span>
            </p>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp\htdocs\sembada\resources\views/components/footer.blade.php ENDPATH**/ ?>