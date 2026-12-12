<?php
namespace App\Http\Controllers;
use App\Models\{Prodi,Butir,Dosen,Mahasiswa,Dokumen};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Storage};

class PageController extends Controller
{
    private function ringkasan(): array {
        $butirs = Butir::orderBy('kode')->get();
        $bukti = Dokumen::where('terverifikasi',true)->get()->groupBy('butir_id');
        $lengkap = $butirs->filter(fn($b) => $bukti->has($b->id))->count();
        $dtps = Dosen::where('dtps',true)->count();
        $aktif = Mahasiswa::where('status','Aktif')->count();
        return compact('butirs','bukti') + [
            'persen' => $butirs->count() ? round($lengkap / $butirs->count() * 100) : 0,
            'indikator' => [
                'Jumlah DTPS' => $dtps,
                'Mahasiswa aktif per DTPS' => $dtps ? round($aktif / $dtps, 1) : '-',
                'Rata-rata IPK lulusan' => round((float) Mahasiswa::where('status','Lulus')->avg('ipk'), 2) ?: '-',
                'Dosen bersertifikasi' => Dosen::whereNotNull('sertifikasi')->count().' dari '.Dosen::count(),
            ],
        ];
    }
    public function dashboard() { return view('public.dashboard', $this->ringkasan() + ['prodi'=>Prodi::first(), 'saya'=>auth()->check() ? Dosen::where('user_id', auth()->id())->first() : null]); }
    public function laporan() { return view('public.laporan', $this->ringkasan() + ['dosens'=>Dosen::orderBy('nama')->get(),'prodi'=>Prodi::first()]); }
    public function bukti(Request $r) {
        $q = $r->string('q')->trim()->value();
        $docs = Dokumen::where('terverifikasi', true)->where('judul','like',"%$q%")
            ->when($r->integer('butir'), fn($x, $id) => $x->where('butir_id', $id))->latest()->paginate(10)->withQueryString();
        return view('public.bukti', ['docs'=>$docs, 'q'=>$q, 'butirs'=>Butir::orderBy('kode')->get()->keyBy('id')]);
    }
    public function dosen(Request $r) {
        $q = $r->string('q')->trim()->value();
        return view('public.dosen', ['q'=>$q, 'dosens'=>Dosen::where('nama','like',"%$q%")->orderBy('nama')->paginate(15)->withQueryString()]);
    }
    public function profil(Dosen $dosen) {
        $u = auth()->user();
        $penuh = $u && ($u->isAdmin() || $u->id == $dosen->user_id);
        $docs = Dokumen::where('user_id', $dosen->user_id)
            ->when(!$dosen->user_id, fn($x) => $x->whereRaw('1 = 0'))
            ->when(!$penuh, fn($x) => $x->where('terverifikasi', true))->latest()->paginate(8);
        return view('public.profil', compact('dosen','docs','penuh'));
    }
    public function dokumen(Dokumen $dokumen) {
        $u = auth()->user();
        $kelola = $u && ($u->isAdmin() || $u->id == $dokumen->user_id);
        abort_unless($dokumen->terverifikasi || $kelola, 403);
        return view('public.dokumen', compact('dokumen','kelola'));
    }
    public function unduh(Dokumen $dokumen) {
        $u = auth()->user();
        abort_unless($dokumen->terverifikasi || ($u && ($u->isAdmin() || $u->id == $dokumen->user_id)), 403);
        abort_unless($dokumen->file && Storage::exists($dokumen->file), 404);
        return Storage::download($dokumen->file);
    }
    public function login(Request $r) {
        $cred = $r->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($cred)) return back()->withErrors(['email'=>'Email atau kata sandi salah.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended('/dashboard');
    }
    public function logout(Request $r) { Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('/'); }
}
