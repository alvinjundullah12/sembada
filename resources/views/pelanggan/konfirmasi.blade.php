<x-layouts.pelanggan>
    <livewire:pelanggan.panel-konfirmasi-livewire :kode="$pesanan->kode" />

    <script>
        function salinTeks(teks, label) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).catch(function () {});
            } else {
                const ta = document.createElement('textarea');
                ta.value = teks;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(ta);
            }
            window.dispatchEvent(new CustomEvent('toast', { detail: { pesan: label + ' disalin: ' + teks, tipe: 'sukses' } }));
        }
    </script>
</x-layouts.pelanggan>
