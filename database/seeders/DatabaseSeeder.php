<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@kasdesa.test'], ['name' => 'Administrator', 'password' => Hash::make('password'), 'role' => 'admin']);
        $petugas = User::updateOrCreate(['email' => 'petugas@kasdesa.test'], ['name' => 'Petugas Keuangan', 'password' => Hash::make('password'), 'role' => 'petugas']);
        User::updateOrCreate(['email' => 'verifikator@kasdesa.test'], ['name' => 'Verifikator Desa', 'password' => Hash::make('password'), 'role' => 'verifikator']);

        if (Transaction::count() === 0) {
            Transaction::create(['code'=>'KDS-DEMO-001','transaction_date'=>now()->subDays(4),'type'=>'income','amount'=>15000000,'description'=>'Contoh penerimaan dana desa','fund_source'=>'Dana Desa','budget_field'=>'Penyelenggaraan pemerintahan','activity'=>'Penerimaan contoh','recipient'=>'Bendahara Desa','status'=>'approved','submitted_by'=>$petugas->id,'verified_by'=>$admin->id,'verified_at'=>now()]);
            Transaction::create(['code'=>'KDS-DEMO-002','transaction_date'=>now()->subDays(2),'type'=>'expense','amount'=>3500000,'description'=>'Contoh belanja operasional','fund_source'=>'Dana Desa','budget_field'=>'Pembangunan desa','activity'=>'Belanja contoh','recipient'=>'Toko Contoh','status'=>'approved','submitted_by'=>$petugas->id,'verified_by'=>$admin->id,'verified_at'=>now()]);
            Transaction::create(['code'=>'KDS-DEMO-003','transaction_date'=>now(),'type'=>'expense','amount'=>1250000,'description'=>'Contoh transaksi menunggu verifikasi','fund_source'=>'Alokasi Dana Desa','budget_field'=>'Pembinaan kemasyarakatan','activity'=>'Kegiatan contoh','recipient'=>'Penyedia Contoh','status'=>'submitted','submitted_by'=>$petugas->id]);
        }
    }
}
