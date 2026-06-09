<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use App\Models\Student;
use App\Models\CashTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', $this->getStats());
    }

    public function dashboardStats()
    {
        return response()->json($this->getStats());
    }

    private function getStats()
    {
        $totalKas = CashTransaction::selectRaw("
            SUM(CASE WHEN type='masuk' THEN amount ELSE 0 END) -
            SUM(CASE WHEN type='keluar' THEN amount ELSE 0 END) as saldo
        ")->value('saldo') ?? 0;

        $kelas = Kelas::withSum(['transactions as masuk' => fn($q) => $q->where('type', 'masuk')], 'amount')
            ->withSum(['transactions as keluar' => fn($q) => $q->where('type', 'keluar')], 'amount')
            ->withCount('students')
            ->get()
            ->map(fn($k) => [
                'id' => $k->id,
                'name' => $k->class_name,
                'kas_amount' => $k->kas_amount,
                'kas_day' => $k->kas_day_name,
                'students' => $k->students_count,
                'saldo' => ($k->masuk ?? 0) - ($k->keluar ?? 0),
            ]);

        return [
            'totalKas' => $totalKas,
            'totalKelas' => Kelas::count(),
            'totalBendahara' => User::where('role', 'bendahara')->count(),
            'totalSiswa' => Student::count(),
            'kelas' => $kelas,
            'updated' => now()->format('H:i:s'),
        ];
    }

    public function kelasIndex()
    {
        $kelas = Kelas::withCount(['students', 'users as b_count' => fn($q) => $q->where('role', 'bendahara')])->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function kelasCreate()
    {
        return view('admin.kelas.form');
    }

    public function kelasStore(Request $request)
    {
        $data = $request->validate([
            'class_name' => 'required|string|max:100|unique:kelas,class_name',
            'kas_amount' => 'required|numeric|min:0',
            'kas_day' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
        ]);
        Kelas::create($data);
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas ditambahkan!');
    }

    public function kelasEdit(Kelas $kelas)
    {
        return view('admin.kelas.form', compact('kelas'));
    }

    public function kelasUpdate(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'class_name' => ['required', 'string', 'max:100', Rule::unique('kelas')->ignore($kelas->id)],
            'kas_amount' => 'required|numeric|min:0',
            'kas_day' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu',
        ]);
        $kelas->update($data);
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas diupdate!');
    }

    public function kelasDestroy(Kelas $kelas)
    {
        if ($kelas->users()->where('role', 'bendahara')->exists()) {
            return back()->with('error', 'Kelas masih punya bendahara!');
        }
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas dihapus!');
    }

    public function kelasDetailJson(Kelas $kelas)
    {
        $monthly = CashTransaction::select(
                DB::raw("DATE_FORMAT(transaction_date, '%Y-%m') as month"),
                DB::raw("SUM(CASE WHEN type='masuk' THEN amount ELSE 0 END) as masuk"),
                DB::raw("SUM(CASE WHEN type='keluar' THEN amount ELSE 0 END) as keluar")
            )
            ->where('class_id', $kelas->id)
            ->where('transaction_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $masuk = CashTransaction::where('class_id', $kelas->id)->where('type', 'masuk')->sum('amount');
        $keluar = CashTransaction::where('class_id', $kelas->id)->where('type', 'keluar')->sum('amount');

        $trx = CashTransaction::with(['student', 'user'])
            ->where('class_id', $kelas->id)
            ->latest('transaction_date')
            ->limit(5)
            ->get()
            ->map(fn($t) => [
                'date' => $t->transaction_date->format('d M Y'),
                'type' => $t->type,
                'amount' => 'Rp ' . number_format($t->amount, 0, ',', '.'),
                'desc' => $t->description ?: ($t->student->name ?? '-'),
            ]);

        return response()->json([
            'kas' => ['amount' => $kelas->kas_amount, 'day' => $kelas->kas_day_name],
            'summary' => ['masuk' => $masuk, 'keluar' => $keluar, 'saldo' => $masuk - $keluar],
            'monthly' => $monthly->map(fn($m) => ['month' => $m->month, 'masuk' => $m->masuk, 'keluar' => $m->keluar]),
            'trx' => $trx,
        ]);
    }

    public function usersIndex()
    {
        $users = User::where('role', 'bendahara')->with('kelas')->get();
        $kelas = Kelas::all();
        return view('admin.users.index', compact('users', 'kelas'));
    }

    public function usersCreate()
    {
        $kelas = Kelas::all();
        return view('admin.users.form', compact('kelas'));
    }

    public function usersStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'class_id' => 'required|exists:kelas,id',
        ]);

        if (User::where('class_id', $data['class_id'])->where('role', 'bendahara')->exists()) {
            return back()->withInput()->with('error', 'Kelas sudah punya bendahara!');
        }

        $data['role'] = 'bendahara';
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('admin.users.index')->with('success', 'Bendahara ditambahkan!');
    }

    public function usersEdit(User $user)
    {
        $kelas = Kelas::all();
        return view('admin.users.form', compact('user', 'kelas'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|min:6|confirmed',
            'class_id' => 'required|exists:kelas,id',
        ]);

        if ($data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($user->class_id != $data['class_id'] && 
            User::where('class_id', $data['class_id'])->where('role', 'bendahara')->where('id', '!=', $user->id)->exists()) {
            return back()->withInput()->with('error', 'Kelas tujuan sudah punya bendahara!');
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'Bendahara diupdate!');
    }

    public function usersDestroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Bendahara dihapus!');
    }

    public function exportAll()
    {
        $data = Kelas::with(['students', 'transactions'])->get()->map(fn($k) => [
            'kelas' => $k->class_name,
            'kas' => $k->kas_amount,
            'hari' => $k->kas_day_name,
            'siswa' => $k->students->count(),
            'masuk' => $k->transactions->where('type', 'masuk')->sum('amount'),
            'keluar' => $k->transactions->where('type', 'keluar')->sum('amount'),
            'saldo' => $k->transactions->where('type', 'masuk')->sum('amount') - $k->transactions->where('type', 'keluar')->sum('amount'),
        ]);

        return response()->json(['data' => $data, 'date' => now()->format('Y-m-d H:i')]);
    }
}