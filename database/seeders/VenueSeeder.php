<?php

namespace Database\Seeders;

use App\Models\Sport;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use RuntimeException;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        $venues = [
            [
                'name' => 'Dhaka Sports Hub (Demo)',
                'city' => 'Dhaka',
                'address' => 'Mirpur, Dhaka',
                'facilities' => 'Indoor Court, Parking, Changing Room',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Table Tennis', 'Football'],
            ],
            [
                'name' => 'Uttara Football Arena (Demo)',
                'city' => 'Dhaka',
                'address' => 'Uttara, Dhaka',
                'facilities' => 'Football Ground, Lighting, Seating',
                'description' => 'Football practice and match venue.',
                'sports' => ['Football'],
            ],
            [
                'name' => 'Dhanmondi Fitness Center (Demo)',
                'city' => 'Dhaka',
                'address' => 'Dhanmondi, Dhaka',
                'facilities' => 'Gym, Yoga Studio, Changing Room',
                'description' => 'Fitness and wellness facility.',
                'sports' => ['Boxing', 'Karate', 'Yoga'],
            ],
            [
                'name' => 'Gulshan Tennis Complex (Demo)',
                'city' => 'Dhaka',
                'address' => 'Gulshan, Dhaka',
                'facilities' => 'Tennis Courts, Parking, Seating',
                'description' => 'Tennis and recreational sports facility.',
                'sports' => ['Tennis', 'Basketball'],
            ],
            [
                'name' => 'Chattogram Sports Arena (Demo)',
                'city' => 'Chattogram',
                'address' => 'Panchlaish, Chattogram',
                'facilities' => 'Indoor Court, Parking, Lighting',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Table Tennis', 'Basketball'],
            ],
            [
                'name' => 'Coxs Bazar Beach Sports Center (Demo)',
                'city' => 'Coxs Bazar',
                'address' => 'Kolatoli, Coxs Bazar',
                'facilities' => 'Beach Area, Open Ground, Changing Room',
                'description' => 'Outdoor sports and recreational facility.',
                'sports' => ['Football', 'Volleyball', 'Running'],
            ],
            [
                'name' => 'Cumilla Cricket Academy (Demo)',
                'city' => 'Cumilla',
                'address' => 'Town Hall Area, Cumilla',
                'facilities' => 'Cricket Pitch, Practice Nets, Seating',
                'description' => 'Cricket training and practice venue.',
                'sports' => ['Cricket'],
            ],
            [
                'name' => 'Feni Sports Club (Demo)',
                'city' => 'Feni',
                'address' => 'Feni Sadar, Feni',
                'facilities' => 'Football Ground, Indoor Court, Parking',
                'description' => 'Community sports facility.',
                'sports' => ['Football', 'Kabaddi'],
            ],
            [
                'name' => 'Rajshahi Sports Complex (Demo)',
                'city' => 'Rajshahi',
                'address' => 'Shaheb Bazar, Rajshahi',
                'facilities' => 'Indoor Court, Football Ground, Parking',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Football', 'Volleyball'],
            ],
            [
                'name' => 'Bogura Cricket Ground (Demo)',
                'city' => 'Bogura',
                'address' => 'Satmatha, Bogura',
                'facilities' => 'Cricket Pitch, Practice Nets, Seating',
                'description' => 'Cricket practice and match venue.',
                'sports' => ['Cricket'],
            ],
            [
                'name' => 'Pabna Indoor Sports Center (Demo)',
                'city' => 'Pabna',
                'address' => 'Pabna Sadar, Pabna',
                'facilities' => 'Indoor Court, Changing Room, Lighting',
                'description' => 'Indoor sports facility.',
                'sports' => ['Badminton', 'Table Tennis', 'Basketball'],
            ],
            [
                'name' => 'Natore Fitness Arena (Demo)',
                'city' => 'Natore',
                'address' => 'Natore Sadar, Natore',
                'facilities' => 'Running Track, Gym, Yoga Studio',
                'description' => 'Fitness and recreational facility.',
                'sports' => ['Running', 'Yoga'],
            ],
            [
                'name' => 'Khulna Sports Village (Demo)',
                'city' => 'Khulna',
                'address' => 'Sonadanga, Khulna',
                'facilities' => 'Football Ground, Indoor Court, Parking',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Football', 'Volleyball'],
            ],
            [
                'name' => 'Jashore Tennis Center (Demo)',
                'city' => 'Jashore',
                'address' => 'Jashore Sadar, Jashore',
                'facilities' => 'Tennis Courts, Seating, Changing Room',
                'description' => 'Tennis practice facility.',
                'sports' => ['Tennis'],
            ],
            [
                'name' => 'Kushtia Martial Arts Academy (Demo)',
                'city' => 'Kushtia',
                'address' => 'Kushtia Sadar, Kushtia',
                'facilities' => 'Training Hall, Mats, Changing Room',
                'description' => 'Martial arts training facility.',
                'sports' => ['Boxing', 'Karate'],
            ],
            [
                'name' => 'Satkhira Cricket Club (Demo)',
                'city' => 'Satkhira',
                'address' => 'Satkhira Sadar, Satkhira',
                'facilities' => 'Cricket Pitch, Practice Nets, Seating',
                'description' => 'Cricket practice facility.',
                'sports' => ['Cricket'],
            ],
            [
                'name' => 'Barishal Sports Center (Demo)',
                'city' => 'Barishal',
                'address' => 'Sadar Road, Barishal',
                'facilities' => 'Indoor Court, Parking, Changing Room',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Table Tennis', 'Football'],
            ],
            [
                'name' => 'Patuakhali Football Ground (Demo)',
                'city' => 'Patuakhali',
                'address' => 'Patuakhali Sadar, Patuakhali',
                'facilities' => 'Football Ground, Seating, Lighting',
                'description' => 'Football practice venue.',
                'sports' => ['Football'],
            ],
            [
                'name' => 'Bhola Fitness Club (Demo)',
                'city' => 'Bhola',
                'address' => 'Bhola Sadar, Bhola',
                'facilities' => 'Gym, Running Track, Yoga Studio',
                'description' => 'Fitness and wellness facility.',
                'sports' => ['Running', 'Yoga'],
            ],
            [
                'name' => 'Pirojpur Sports Arena (Demo)',
                'city' => 'Pirojpur',
                'address' => 'Pirojpur Sadar, Pirojpur',
                'facilities' => 'Indoor Court, Training Hall, Parking',
                'description' => 'Indoor sports facility.',
                'sports' => ['Basketball', 'Kabaddi'],
            ],
            [
                'name' => 'Sylhet Sports Complex (Demo)',
                'city' => 'Sylhet',
                'address' => 'Zindabazar, Sylhet',
                'facilities' => 'Football Ground, Indoor Court, Parking',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Football', 'Volleyball'],
            ],
            [
                'name' => 'Moulvibazar Badminton Center (Demo)',
                'city' => 'Moulvibazar',
                'address' => 'Moulvibazar Sadar, Moulvibazar',
                'facilities' => 'Indoor Court, Lighting, Changing Room',
                'description' => 'Badminton practice facility.',
                'sports' => ['Badminton'],
            ],
            [
                'name' => 'Habiganj Cricket Academy (Demo)',
                'city' => 'Habiganj',
                'address' => 'Habiganj Sadar, Habiganj',
                'facilities' => 'Cricket Pitch, Practice Nets, Seating',
                'description' => 'Cricket training facility.',
                'sports' => ['Cricket'],
            ],
            [
                'name' => 'Sunamganj Martial Arts Center (Demo)',
                'city' => 'Sunamganj',
                'address' => 'Sunamganj Sadar, Sunamganj',
                'facilities' => 'Training Hall, Mats, Changing Room',
                'description' => 'Martial arts and fitness facility.',
                'sports' => ['Boxing', 'Karate'],
            ],
            [
                'name' => 'Rangpur Sports Arena (Demo)',
                'city' => 'Rangpur',
                'address' => 'Jahaj Company More, Rangpur',
                'facilities' => 'Indoor Court, Football Ground, Parking',
                'description' => 'Multi-purpose sports facility.',
                'sports' => ['Badminton', 'Table Tennis', 'Football'],
            ],
            [
                'name' => 'Dinajpur Cricket Ground (Demo)',
                'city' => 'Dinajpur',
                'address' => 'Dinajpur Sadar, Dinajpur',
                'facilities' => 'Cricket Pitch, Practice Nets, Seating',
                'description' => 'Cricket practice and match venue.',
                'sports' => ['Cricket'],
            ],
            [
                'name' => 'Kurigram Sports Club (Demo)',
                'city' => 'Kurigram',
                'address' => 'Kurigram Sadar, Kurigram',
                'facilities' => 'Football Ground, Indoor Court, Lighting',
                'description' => 'Community sports facility.',
                'sports' => ['Football', 'Volleyball'],
            ],
            [
                'name' => 'Gaibandha Fitness Center (Demo)',
                'city' => 'Gaibandha',
                'address' => 'Gaibandha Sadar, Gaibandha',
                'facilities' => 'Gym, Running Track, Yoga Studio',
                'description' => 'Fitness and wellness facility.',
                'sports' => ['Running', 'Yoga'],
            ],
        ];

        foreach ($venues as $data) {
            $venue = Venue::updateOrCreate(
                [
                    'name' => $data['name'],
                    'city' => $data['city'],
                ],
                [
                    'address' => $data['address'],
                    'facilities' => $data['facilities'],
                    'description' => $data['description'],
                ]
            );

            $sports = Sport::whereIn('name', $data['sports'])->get();

            if ($sports->count() !== count($data['sports'])) {
                $foundNames = $sports->pluck('name')->all();
                $missing = array_diff($data['sports'], $foundNames);

                throw new RuntimeException(
                    'Missing sports in database: ' . implode(', ', $missing)
                );
            }

            $venue->sports()->sync($sports->pluck('id')->all());
        }
    }
}
