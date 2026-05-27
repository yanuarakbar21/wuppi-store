<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function show(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string|max:50',
        ]);

        $order = Order::with('items.product')
            ->where('order_number', $request->order_number)
            ->first();

        if (!$order) {
            return redirect()->route('tracking.index')
                ->with('error', 'Order not found. Please check your order number.');
        }

        $coords = $this->getCoordinates($order->shipping_city);

        return view('tracking.show', compact('order', 'coords'));
    }

    private function getCoordinates($city)
    {
        $map = [
            'Jakarta' => ['lat' => -6.2088, 'lng' => 106.8456],
            'Surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
            'Bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
            'Medan' => ['lat' => 3.5952, 'lng' => 98.6722],
            'Semarang' => ['lat' => -6.9932, 'lng' => 110.4203],
            'Makassar' => ['lat' => -5.1477, 'lng' => 119.4322],
            'Palembang' => ['lat' => -2.9761, 'lng' => 104.7754],
            'Denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
            'Yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
            'Bali' => ['lat' => -8.3405, 'lng' => 115.0920],
            'Manado' => ['lat' => 1.4748, 'lng' => 124.8421],
            'Pekanbaru' => ['lat' => 0.5071, 'lng' => 101.4478],
            'Banjarmasin' => ['lat' => -3.3186, 'lng' => 114.5944],
            'Jayapura' => ['lat' => -2.5910, 'lng' => 140.6690],
            'Padang' => ['lat' => -0.9471, 'lng' => 100.4172],
            'Pontianak' => ['lat' => -0.0263, 'lng' => 109.3425],
            'Batam' => ['lat' => 1.0456, 'lng' => 104.0304],
            'Balikpapan' => ['lat' => -1.2379, 'lng' => 116.8529],
            'Ambon' => ['lat' => -3.6554, 'lng' => 128.1908],
            'Kupang' => ['lat' => -10.1772, 'lng' => 123.6070],
        ];

        foreach ($map as $name => $coords) {
            if (str_contains(strtolower($city), strtolower($name))) {
                return $coords;
            }
        }

        // Default to Jakarta
        return ['lat' => -6.2088, 'lng' => 106.8456];
    }
}
