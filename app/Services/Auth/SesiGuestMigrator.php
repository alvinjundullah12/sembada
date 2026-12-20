<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\ItemKeranjang;
use App\Models\Keranjang;
use App\Models\User;
use App\Models\Voucher;
use App\Services\Loyalitas\VoucherService;
use Illuminate\Http\Request;

class SesiGuestMigrator
{
    public function __construct(
        private readonly VoucherService $voucherService,
    ) {}

    /**
     * Memigrasikan keranjang belanja dan voucher dari sesi tamu (guest) ke akun member
     * agar barang belanjaan dan voucher promo tidak hilang saat login atau mendaftar.
     */
    public function migrasikan(Request $request, User $user): void
    {
        $oldSessionId = (string) $request->session()->getId();
        $cartId = (string) $request->session()->get('keranjang_id', '');

        try {
            $keranjangGuest = null;
            if ($cartId !== '') {
                $keranjangGuest = Keranjang::with('items')->where('id', $cartId)->whereNull('user_id')->first();
            }
            if ($keranjangGuest === null && $oldSessionId !== '') {
                $keranjangGuest = Keranjang::with('items')->where('session_id', $oldSessionId)->whereNull('user_id')->first();
            }

            if ($keranjangGuest !== null && $keranjangGuest->items->isNotEmpty()) {
                $keranjangUser = Keranjang::with('items')->where('user_id', $user->id)->first();

                if ($keranjangUser === null) {
                    $keranjangGuest->update([
                        'user_id' => $user->id,
                        'session_id' => null,
                    ]);
                    $request->session()->put('keranjang_id', $keranjangGuest->id);
                } else {
                    foreach ($keranjangGuest->items as $itemGuest) {
                        $itemSama = $keranjangUser->items->first(function (ItemKeranjang $item) use ($itemGuest): bool {
                            return (string) $item->produk_id === (string) $itemGuest->produk_id
                                && (string) $item->varian_produk_id === (string) $itemGuest->varian_produk_id
                                && $item->opsi_kustom == $itemGuest->opsi_kustom;
                        });

                        if ($itemSama !== null) {
                            $itemSama->increment('qty', (int) $itemGuest->qty);
                        } else {
                            $itemGuest->update(['keranjang_id' => $keranjangUser->id]);
                        }
                    }

                    if (!$keranjangUser->voucher_id && $keranjangGuest->voucher_id) {
                        $keranjangUser->update(['voucher_id' => $keranjangGuest->voucher_id]);
                    }

                    $request->session()->put('keranjang_id', $keranjangUser->id);
                    $keranjangGuest->delete();
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        try {
            $claimedVoucherIds = (array) $request->session()->get('vouchers_diklaim', []);

            $kodePromo = (string) $request->session()->get('kode_voucher_promo', '');
            if ($kodePromo !== '') {
                $voucherPromo = Voucher::where('kode', $kodePromo)->first();
                if ($voucherPromo) {
                    $claimedVoucherIds[] = $voucherPromo->id;
                }
            }

            $claimedVoucherIds = array_values(array_unique(array_filter($claimedVoucherIds)));

            foreach ($claimedVoucherIds as $vId) {
                $voucher = Voucher::find($vId);
                if ($voucher && $voucher->masihBerlaku() && $voucher->harga_tukar_poin === 0) {
                    try {
                        $this->voucherService->klaimVoucherUntukMember($user, $voucher);
                    } catch (\Throwable) {
                        // Abaikan jika sudah ada di dompet member
                    }
                }
            }
        } catch (\Throwable) {
        }
    }
}
