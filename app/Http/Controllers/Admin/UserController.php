<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TeacherProfile;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class UserController extends Controller
{
    /** Tampilkan daftar semua pengguna dengan filter dan pencarian */
    public function index(Request $request)
    {
        $query = User::with(['teacherProfile', 'studentProfile'])
            ->withCount(['taughtClassrooms', 'enrolledClassrooms']);

        // Filter berdasarkan pencarian nama / username / email
        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('teacherProfile', function ($tp) use ($search) {
                      $tp->where('full_name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  })
                  ->orWhereHas('studentProfile', function ($sp) use ($search) {
                      $sp->where('full_name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Filter berdasarkan peran (role)
        if ($role = $request->input('role')) {
            if (in_array($role, ['teacher', 'student', 'admin'])) {
                $query->where('role', $role);
            }
        }

        // Filter berdasarkan status
        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'inactive'])) {
                $query->where('status', $status);
            }
        }

        $users = $query->orderByDesc('id')->paginate(12)->withQueryString();

        // Ringkasan untuk kartu statistik di atas tabel
        $countAll = User::count();
        $countTeachers = User::where('role', 'teacher')->count();
        $countStudents = User::where('role', 'student')->count();
        $countAdmins = User::where('role', 'admin')->count();

        return view('admin.users.index', [
            'users'         => $users,
            'countAll'      => $countAll,
            'countTeachers' => $countTeachers,
            'countStudents' => $countStudents,
            'countAdmins'   => $countAdmins,
            'currentSearch' => $request->input('search', ''),
            'currentRole'   => $request->input('role', ''),
            'currentStatus' => $request->input('status', ''),
        ]);
    }

    /** Simpan pengguna baru */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username'  => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email'     => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:6'],
            'role'      => ['required', 'in:teacher,student,admin'],
            'status'    => ['required', 'in:active,inactive'],
            'full_name' => ['nullable', 'string', 'max:150'],
            'phone'     => ['nullable', 'string', 'max:30', 'regex:/^\\+?[0-9][0-9\\s().-]*$/'],
            'bio'       => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        $fullName = !empty($validated['full_name']) ? trim($validated['full_name']) : $validated['username'];

        if ($user->role === 'teacher') {
            TeacherProfile::create([
                'user_id'   => $user->id,
                'full_name' => $fullName,
                'phone'     => $validated['phone'] ?? null,
                'bio'       => $validated['bio'] ?? null,
            ]);
        } elseif ($user->role === 'student') {
            StudentProfile::create([
                'user_id'   => $user->id,
                'full_name' => $fullName,
                'phone'     => $validated['phone'] ?? null,
                'bio'       => $validated['bio'] ?? null,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$user->username} ({$user->role}) berhasil ditambahkan!");
    }

    /** Download template file Excel / CSV untuk import data pengguna */
    public function downloadTemplate(Request $request)
    {
        $format = strtolower($request->query('format', 'xlsx'));

        if ($format === 'csv') {
            $headers = [
                'Content-Type'        => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="template_import_pengguna.csv"',
            ];

            $callback = function () {
                $handle = fopen('php://output', 'w');
                fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
                fputcsv($handle, ['username', 'email', 'password', 'role', 'full_name', 'phone', 'bio', 'status']);
                fputcsv($handle, ['hans_muller', 'hans@germ.id', 'password123', 'teacher', 'Hans Müller', '08123456789', 'Guru Bahasa Jerman Level A1', 'active']);
                fputcsv($handle, ['clara_schmidt', 'clara@germ.id', 'password123', 'student', 'Clara Schmidt', '08987654321', 'Siswa Kelas Pemula', 'active']);
                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Format Excel (.xlsx)
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Pengguna');

        $headers = ['username', 'email', 'password', 'role', 'full_name', 'phone', 'bio', 'status'];
        $sheet->fromArray([$headers], null, 'A1');

        $sampleData = [
            ['hans_muller', 'hans@germ.id', 'password123', 'teacher', 'Hans Müller', '08123456789', 'Guru Bahasa Jerman Level A1', 'active'],
            ['clara_schmidt', 'clara@germ.id', 'password123', 'student', 'Clara Schmidt', '08987654321', 'Siswa Kelas Pemula', 'active'],
        ];
        $sheet->fromArray($sampleData, null, 'A2');

        // Styling Header khas Germ.id (Gold)
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => '1A1617']],
            'fill' => [
                'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F2BD1D'],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => 'D4A310'],
                ],
            ],
        ];
        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_import_pengguna.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** Import data pengguna dari berkas Excel / CSV */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10240'],
        ]);

        $file = $request->file('file');

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membaca berkas Excel: ' . $e->getMessage());
        }

        if (empty($rows) || count($rows) < 2) {
            return back()->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
        }

        // Ambil baris pertama sebagai header
        $firstRow = array_shift($rows);
        $headerMap = [];
        foreach ($firstRow as $colKey => $colName) {
            $normalized = strtolower(trim((string)$colName));
            if (in_array($normalized, ['username', 'user', 'uname'])) {
                $headerMap['username'] = $colKey;
            } elseif (in_array($normalized, ['email', 'surel'])) {
                $headerMap['email'] = $colKey;
            } elseif (in_array($normalized, ['password', 'sandi', 'pass'])) {
                $headerMap['password'] = $colKey;
            } elseif (in_array($normalized, ['role', 'peran'])) {
                $headerMap['role'] = $colKey;
            } elseif (in_array($normalized, ['full_name', 'name', 'nama', 'nama_lengkap'])) {
                $headerMap['full_name'] = $colKey;
            } elseif (in_array($normalized, ['phone', 'telepon', 'no_hp', 'hp'])) {
                $headerMap['phone'] = $colKey;
            } elseif (in_array($normalized, ['bio', 'keterangan', 'catatan'])) {
                $headerMap['bio'] = $colKey;
            } elseif (in_array($normalized, ['status'])) {
                $headerMap['status'] = $colKey;
            }
        }

        if (empty($headerMap['username']) || empty($headerMap['email'])) {
            return back()->with('error', 'Berkas harus memiliki minimal kolom "username" dan "email" pada baris pertama.');
        }

        $imported = 0;
        $skipped = [];
        $existingUsernames = User::pluck('username')->map(fn($v) => strtolower($v))->toArray();
        $existingEmails = User::pluck('email')->map(fn($v) => strtolower($v))->toArray();

        $rowNum = 1;
        foreach ($rows as $row) {
            $rowNum++;

            $username = trim((string)($row[$headerMap['username']] ?? ''));
            $email = trim((string)($row[$headerMap['email']] ?? ''));

            if (empty($username) && empty($email)) {
                continue;
            }

            if (empty($username) || empty($email)) {
                $skipped[] = "Baris {$rowNum}: Username atau email tidak boleh kosong.";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped[] = "Baris {$rowNum}: Format email \"{$email}\" tidak valid.";
                continue;
            }

            if (in_array(strtolower($username), $existingUsernames)) {
                $skipped[] = "Baris {$rowNum}: Username \"{$username}\" sudah ada.";
                continue;
            }

            if (in_array(strtolower($email), $existingEmails)) {
                $skipped[] = "Baris {$rowNum}: Email \"{$email}\" sudah ada.";
                continue;
            }

            $rawRole = strtolower(trim((string)($row[$headerMap['role'] ?? ''] ?? 'student')));
            $role = match ($rawRole) {
                'guru', 'teacher', 'pengajar'   => 'teacher',
                'admin', 'administrator'        => 'admin',
                default                         => 'student',
            };

            $rawStatus = strtolower(trim((string)($row[$headerMap['status'] ?? ''] ?? 'active')));
            $status = in_array($rawStatus, ['inactive', 'nonaktif', '0', 'false']) ? 'inactive' : 'active';

            $rawPassword = trim((string)($row[$headerMap['password'] ?? ''] ?? ''));
            $password = !empty($rawPassword) ? $rawPassword : 'germid123';

            $rawFullName = trim((string)($row[$headerMap['full_name'] ?? ''] ?? ''));
            $fullName = !empty($rawFullName) ? $rawFullName : $username;

            $phone = !empty($headerMap['phone']) ? trim((string)($row[$headerMap['phone']] ?? '')) : null;
            $bio = !empty($headerMap['bio']) ? trim((string)($row[$headerMap['bio']] ?? '')) : null;

            if ($phone !== null && $phone !== '' && !preg_match('/^\\+?[0-9][0-9\\s().-]*$/', $phone)) {
                $skipped[] = "Baris {$rowNum}: Nomor telepon hanya boleh berisi angka dan format umum (+, spasi, tanda kurung, titik, atau strip).";
                continue;
            }

            $user = User::create([
                'username' => $username,
                'email'    => $email,
                'password' => Hash::make($password),
                'role'     => $role,
                'status'   => $status,
            ]);

            if ($role === 'teacher') {
                TeacherProfile::create([
                    'user_id'   => $user->id,
                    'full_name' => $fullName,
                    'phone'     => $phone,
                    'bio'       => $bio,
                ]);
            } elseif ($role === 'student') {
                StudentProfile::create([
                    'user_id'   => $user->id,
                    'full_name' => $fullName,
                    'phone'     => $phone,
                    'bio'       => $bio,
                ]);
            }

            $existingUsernames[] = strtolower($username);
            $existingEmails[] = strtolower($email);
            $imported++;
        }

        $msg = "Proses import selesai. {$imported} pengguna baru berhasil ditambahkan.";
        if (count($skipped) > 0) {
            $skipCount = count($skipped);
            $sampleSkipped = implode(', ', array_slice($skipped, 0, 3));
            $msg .= " ({$skipCount} baris dilewati karena duplikasi/tidak valid: {$sampleSkipped}" . ($skipCount > 3 ? ", dll." : "") . ")";
        }

        return redirect()->route('admin.users.index')->with('success', $msg);
    }

    /** Perbarui data pengguna */
    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username'  => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email'     => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => ['nullable', 'string', 'min:6'],
            'role'      => ['required', 'in:teacher,student,admin'],
            'status'    => ['required', 'in:active,inactive'],
            'full_name' => ['nullable', 'string', 'max:150'],
            'phone'     => ['nullable', 'string', 'max:30', 'regex:/^\\+?[0-9][0-9\\s().-]*$/'],
            'bio'       => ['nullable', 'string', 'max:500'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka dan format umum seperti +, spasi, tanda kurung, titik, atau strip.',
        ]);

        if ($user->id === Auth::id() && $validated['status'] === 'inactive') {
            return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun yang sedang digunakan saat ini.']);
        }

        $user->username = $validated['username'];
        $user->email    = $validated['email'];
        $user->role     = $validated['role'];
        $user->status   = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $fullName = !empty($validated['full_name']) ? trim($validated['full_name']) : $validated['username'];

        if ($user->role === 'teacher') {
            TeacherProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $fullName,
                    'phone'     => $validated['phone'] ?? null,
                    'bio'       => $validated['bio'] ?? null,
                ]
            );
        } elseif ($user->role === 'student') {
            StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'full_name' => $fullName,
                    'phone'     => $validated['phone'] ?? null,
                    'bio'       => $validated['bio'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->username} berhasil diperbarui!");
    }

    /** Ubah cepat status aktif/nonaktif */
    public function toggleStatus(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        $statusText = $user->status === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status akun {$user->username} berhasil {$statusText}.");
    }

    /** Hapus pengguna dari sistem */
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->id === 1) {
            return back()->with('error', 'Akun Administrator utama tidak dapat dihapus.');
        }

        $username = $user->username;

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($user) {
                // 1. Hapus riwayat pengerjaan latihan/kuis murid
                $attemptIds = \App\Models\AssessmentAttempt::where('student_id', $user->id)->pluck('id');
                if ($attemptIds->isNotEmpty()) {
                    \App\Models\AssessmentAnswer::whereIn('attempt_id', $attemptIds)->delete();
                    \App\Models\AssessmentAttempt::whereIn('id', $attemptIds)->delete();
                }

                // 2. Hapus berkas & data pengumpulan tugas murid
                $submissions = \App\Models\AssignmentSubmission::where('student_id', $user->id)->get();
                foreach ($submissions as $sub) {
                    if (!empty($sub->file_path)) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($sub->file_path);
                    }
                    $sub->delete();
                }

                // 3. Hapus progres materi, rapor siswa, & notifikasi
                \App\Models\MaterialProgress::where('student_id', $user->id)->delete();
                \App\Models\ProgressReport::where('student_id', $user->id)->delete();
                \App\Models\Notification::where('user_id', $user->id)->delete();

                // 4. Lepas keanggotaan kelas & profil
                $user->enrolledClassrooms()->detach();
                $user->taughtClassrooms()->detach();
                $user->teacherProfile()?->delete();
                $user->studentProfile()?->delete();

                $user->delete();
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "Pengguna {$username} tidak dapat dihapus karena masih menjadi pembuat kelas, materi, bank soal, atau laporan. Nonaktifkan akun saja jika tidak ingin menghilangkan data kelas.");
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna {$username} berhasil dihapus dari sistem.");
    }
}
