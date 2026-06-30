<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BusinessHour;
use App\Models\Service;
use Carbon\Carbon;
use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        $services = Service::where('status', 1)->get();

        return view('frontend.appointment.book', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_name'  => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|digits:10',
            'notes'         => 'required|string|max:1000',
        ]);

        // Database Save
        $appointment = Appointment::create([
            'patient_name'  => $request->patient_name,
            'patient_email' => $request->patient_email,
            'country_code'  => '+1',
            'country'       => 'CA',
            'patient_phone' => $request->patient_phone,
            'notes'         => $request->notes,
            'status'        => 'pending',
        ]);

        try {

            $jsonPath = storage_path('app/google/simon.json');

            \Log::info('Google Debug', [
                'json_exists'    => file_exists($jsonPath),
                'json_path'      => $jsonPath,
                'spreadsheet_id' => '1mhjX8IVFsyckLmxbEoRBtO-JJ5g9tMrvoIL9NPug4fY',
            ]);

            $client = new Client();
            $client->setAuthConfig($jsonPath);
            $client->setScopes([
                Sheets::SPREADSHEETS,
            ]);

            $service = new Sheets($client);

            $values = [
                [
                    $appointment->id,
                    $appointment->patient_name,
                    $appointment->patient_email,
                    $appointment->country_code,
                    $appointment->country,
                    $appointment->patient_phone,
                    $appointment->notes,
                    $appointment->created_at->format('Y-m-d H:i:s'),
                    $appointment->status,
                ],
            ];

            $body = new ValueRange([
                'values' => $values,
            ]);

            $service->spreadsheets_values->append(
                '1mhjX8IVFsyckLmxbEoRBtO-JJ5g9tMrvoIL9NPug4fY',
                'Sheet1!A:H',
                $body,
                [
                    'valueInputOption' => 'USER_ENTERED',
                ]
            );

            \Log::info('Google Sheet Success');

        } catch (\Exception $e) {

            \Log::error('Google Sheet Error', [
                'message' => $e->getMessage(),
                'code'    => $e->getCode(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Thank you! Your enquiry has been submitted successfully. We will contact you shortly.'
        );
    }

    public function index()
    {
        $appointments = Appointment::with('service')
            ->latest()
            ->get();

        return view(
            'admin.appointments.index',
            compact('appointments')
        );
    }

    public function changeStatus($id, $status)
    {
        $appointment = Appointment::findOrFail($id);

        $appointment->status = $status;
        $appointment->save();

        try {

            $client = new Client();
            $client->setAuthConfig(storage_path('app/google/simon.json'));
            $client->setScopes([Sheets::SPREADSHEETS]);

            $service = new Sheets($client);

            $spreadsheetId = "1mhjX8IVFsyckLmxbEoRBtO-JJ5g9tMrvoIL9NPug4fY";

            // Read all rows
            $response = $service->spreadsheets_values->get($spreadsheetId, 'Sheet1!A:H');

            $rows = $response->getValues();

            foreach ($rows as $index => $row) {

                // Column A = Appointment ID
                if (isset($row[0]) && $row[0] == $appointment->id) {

                    // Column H = Status
                    $range = 'Sheet1!i' . ($index + 1);

                    $body = new ValueRange([
                        'values' => [
                            [$appointment->status],
                        ],
                    ]);

                    $service->spreadsheets_values->update(
                        $spreadsheetId,
                        $range,
                        $body,
                        [
                            'valueInputOption' => 'RAW',
                        ]
                    );

                    break;
                }
            }

        } catch (\Exception $e) {
            \Log::error('Google Sheet Status Update Error: ' . $e->getMessage());
        }

        return redirect()->back()->with(
            'success',
            'Appointment status updated successfully.'
        );
    }

    public function getSlots(Request $request)
    {
        $date     = $request->date;
        $timezone = $request->timezone ?: 'Asia/Kolkata';

        if (! $date) {
            return response()->json([]);
        }

        try {

            $businessTimezone = 'Asia/Kolkata';

            // Current time in user's timezone
            $userNow = Carbon::now($timezone);

            // Selected date in business timezone
            $businessDate = Carbon::parse($date, $timezone)
                ->setTimezone($businessTimezone);

            $dayName = $businessDate->format('l');

            $businessHour = BusinessHour::where('day_name', $dayName)
                ->where('status', 1)
                ->first();

            if (! $businessHour) {
                return response()->json([]);
            }

            $start = Carbon::parse(
                $businessDate->format('Y-m-d') . ' ' . $businessHour->start_time,
                $businessTimezone
            );

            $end = Carbon::parse(
                $businessDate->format('Y-m-d') . ' ' . $businessHour->end_time,
                $businessTimezone
            );

            $slots = [];

            while ($start < $end) {

                $slotIndia = $start->copy();

                // Convert to user's timezone
                $slotUser = $slotIndia->copy()->setTimezone($timezone);

                // Skip past slots
                if ($slotUser->lessThanOrEqualTo($userNow)) {
                    $start->addMinutes(30);
                    continue;
                }

                // Check booking in business timezone
                $isBooked = Appointment::whereDate(
                    'appointment_date',
                    $slotIndia->format('Y-m-d')
                )
                    ->whereTime(
                        'appointment_time',
                        $slotIndia->format('H:i:s')
                    )
                    ->whereNotIn('status', ['cancelled'])
                    ->exists();

                if (! $isBooked) {

                    $slots[] = [
                        // Save India time in DB
                        'value' => $slotIndia->format('H:i:s'),

                        // Show user local time
                        'text'  => $slotUser->format('h:i A'),
                    ];
                }

                $start->addMinutes(30);
            }

            return response()->json($slots);

        } catch (\Exception $e) {

            \Log::error($e->getMessage());

            return response()->json([]);
        }
    }
}
