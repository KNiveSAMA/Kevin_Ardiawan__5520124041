<?php

namespace Database\Seeders;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class supplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('suppliers')->insert([
            'nama_supplier'=>'Kazuma Kiryu',
            'alamat'=>'Kamurocho, Tokyo'
            ]);
        DB::table('suppliers')->insert([
                'nama_supplier'=>'Majima Goro',
                'alamat'=>'Sotenbori, Osaka'            
            ]);
            //
            }
}
