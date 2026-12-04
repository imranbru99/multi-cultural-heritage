<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A story travels and changes'],
            [
                'title' => 'A story travels and changes',
                'happened_on' => 'For children',
                'place' => 'More than one coast',
                'summary' => 'Anansi in Ghana and Anansi in Jamaica. Cinderella-type tales in Europe and Asia. Say where this telling is from.',
                'practice' => 'Do not claim the oldest version.',
                'source' => 'Folktale scholarship, in brief',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A feast has a fast beside it'],
            [
                'title' => 'A feast has a fast beside it',
                'happened_on' => 'The same week',
                'place' => 'A global kitchen',
                'summary' => 'Eid follows a fast. Carnival precedes a fast. Diwali is not a fast. The calendar has to say which.',
                'practice' => 'Do not print one \'world feast\' menu.',
                'source' => 'Festival food',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'What the law requires'],
            [
                'title' => 'What the law requires',
                'happened_on' => 'The country of the wedding',
                'place' => 'Global',
                'summary' => 'A religious rite may not be the legal marriage. The civil paper is the state\'s.',
                'practice' => 'This app does not give legal advice. It stores what the couple says the day is.',
                'source' => 'Civil custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Do not mash the rites'],
            [
                'title' => 'Do not mash the rites',
                'happened_on' => 'A playlist',
                'place' => 'Global',
                'summary' => 'A hymn, a raga, and a haka do not belong in one \'world spirituality\' mix.',
                'practice' => 'Separate the tracks and name the people.',
                'source' => 'Listening ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The pattern has an owner'],
            [
                'title' => 'The pattern has an owner',
                'happened_on' => 'Worldwide',
                'place' => 'Workshops',
                'summary' => 'A motif can be a clan\'s. Buying a tourist copy is not the same as commissioning a maker.',
                'practice' => 'Name the maker.',
                'source' => 'Craft ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A tree with permission'],
            [
                'title' => 'A tree with permission',
                'happened_on' => 'Living people',
                'place' => 'Global',
                'summary' => 'Birth dates of living people are private.',
                'practice' => 'Store the dead in detail only when the family has published them. Mark samples as samples.',
                'source' => 'Archive practice',
            ]
        );
    }
}
