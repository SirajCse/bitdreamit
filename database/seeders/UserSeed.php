<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'sirajuddoulla@gmail.com',
            'email_verified' => 1,
            'phone_verified' => 1,
            'password' => bcrypt('password')
        ]);

        $user->assignRole('SUPER-ADMIN');
    }
}
