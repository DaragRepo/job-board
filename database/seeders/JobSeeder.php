<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = Tag::factory(3)->create();
        Job::factory(20)->hasAttached($tags)->create(new Sequence(
            [
                'featured' => false, // first iteration is set to following and next iteration is set to next values then next will be this and so on.
                'schedule' => 'Full Time'
            ],
            [
                'featured' => true,
                'schedule' => 'Part Time'
            ]

        ));
    }
}
