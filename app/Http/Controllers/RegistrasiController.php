class RegistrasiController extends Controller
{
    // Halaman daftar registrasi
    public function index()
    {
        $pasien = Pasien::all();
        return view('registrasi.index', compact('pasien'));
    }

    // Form pasien baru
    public function formBaru()
    {
        return view('registrasi.pasien_baru');
    }

    // Simpan pasien baru
    public function simpanBaru(Request $request)
    {
        Pasien::create($request->all());
        return redirect()->route('registrasi.index')->with('success', 'Pasien baru berhasil didaftarkan!');
    }

    // Form pasien lama
    public function formLama()
    {
        return view('registrasi.pasien_lama');
    }

    // Cari pasien lama berdasarkan No RM
    public function cariPasien(Request $request)
    {
        $pasien = Pasien::where('no_rm', $request->no_rm)->first();

        if (!$pasien) {
            return back()->withErrors(['not_found' => 'Pasien tidak ditemukan!']);
        }

        return view('registrasi.pasien_lama', compact('pasien'));
    }

    // Simpan kunjungan pasien lama
    public function simpanLama(Request $request)
    {
        $pasien = Pasien::where('no_rm', $request->no_rm)->first();

        if ($pasien) {
            Kunjungan::create([
                'pasien_id' => $pasien->id,
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'poli_tujuan' => $request->poli_tujuan,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'keluhan' => $request->keluhan,
            ]);
            return redirect()->route('registrasi.index')->with('success', 'Kunjungan pasien lama berhasil disimpan!');
        }

        return back()->withErrors(['not_found' => 'Pasien tidak ditemukan saat menyimpan!']);
    }
}