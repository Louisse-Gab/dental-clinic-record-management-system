<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use App\Models\TreatmentRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Working accounts (one per role, the 4 group members are the dentists):
 *
 *   Admin    -> Test Admin           username: admin      password: Admin@12345
 *   Employee -> Test Employee        username: employee   password: Employee@12345
 *   Dentist  -> Dr. Louisse Lizen    username: louisse@dentist   password: Dentist@12345
 *   Dentist  -> Dr. Lewis Gecarane   username: lewis@dentist     password: Dentist@12345
 *   Dentist  -> Dr. Jester Trinidad  username: jester@dentist    password: Dentist@12345
 *   Dentist  -> Dr. Vincent Juvida   username: vincent@dentist   password: Dentist@12345
 *
 * Plus a small SAMPLE set (5 each) of fictional patients, appointments,
 * treatment records and activity logs, so every page has something to show.
 *
 * Passwords are hashed automatically (User model "hashed" cast).
 * Fresh start: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------- Test accounts: admin + employee ---------- */

        $admin = $this->account('admin', 'Test', 'Admin', User::ROLE_ADMIN, 'Admin@12345');
        $employee = $this->account('employee', 'Test', 'Employee', User::ROLE_EMPLOYEE, 'Employee@12345');

        /* ---------- Dentists: the 4 group members (login account + dentist record) ---------- */

        $dentists = collect([
            ['louisse', 'Louisse', 'Lizen', 'General Dentistry', '0917 100 0001'],
            ['lewis', 'Lewis', 'Gecarane', 'Orthodontics', '0917 100 0002'],
            ['jester', 'Jester', 'Trinidad', 'Pediatric Dentistry', '0917 100 0003'],
            ['vincent', 'Vincent', 'Juvida', 'Endodontics', '0917 100 0004'],
        ])->mapWithKeys(function ($d) {
            [$key, $first, $last, $specialization, $contact] = $d;
            $user = $this->account("{$key}@dentist", $first, $last, User::ROLE_DENTIST, 'Dentist@12345', "{$key}@dentally.test");

            return [$key => Dentist::updateOrCreate(['user_id' => $user->id], [
                'dentist_name' => "Dr. {$first} {$last}",
                'specialization' => $specialization,
                'contact_information' => $contact,
            ])];
        });

        /* ---------- 5 sample patients (fictional) ---------- */

        $patients = collect([
            ['Juan Dela Cruz', '1995-04-12', 'Male', '0918 111 2233', 'Sampaloc, Manila'],
            ['Ana Villanueva', '2001-09-30', 'Female', '0927 444 5566', 'Diliman, Quezon City'],
            ['Carlos Mendoza', '1988-01-05', 'Male', '0939 777 8899', 'Poblacion, Makati City'],
            ['Bea Ramos', '2010-06-18', 'Female', '0917 222 3344', 'Malate, Manila'],
            ['Liza Fernandez', '1965-03-27', 'Female', '0928 666 7788', 'San Juan City'],
        ])->mapWithKeys(fn ($p) => [$p[0] => Patient::updateOrCreate(['patient_name' => $p[0]], [
            'date_of_birth' => $p[1],
            'gender' => $p[2],
            'contact_information' => $p[3],
            'address' => $p[4],
        ])]);

        /* ---------- 5 sample appointments: past, today and upcoming ---------- */

        $at = fn (int $days, int $hour, int $minute = 0) => today()->addDays($days)->setTime($hour, $minute);

        $appointments = [
            ['Carlos Mendoza', 'vincent', $at(-7, 10, 30), 'Toothache on lower left molar'],
            ['Juan Dela Cruz', 'louisse', $at(0, 9), 'Dental check-up and cleaning'],
            ['Ana Villanueva', 'lewis', $at(0, 13, 30), 'Monthly braces adjustment'],
            ['Bea Ramos', 'jester', $at(2, 15), 'Fluoride application'],
            ['Liza Fernandez', 'louisse', $at(5, 11), 'Denture fitting'],
        ];

        foreach ($appointments as [$patient, $dentist, $date, $purpose]) {
            $appointment = Appointment::updateOrCreate(
                ['patient_id' => $patients[$patient]->patient_id, 'purpose_of_appointment' => $purpose],
                ['dentist_id' => $dentists[$dentist]->dentist_id, 'appointment_date' => $date]
            );

            // Past visits were already marked as done by their dentist.
            if ($date->isPast() && ! $date->isToday()) {
                $appointment->forceFill(['status' => Appointment::STATUS_COMPLETED, 'completed_at' => $date->copy()->addHour()])->save();
            }
        }

        /* ---------- 5 sample treatment records ---------- */

        $treatments = [
            ['Juan Dela Cruz', 'louisse', 'Oral Prophylaxis', 'Scaling and polishing, all quadrants. Advised flossing daily.', -30],
            ['Carlos Mendoza', 'vincent', 'Root Canal Treatment', 'Root canal on tooth #36, session 1. Temporary filling placed.', -7],
            ['Ana Villanueva', 'lewis', 'Braces Adjustment', 'Changed upper and lower archwires; replaced two elastic ligatures.', -14],
            ['Bea Ramos', 'jester', 'Pit and Fissure Sealant', 'Sealant applied on teeth #16, #26, #36 and #46.', -60],
            ['Liza Fernandez', 'louisse', 'Dentures', 'Took impressions for an upper partial denture.', -21],
        ];

        foreach ($treatments as [$patient, $dentist, $type, $details, $days]) {
            TreatmentRecord::updateOrCreate(
                ['patient_id' => $patients[$patient]->patient_id, 'treatment_type' => $type],
                ['dentist_id' => $dentists[$dentist]->dentist_id, 'treatment_details' => $details, 'treatment_date' => today()->addDays($days)]
            );
        }

        /* ---------- 5 sample activity logs (only on an empty logs table) ---------- */

        if (ActivityLog::count() === 0) {
            $logs = [
                [$admin, 'Created a Dentist account for Louisse Lizen', -35, 9],
                [$employee, 'Added patient Juan Dela Cruz', -33, 8],
                [$employee, 'Booked an appointment for Juan Dela Cruz', -2, 9],
                [User::where('username', 'vincent@dentist')->first(), 'Added a treatment record (Root Canal Treatment) for Carlos Mendoza', -7, 11],
                [$admin, 'Updated dentist Dr. Lewis Gecarane', -1, 16],
            ];

            foreach ($logs as [$user, $action, $days, $hour]) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'action' => $action,
                    'date_time' => Carbon::today()->addDays($days)->setTime($hour, 15),
                ]);
            }
        }
    }

    private function account(string $username, string $first, string $last, string $role, string $password, ?string $email = null): User
    {
        return User::updateOrCreate(['username' => $username], [
            'first_name' => $first,
            'last_name' => $last,
            'email' => $email ?? $username.'@dentally.test',
            'password' => $password,
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => now(),
        ]);
    }
}
