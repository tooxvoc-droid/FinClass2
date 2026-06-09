<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\CashTransaction;
use App\Models\CashReport;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BendaharaController extends Controller
{
    private function getKelas(): Kelas
    {
        return auth()->user()->kelas ?? abort(403, 'Tidak ada kelas!');
    }

    public function dashboard()
    {
        return view('bendahara.dashboard', $this->getStats());
    }

    public function dashboardStats()
    {
        return response()->json($this->getStats());
    }

    private function getStats()
    {
        $kelas = $this->getKelas();
        $id = $kelas->id;

        $masuk = CashTransaction::where('class_id', $id)->where('type', 'masuk')->sum('amount');
        $keluar = CashTransaction::where('class_id', $id)->where('type', 'keluar')->sum('amount');
        
        $currentPeriod = now()->format('Y-m');
        $masukBulanIni = CashTransaction::where('class_id', $id)->where('type', 'masuk')->where('period', $currentPeriod)->sum('amount');
        $keluarBulanIni = CashTransaction::where('class_id', $id)->where('type', 'keluar')->where('period', $currentPeriod)->sum('amount');
        $totalSiswa = Student::where('class_id', $id)->count();

        $monthly = CashTransaction::select(
                DB::raw("DATE_FORMAT(transaction_date, '%Y-%m') as month"),
                DB::raw("SUM(CASE WHEN type='masuk' THEN amount ELSE 0 END) as masuk"),
                DB::raw("SUM(CASE WHEN type='keluar' THEN amount ELSE 0 END) as keluar")
            )
            ->where('class_id', $id)
            ->where('transaction_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $trx = CashTransaction::with(['student', 'user'])
            ->where('class_id', $id)
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        return [
            'kelas' => $kelas,
            'masuk' => $masuk,
            'keluar' => $keluar,
            'saldo' => $masuk - $keluar,
            'masukBulanIni' => $masukBulanIni,
            'keluarBulanIni' => $keluarBulanIni,
            'totalSiswa' => $totalSiswa,
            'monthly' => $monthly,
            'trx' => $trx,
            'updated' => now()->format('H:i:s'),
        ];
    }

    public function siswaIndex(Request $request)
    {
        $query = Student::where('class_id', $this->getKelas()->id)->orderBy('absent_number');
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('nisn', 'like', "%{$request->search}%");
            });
        }
        
        return view('bendahara.siswa.index', [
            'students' => $query->get(),
            'search' => $request->search,
        ]);
    }

    public function siswaCreate()
    {
        return view('bendahara.siswa.form');
    }

    public function siswaStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20|unique:students,nisn',
            'absent_number' => 'required|integer|min:1',
        ]);
        $data['class_id'] = $this->getKelas()->id;
        Student::create($data);
        return redirect()->route('bendahara.siswa.index')->with('success', 'Siswa ditambahkan!');
    }

    public function siswaEdit(Student $student)
    {
        abort_unless($student->class_id == $this->getKelas()->id, 403);
        return view('bendahara.siswa.form', compact('student'));
    }

    public function siswaUpdate(Request $request, Student $student)
    {
        abort_unless($student->class_id == $this->getKelas()->id, 403);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nisn' => ['required', 'string', 'max:20', Rule::unique('students')->ignore($student->id)],
            'absent_number' => 'required|integer|min:1',
        ]);
        $student->update($data);
        return redirect()->route('bendahara.siswa.index')->with('success', 'Siswa diupdate!');
    }

    public function siswaDestroy(Student $student)
    {
        abort_unless($student->class_id == $this->getKelas()->id, 403);
        $student->delete();
        return redirect()->route('bendahara.siswa.index')->with('success', 'Siswa dihapus!');
    }

    public function matriksIndex(Request $request)
    {
        $kelas = $this->getKelas();
        $period = $request->get('period', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $period)) $period = now()->format('Y-m');

        $students = Student::where('class_id', $kelas->id)->orderBy('absent_number')->get();
        $transactions = CashTransaction::where('class_id', $kelas->id)
            ->where('period', $period)
            ->where('type', 'masuk')
            ->whereNotNull('week_of_month')
            ->get()
            ->groupBy('student_id');

        $today = now()->startOfDay();
        $weeks = [];
        for ($w = 1; $w <= 4; $w++) {
            $date = $kelas->getKasDateForWeek($period, $w);
            $weeks[] = [
                'num' => $w,
                'date' => $date ? $date->format('d M') : '-',
                'date_full' => $date,
                'passed' => $date ? $date->lte($today) : false,
                'is_today' => $date ? $date->isToday() : false,
            ];
        }

        return view('bendahara.kas.matriks', compact('students', 'transactions', 'period', 'weeks', 'kelas'));
    }

    public function matriksToggle(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'week' => 'required|integer|min:1|max:4',
            'period' => 'required|date_format:Y-m',
        ]);

        $kelas = $this->getKelas();
        $student = Student::where('id', $request->student_id)->where('class_id', $kelas->id)->firstOrFail();
        $kasDate = $kelas->getKasDateForWeek($request->period, $request->week);

        if (!$kasDate) {
            return response()->json(['success' => false, 'msg' => 'Tanggal kas tidak valid'], 400);
        }

        $today = now()->startOfDay();
        if ($kasDate->gt($today)) {
            return response()->json([
                'success' => false, 
                'msg' => 'Belum waktunya! Kas minggu ini baru bisa diinput pada tanggal ' . $kasDate->format('d M Y')
            ], 400);
        }

        $existing = CashTransaction::where('class_id', $kelas->id)
            ->where('student_id', $request->student_id)
            ->where('period', $request->period)
            ->where('week_of_month', $request->week)
            ->where('type', 'masuk')
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'unpaid';
            $msg = 'Pembayaran dibatalkan';
        } else {
            CashTransaction::create([
                'class_id' => $kelas->id,
                'student_id' => $student->id,
                'user_id' => auth()->id(),
                'type' => 'masuk',
                'amount' => $kelas->kas_amount,
                'week_of_month' => $request->week,
                'period' => $request->period,
                'description' => "Kas minggu {$request->week} - {$student->name}",
                'transaction_date' => $kasDate->format('Y-m-d'),
            ]);
            $status = 'paid';
            $msg = 'Pembayaran dicatat';
        }

        $this->updateReport($kelas->id, $request->period);
        return response()->json(['success' => true, 'status' => $status, 'msg' => $msg]);
    }

    public function keluarIndex()
    {
        $expenses = CashTransaction::where('class_id', $this->getKelas()->id)
            ->where('type', 'keluar')
            ->latest('transaction_date')
            ->get();
        return view('bendahara.kas.keluar', compact('expenses'));
    }

    public function keluarStore(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:500',
            'transaction_date' => 'required|date',
        ]);

        $date = \Carbon\Carbon::parse($data['transaction_date']);
        CashTransaction::create([
            'class_id' => $this->getKelas()->id,
            'student_id' => null,
            'user_id' => auth()->id(),
            'type' => 'keluar',
            'amount' => $data['amount'],
            'week_of_month' => null,
            'period' => $date->format('Y-m'),
            'description' => $data['description'],
            'transaction_date' => $date->format('Y-m-d'),
        ]);

        $this->updateReport($this->getKelas()->id, $date->format('Y-m'));
        return redirect()->route('bendahara.keluar.index')->with('success', 'Pengeluaran dicatat!');
    }

    public function keluarDestroy(CashTransaction $transaction)
    {
        abort_unless($transaction->class_id == $this->getKelas()->id && $transaction->type === 'keluar', 403);
        $period = $transaction->period;
        $transaction->delete();
        $this->updateReport($transaction->class_id, $period);
        return redirect()->route('bendahara.keluar.index')->with('success', 'Pengeluaran dihapus!');
    }

    public function exportClass()
    {
        $kelas = $this->getKelas();
        $trx = CashTransaction::with(['student', 'user'])
            ->where('class_id', $kelas->id)
            ->latest('transaction_date')
            ->get()
            ->map(fn($t) => [
                'tanggal' => $t->transaction_date->format('d M Y'),
                'jenis' => $t->type,
                'nominal' => $t->amount,
                'keterangan' => $t->description,
                'siswa' => $t->student->name ?? '-',
                'oleh' => $t->user->name,
            ]);

        $masuk = CashTransaction::where('class_id', $kelas->id)->where('type', 'masuk')->sum('amount');
        $keluar = CashTransaction::where('class_id', $kelas->id)->where('type', 'keluar')->sum('amount');

        return response()->json([
            'kelas' => $kelas->class_name,
            'kas' => ['nominal' => $kelas->kas_amount, 'hari' => $kelas->kas_day_name],
            'summary' => ['masuk' => $masuk, 'keluar' => $keluar, 'saldo' => $masuk - $keluar],
            'trx' => $trx,
            'date' => now()->format('Y-m-d H:i'),
        ]);
    }

    private function updateReport(int $classId, string $period): void
    {
        $masuk = CashTransaction::where('class_id', $classId)->where('type', 'masuk')->where('period', $period)->sum('amount');
        $keluar = CashTransaction::where('class_id', $classId)->where('type', 'keluar')->where('period', $period)->sum('amount');

        CashReport::updateOrCreate(
            ['class_id' => $classId, 'period' => $period],
            ['total_income' => $masuk, 'total_expense' => $keluar, 'final_balance' => $masuk - $keluar]
        );
    }
}