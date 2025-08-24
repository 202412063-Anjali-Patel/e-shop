<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data=array(
            'description'=>"anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel",
            'short_des'=>"anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel anjali patel",
            'photo'=>"image.jpg",
            'logo'=>'logo.jpg',
            'address'=>"pethapur - gandhinagar",
            'email'=>"anjalipatel3074@gmail.com",
            'phone'=>"7899465130",
        );
        DB::table('settings')->insert($data);
    }
}
