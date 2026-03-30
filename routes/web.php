<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Contact;

Route::get('/', function () {
    // Data dinamis yang akan dikirim ke view
    $data = [
        'title' => 'ArditStore Official',
        'tagline' => 'Melangkah Penuh Gaya dengan Koleksi Sneakers Terbaik',
        'products' => [
            ['name' => 'Urban Classic X', 'price' => 'Rp 450.000', 'desc' => 'Nyaman untuk penggunaan kasual sehari-hari.', 'img' => 'images/product_1.png'],
            ['name' => 'Sport Pro Max', 'price' => 'Rp 650.000', 'desc' => 'Performa maksimal untuk lari dan olahraga.', 'img' => 'images/product_2.png'],
            ['name' => 'Streetwalker 99', 'price' => 'Rp 550.000', 'desc' => 'Desain modern untuk tampil stand-out di jalanan.', 'img' => 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?q=80&w=800&auto=format&fit=crop']
        ],
        'feedbacks' => Contact::latest()->take(6)->get()
    ];
    return view('home', $data);
});

Route::post('/kontak', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
    ]);

    Contact::create($request->all());

    return back()->with('success', 'Pesan Anda telah berhasil dikirim! Tim kami akan segera merespons.');
});