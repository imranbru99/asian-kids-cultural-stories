<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Double Ninth'],
            [
                'title' => 'Double Ninth',
                'happened_on' => '18 October 2026',
                'place' => 'China',
                'summary' => 'The 9th day of the 9th month, a day for climbing and for elders.',
                'practice' => 'Visit an older relative. Chrysanthemum wine is customary in some houses and absent in others.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Winter Solstice'],
            [
                'title' => 'Winter Solstice',
                'happened_on' => '22 December 2026',
                'place' => 'China',
                'summary' => 'Dongzhi. Northern tables lean to dumplings. Southern tables lean to tangyuan.',
                'practice' => 'Ask the family which side of that map they come from before you print a menu.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Jiaozi'],
            [
                'title' => 'Jiaozi',
                'happened_on' => 'New Year\'s Eve',
                'place' => 'North China',
                'summary' => 'Dumplings folded at home on the night of the 16th of February in 2026.',
                'practice' => 'The fold is the family\'s, not a restaurant specification.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Mooncakes'],
            [
                'title' => 'Mooncakes',
                'happened_on' => '25 September 2026',
                'place' => 'China',
                'summary' => 'Filled pastries shared at Mid-Autumn. Lotus, five-kernel, and salted yolk are common; the mould is local.',
                'practice' => 'Give them in even numbers in many Han households. Confirm before you buy a box for a gift.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Zongzi'],
            [
                'title' => 'Zongzi',
                'happened_on' => '19 June 2026',
                'place' => 'China',
                'summary' => 'Glutinous rice wrapped in leaves for the Dragon Boat Festival. Sweet and savoury styles both exist.',
                'practice' => 'Do not publish one provincial filling as the national recipe.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hanfu and qipao'],
            [
                'title' => 'Hanfu and qipao',
                'happened_on' => 'Worn at festivals',
                'place' => 'China',
                'summary' => 'Hanfu is a modern wearing of historical dress. The qipao is a 20th-century garment. They are not the same robe.',
                'practice' => 'Rent from a shop that names the dynasty or the decade. Do not caption both as ancient.',
                'source' => 'Museum labels and dress history',
            ]
        );
    }
}
