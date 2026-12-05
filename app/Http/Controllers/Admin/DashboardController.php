<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->session()->get('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_requests' => 0,
            'success' => 0,
            'failed' => 0,
            'response_time' => '0 ms',
        ];

        $activities = [];

        return view('admin.dashboard.index', compact(
            'stats',
            'activities'
        ));
    }

    public function qris()
    {
        $qris = [];
        $error = null;

        try {
            $response = Http::acceptJson()
                ->withToken(config('services.qris.token'))
                ->timeout(15)
                ->get(config('services.qris.url'));

            if ($response->successful()) {
                $result = $response->json();

                $qris = $result['data'] ?? $result ?? [];

                if (!is_array($qris)) {
                    $qris = [];
                }
            } else {
                $error = 'API QRIS gagal: HTTP ' . $response->status();
            }
        } catch (\Throwable $e) {
            $error = 'Tidak dapat menghubungi API QRIS.';
            report($e);
        }

        return view('admin.qris', compact('qris', 'error'));
    }

    // 20 data transaksi demo
    public function transactions()
    {
        $banks = [
            'LinkAja', 'Dana', 'OVO', 'BCA', 'Mandiri',
            'Seabank', 'Danamon', 'BNI', 'BRI', 'GoPay'
        ];

        $names = [
            'LUNA SAFITRI', 'RINO PRIYANTO', 'KIKI CANDRA',
            'M. YAHYA', 'ERNAWATI', 'ANAH', 'NURUL AQMAL',
            'PRIYANTO', 'GUSBUANA DEFI', 'AMBO UNGA',
            'BUDI SANTOSO', 'SITI AMINAH', 'ANDI WIJAYA',
            'DEWI LESTARI', 'AGUS SETIAWAN', 'RATNA SARI',
            'HENDRA', 'NUR HIDAYAH', 'DIAN PUSPITA', 'EKO PRASETYO'
        ];

        $transactions = [];

        foreach (range(1, 20) as $i) {
            $transactions[] = [
                'id' => $i,
                'nmid' => 'ID' . str_pad(1026500000000 + $i, 13, '0', STR_PAD_LEFT),
                'merchant_code' => 'KC' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'merchant_name' => $names[$i - 1],
                'ref_id' => strtoupper(substr(md5('REF' . $i), 0, 12)),
                'trx_id' => '20261205' . str_pad($i, 15, '0', STR_PAD_LEFT),
                'bank' => $banks[($i - 1) % count($banks)],
                'amount' => [200000, 24500, 20000, 18000, 15000,
                    112000, 16000, 18500, 10000, 50000][($i - 1) % 10],
                'status' => $i === 15 ? 'Pending' : 'Completed',
                'reseller_status' => $i === 15 ? 'Pending' : 'Updated',
                'created_at' => now()->subMinutes($i * 3),
            ];
        }

        return view('admin.transactions', compact('transactions'));
    }

    // 10 data settlement demo
    public function settlement()
    {
        $settlements = [];

        foreach (range(1, 10) as $i) {
            $settlements[] = [
                'id' => $i,
                'settlement_id' => 'STL20261205' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'date' => now()->subDays($i - 1),
                'total_transaction' => rand(10, 150),
                'gross_amount' => rand(1000000, 15000000),
                'fee' => rand(10000, 100000),
                'net_amount' => 0,
                'status' => $i === 3 ? 'Processing' : 'Completed',
            ];

            $last = array_key_last($settlements);
            $settlements[$last]['net_amount'] =
                $settlements[$last]['gross_amount'] - $settlements[$last]['fee'];
        }

        return view('admin.settlement', compact('settlements'));
    }

    // 10 data pengaturan demo
    public function settings()
    {
        $settings = [
            ['name' => 'API Base URL', 'value' => 'https://api.example.com'],
            ['name' => 'API Method', 'value' => 'GET'],
            ['name' => 'API Authentication', 'value' => 'Bearer Token'],
            ['name' => 'Merchant ID', 'value' => 'MERCHANT001'],
            ['name' => 'NMID', 'value' => 'ID1026500000000'],
            ['name' => 'Callback URL', 'value' => 'https://domain.com/callback'],
            ['name' => 'Timezone', 'value' => 'Asia/Jakarta'],
            ['name' => 'Currency', 'value' => 'IDR'],
            ['name' => 'Settlement Schedule', 'value' => 'Daily'],
            ['name' => 'System Status', 'value' => 'Active'],
        ];

        return view('admin.settings', compact('settings'));
    }
}