<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'first_name' => 'Chetha',
            'last_name' => 'Gunaratne',
            'email' => 'chethagunaratne@sltc.ac.lk',
            'password' => bcrypt('sltc@chetha'),
            'phone_number' => '764729594',
            'address'=> '512/w, Borella, Colombo 08',
            'prefix'=>'mrs',
            'initials'=> 'G.G',
            'nic'=>'997172647V',
            'created_by'=>1,
            'updated_by'=>1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $user->assignRole('admin');
    }
}
