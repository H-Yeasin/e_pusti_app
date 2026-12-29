<?php

namespace App\Console;

use App\Mail\WebinarRegistrationReminderEmail;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $webinar_registrations = WebinarRegistration::where('date', '>=', now())
                ->where('date', '<=', now()->addHours(24)) // Adjust the time frame as needed
                ->get();

            foreach ($webinar_registrations as $webinar_registration) {

                $mail_data = [
                    'name' => $webinar_registration->name,
                    'emaill' => $webinar_registration->email
                ];

                Mail::to($mail_data['email'])->send(new WebinarRegistrationReminderEmail($mail_data));
            }
        })->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
