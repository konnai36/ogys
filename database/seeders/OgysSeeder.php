<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventDay;
use App\Models\Organization;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OgysSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $definitions = [
                [
                    'org' => [
                        'slug' => 'keyakigaoka',
                        'name' => 'けやきが丘地域食堂',
                    ],
                    'users' => [
                        ['name' => '近内テスト', 'email' => 'keyakigaoka_user1@example.test'],
                        ['name' => '山田 太郎', 'email' => 'keyakigaoka_user2@example.test'],
                        ['name' => '佐藤 花子', 'email' => 'keyakigaoka_user3@example.test'],
                        ['name' => '鈴木 一郎', 'email' => 'keyakigaoka_user4@example.test'],
                        ['name' => '高橋 美咲', 'email' => 'keyakigaoka_user5@example.test'],
                        ['name' => '伊藤 健',   'email' => 'keyakigaoka_user6@example.test'],
                        ['name' => '渡辺 彩',   'email' => 'keyakigaoka_user7@example.test'],
                    ],
                ],
                [
                    'org' => [
                        'slug' => 'mizukigaoka',
                        'name' => 'みずきが丘地域食堂',
                    ],
                    'users' => [
                        ['name' => '水木 太郎', 'email' => 'mizukigaoka_user1@example.test'],
                        ['name' => '水木 花子', 'email' => 'mizukigaoka_user2@example.test'],
                        ['name' => '青木 一郎', 'email' => 'mizukigaoka_user3@example.test'],
                        ['name' => '青木 美咲', 'email' => 'mizukigaoka_user4@example.test'],
                        ['name' => '中村 健',   'email' => 'mizukigaoka_user5@example.test'],
                        ['name' => '小林 彩',   'email' => 'mizukigaoka_user6@example.test'],
                        ['name' => '加藤 翼',   'email' => 'mizukigaoka_user7@example.test'],
                    ],
                ],
            ];

            foreach ($definitions as $def) {
                $this->seedOrganizationBlock($def['org'], $def['users']);
            }
        });
    }

    private function seedOrganizationBlock(array $orgDef, array $userDefs): void
    {
        $org = Organization::updateOrCreate(
            ['slug' => $orgDef['slug']],
            ['name' => $orgDef['name']]
        );

        $event = Event::updateOrCreate(
            [
                'organization_id' => $org->id,
                'slug' => 'spring',
            ],
            [
                'name' => '王将お子様弁当受取予約',
                'season' => '2026春',
                'slot_minutes' => 10,
            ]
        );

        $users = $this->createUsers($userDefs);

        $existingDayIds = EventDay::where('event_id', $event->id)->pluck('id');
        if ($existingDayIds->isNotEmpty()) {
            Reservation::whereIn('event_day_id', $existingDayIds)->delete();
            EventDay::whereIn('id', $existingDayIds)->delete();
        }

        $dayMap = [];

        $dayDefinitions = [
            [
                'date' => '2026-03-25',
                'capacity' => 30,
                'pickup_start' => '16:30:00',
                'pickup_end' => '17:30:00',
                'max_per_user' => 5,
                'is_open' => true,
            ],
            [
                'date' => '2026-03-27',
                'capacity' => 30,
                'pickup_start' => '16:30:00',
                'pickup_end' => '17:30:00',
                'max_per_user' => 5,
                'is_open' => true,
            ],
            [
                'date' => '2026-03-30',
                'capacity' => 30,
                'pickup_start' => '16:30:00',
                'pickup_end' => '17:30:00',
                'max_per_user' => 5,
                'is_open' => true,
            ],
            [
                'date' => '2026-04-01',
                'capacity' => 30,
                'pickup_start' => '16:30:00',
                'pickup_end' => '17:30:00',
                'max_per_user' => 5,
                'is_open' => false,
            ],
            [
                'date' => '2026-04-03',
                'capacity' => 30,
                'pickup_start' => '16:30:00',
                'pickup_end' => '17:30:00',
                'max_per_user' => 5,
                'is_open' => true,
            ],
        ];

        foreach ($dayDefinitions as $dayDef) {
            $day = EventDay::create([
                'event_id' => $event->id,
                'date' => $dayDef['date'],
                'pickup_start' => $dayDef['pickup_start'],
                'pickup_end' => $dayDef['pickup_end'],
                'capacity' => $dayDef['capacity'],
                'max_per_user' => $dayDef['max_per_user'],
                'is_open' => $dayDef['is_open'],
            ]);

            $dayMap[$day->date] = $day;
        }

        $u1 = $users[0];
        $u2 = $users[1];
        $u3 = $users[2];
        $u4 = $users[3];
        $u5 = $users[4];
        $u6 = $users[5];
        $u7 = $users[6];

        /*
         |-------------------------------------------
         | 2026-03-25: 少し入っている日（合計 8）
         |-------------------------------------------
         */
        $this->createReservation($dayMap['2026-03-25'], $u1, 3, '16:30:00', '子ども3人分');
        $this->createReservation($dayMap['2026-03-25'], $u2, 2, '16:40:00', null);
        $this->createReservation($dayMap['2026-03-25'], $u3, 3, '17:00:00', '少し早めに受け取りたいです');

        /*
         |-------------------------------------------
         | 2026-03-27: 全部予約済みの日（合計 30）
         | 6人 × 5個
         |-------------------------------------------
         */
        $this->createReservation($dayMap['2026-03-27'], $u1, 5, '16:30:00', null);
        $this->createReservation($dayMap['2026-03-27'], $u2, 5, '16:40:00', null);
        $this->createReservation($dayMap['2026-03-27'], $u3, 5, '16:50:00', null);
        $this->createReservation($dayMap['2026-03-27'], $u4, 5, '17:00:00', null);
        $this->createReservation($dayMap['2026-03-27'], $u5, 5, '17:10:00', null);
        $this->createReservation($dayMap['2026-03-27'], $u6, 5, '17:20:00', null);

        /*
         |-------------------------------------------
         | 2026-03-30: 予約ゼロの日
         |-------------------------------------------
         | 何も作らない
         */

        /*
         |-------------------------------------------
         | 2026-04-01: 締切日（is_open = false）
         | 既存予約あり（合計 7）
         |-------------------------------------------
         */
        $this->createReservation($dayMap['2026-04-01'], $u1, 2, '16:30:00', 'すでに予約済み');
        $this->createReservation($dayMap['2026-04-01'], $u7, 5, '16:50:00', null);

        /*
         |-------------------------------------------
         | 2026-04-03: 少しだけ予約がある日（合計 5）
         |-------------------------------------------
         */
        $this->createReservation($dayMap['2026-04-03'], $u4, 5, '17:00:00', '5個ちょうど');
    }

    /**
     * @return User[]
     */
    private function createUsers(array $userDefs): array
    {
        $users = [];

        foreach ($userDefs as $def) {
            $users[] = User::updateOrCreate(
                ['email' => $def['email']],
                [
                    'name' => $def['name'],
                    'password' => Hash::make('password'),
                ]
            );
        }

        return $users;
    }

    private function createReservation(
        EventDay $day,
        User $user,
        int $quantity,
        string $pickupTime,
        ?string $note = null
    ): Reservation {
        if ($quantity < 1 || $quantity > $day->max_per_user) {
            throw new \InvalidArgumentException("quantity {$quantity} is invalid for max_per_user={$day->max_per_user}");
        }

        return Reservation::create([
            'event_day_id' => $day->id,
            'user_id' => $user->id,
            'name' => $user->name ?? '名称未設定',
            'quantity' => $quantity,
            'pickup_time' => $pickupTime,
            'note' => $note,
            'picked_up_at' => null,
        ]);
    }
}