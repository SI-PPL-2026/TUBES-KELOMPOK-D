<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Article;
use App\Models\Documentation;
use App\Models\Review;
use App\Models\AidRequest;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class HomeController extends Controller
{
    /**
     * Ambil data keuangan dan penyaluran aktual dari database
     */
    private function getTransparencyData(): array
    {
        $inflow = (float) Finance::where('type', 'inflow')->sum('amount');
        $outflow = (float) Finance::where('type', 'outflow')->sum('amount');
        $balance = $inflow - $outflow;

        $totalRecipients = AidRequest::where('status', 'completed')->count();
        $totalDonors = Donation::where('status', 'verified')->count();

        $completedByCampus = AidRequest::where('status', 'completed')
            ->select('university', DB::raw('SUM(nominal) as total'))
            ->groupBy('university')
            ->orderByDesc('total')
            ->get();

        $totalCampusAmount = (float) $completedByCampus->sum('total');

        $campusDistribution = $completedByCampus->map(function ($row) use ($totalCampusAmount) {
            $amount = (float) $row->total;
            $percent = $totalCampusAmount > 0 ? round(($amount / $totalCampusAmount) * 100, 1) : 0;

            return [
                'name' => $row->university,
                'amount' => $amount,
                'percent' => $percent,
            ];
        })->values()->all();

        $transactions = Finance::latest()
            ->take(20)
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->created_at->format('d M Y'),
                    'title' => $item->description,
                    'type' => $item->type,
                    'amount' => (float) $item->amount,
                    'status' => $item->type === 'inflow' ? 'Terverifikasi' : 'Tersalurkan',
                ];
            })->values()->all();

        return [
            'inflow' => $inflow,
            'outflow' => $outflow,
            'balance' => $balance,
            'totalRecipients' => $totalRecipients,
            'totalDonors' => $totalDonors,
            'campusDistribution' => $campusDistribution,
            'transactions' => $transactions,
        ];
    }

    public function index()
    {
        $data = $this->getTransparencyData();

        $reviews = Review::where('is_visible', true)
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($review) {
                $words = preg_split('/\s+/', trim($review->reviewer_name));
                $initials = collect($words)->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('');

                return [
                    'name' => $review->reviewer_name,
                    'role' => $review->reviewer_role,
                    'initials' => $initials ?: 'U',
                    'stars' => (int) $review->rating,
                    'comment' => $review->comment,
                ];
            })->values()->all();

        return view('home', [
            'inflow' => $data['inflow'],
            'outflow' => $data['outflow'],
            'balance' => $data['balance'],
            'totalRecipients' => $data['totalRecipients'],
            'totalDonors' => $data['totalDonors'],
            'campusDistribution' => $data['campusDistribution'],
            'reviews' => $reviews,
        ]);
    }

    public function reviewStore(Request $request)
    {
        $validated = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:100'],
            'reviewer_role' => ['required', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:500'],
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'reviewer_name' => $validated['reviewer_name'],
            'reviewer_role' => $validated['reviewer_role'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_visible' => true,
        ]);

        return redirect(route('home') . '#ulasan')
            ->with('success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }

    public function about()
    {
        return view('about');
    }

    public function transparency()
    {
        $data = $this->getTransparencyData();

        return view('transparency', [
            'inflow' => $data['inflow'],
            'outflow' => $data['outflow'],
            'balance' => $data['balance'],
            'totalRecipients' => $data['totalRecipients'],
            'totalDonors' => $data['totalDonors'],
            'campusDistribution' => $data['campusDistribution'],
            'transactions' => $data['transactions'],
        ]);
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactStore(Request $request)
    {
        return redirect()->route('contact')->with('success', 'Pesan Anda telah berhasil dikirim! Tim relawan kami akan segera merespons via WhatsApp atau Email.');
    }

    public function aidCreate()
    {
        $campuses = [
            'Universitas Jenderal Soedirman (UNSOED)',
            'UIN Prof. K.H. Saifuddin Zuhri (UIN Saizu)',
            'Universitas Muhammadiyah Purwokerto (UMP)',
            'Institut Teknologi Telkom Purwokerto',
            'Universitas Amikom Purwokerto',
            'Universitas Harapan Bangsa (UHB)',
            'Universitas Perwira Purbalingga (UNPERBA)',
            'STIE YPPI Purbalingga',
            'STKIP Purbalingga',
            'Politeknik Purbalingga',
            'Lainnya (Area Purwokerto / Purbalingga)',
        ];

        return view('aid-create', compact('campuses'));
    }

    public function aidStore(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'university' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:2000'],
            'ktm_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $ktmPath = null;
        if ($request->hasFile('ktm_photo')) {
            $ktmPath = $request->file('ktm_photo')->store('ktm', 'public');
        }

        AidRequest::create([
            'user_id' => Auth::id(),
            'applicant_name' => $validated['name'],
            'whatsapp' => $validated['whatsapp'],
            'university' => $validated['university'],
            'nim' => $validated['nim'],
            'assistance_type' => 'porsi_makan',
            'reason' => $validated['reason'],
            'ktm_photo' => $ktmPath,
            'nominal' => 15000,
            'status' => 'pending',
        ]);

        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard', ['tab' => 'aid'])
                ->with('success', 'Pengajuan bantuan Anda berhasil dikirim! Tim relawan SIDAPUR akan segera memverifikasi data Anda.');
        }

        return redirect()->route('aid.create')
            ->with('success', 'Pengajuan bantuan Anda berhasil dikirim! Tim relawan SIDAPUR akan segera memverifikasi data dan menghubungi Anda via WhatsApp.');
    }

    public function donationCreate()
    {
        return view('donation-create');
    }

    public function donationStore(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('donations', 'public');
        }

        Donation::create([
            'user_id' => Auth::id(),
            'donor_name' => $validated['name'],
            'whatsapp' => $validated['whatsapp'],
            'amount' => $validated['amount'],
            'message' => $validated['notes'] ?? null,
            'transfer_proof' => $proofPath,
            'status' => 'pending',
        ]);

        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard', ['tab' => 'donations'])
                ->with('success', 'Konfirmasi donasi Anda berhasil dikirim! Admin akan segera memverifikasi bukti transfer Anda.');
        }

        return redirect()->route('donation.create')
            ->with('success', 'Konfirmasi donasi Anda berhasil diterima! Terima kasih atas kebaikan Anda membantu mahasiswa yang membutuhkan.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }
}
