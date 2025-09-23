<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini
use Illuminate\Support\Str;
use App\Models\Product;
use Illuminate\Http\Request;
use Filament\Notifications\Notification;
use Cart;

class CartController extends Controller
{
  
// di dalam CartController.php

    public function add(Request $request, Product $product)
    {
        $unit = $request->input('unit', 'satuan');
        $quantity = (int)$request->input('quantity', 1);

        // --- PERUBAHAN DIMULAI DI SINI ---
        // 1. Ambil faktor konversi dari produk, bukan angka statis
        $conversionFactor = match ($unit) {
            'pak' => $product->pak_contains,
            'karton' => $product->karton_contains,
            default => 1,
        };
        // --- AKHIR PERUBAHAN ---

        $requiredStock = $quantity * $conversionFactor;

        if ($product->stock < $requiredStock) {
            return back()->with('error', 'Stok tidak mencukupi untuk pesanan Anda.');
        }

        // --- Jika stok cukup, lanjutkan proses seperti biasa ---

        $price = match ($unit) {
            'pak' => $product->price_pak,
            'karton' => $product->price_karton,
            default => $product->price_satuan,
        };

        Cart::add([
            'id' => $product->id . '-' . $unit,
            'name' => $product->name,
            'price' => $price,
            'quantity' => $quantity, // Gunakan kuantitas dari form
            'attributes' => [
                'photo' => $product->photo,
                'unit' => $unit
            ]
        ]);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan halaman keranjang
    public function index()
    {
        $cartItems = Cart::getContent();
        return view('cart.index', compact('cartItems'));
    }
    public function update(Request $request, $rowId)
    {
        Cart::update($rowId, [
            'quantity' => [
                'relative' => false,
                'value' => $request->quantity
            ],
        ]);

        return redirect()->route('cart.index')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove($rowId)
    {
        Cart::remove($rowId);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // di dalam CartController.php

    public function checkout()
    {
        // Pastikan keranjang tidak kosong
        if (Cart::isEmpty()) {
            return redirect()->route('katalog');
        }

        // 1. Buat Order baru
        $order = Order::create([
            'user_id' => Auth::id(),
            'order_code' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'total_amount' => Cart::getTotal(),
            'order_status' => 'pending', // Status awal
            'payment_status' => 'belum_lunas', // Status awal
        ]);

        // 2. Simpan setiap item di keranjang ke dalam order_details
        foreach (Cart::getContent() as $item) {
            $order->orderDetails()->create([
                'product_id' => strtok($item->id, '-'), // Ambil ID produk asli
                'unit' => $item->attributes->unit,
                'quantity' => $item->quantity,
                'price_per_item' => $item->price,
                'subtotal' => $item->getPriceSum(),
            ]);
        }

        // 3. Kosongkan keranjang belanja
        Cart::clear();

        $recipient = auth()->user();
        Notification::make()
            ->title('Saved successfully')
            ->sendToDatabase($recipient);

        // 4. Redirect ke halaman histori dengan pesan sukses
        // (Nanti kita akan buat halaman histori)
        return redirect()->route('katalog')->with('success', 'Pesanan Anda berhasil dibuat!');
    }
}