<?php

use App\Models\Medication;

Artisan::command('medication:add', function () {
    $this->info("=== Add New Medications ===");

    do {
        $name = $this->ask('Enter medication name (or type "exit" to quit)');
        if (strtolower($name) === 'exit') {
            $this->info("Exiting medication add...");
            break;
        }

        $dose = $this->ask('Enter dose (e.g., 500mg)');
        $frequency = $this->ask('Enter frequency (e.g., 3 times a day)');
        $time = $this->ask('Enter time(s) (e.g., 6:00AM, 12:00PM, 6:00PM, 12:00AM)');
        $startDate = $this->ask('Enter start date (YYYY-MM-DD)');
        $endDate = $this->ask('Enter end date (YYYY-MM-DD)');
        $notes = $this->ask('Enter notes (optional)');
        $userId = $this->ask('Enter user ID (optional)', null);

        // Create the medication
        $med = Medication::create([
            'name' => $name,
            'dose' => $dose,
            'frequency' => $frequency,
            'time' => $time, // now stored as string
            'start_date' => $startDate,
            'end_date' => $endDate,
            'notes' => $notes,
            'user_id' => $userId,
            'taken' => 0, // default
        ]);

        $this->info("✅ Medication '{$med->name}' added successfully!\n");

    } while (true);
});
