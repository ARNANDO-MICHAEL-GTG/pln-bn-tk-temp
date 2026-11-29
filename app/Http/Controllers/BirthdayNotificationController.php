<?php

namespace App\Http\Controllers;

use App\Models\employeeModel;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class BirthdayNotificationController extends Controller
{
    public function index(): JsonResponse
    {
        $today = Carbon::today();

        $birthdays = employeeModel::whereNotNull('tanggal_lahir')
            ->get(['nama', 'tanggal_lahir'])
            ->filter(function ($employee) use ($today) {
                $birthday = Carbon::parse($employee->tanggal_lahir);

                return $birthday->month === $today->month
                    && $birthday->day === $today->day;
            })
            ->values()
            ->map(function ($employee) {
                return [
                    'nama' => $employee->nama,
                    'tanggal_lahir' => Carbon::parse(
                        $employee->tanggal_lahir
                    )->format('d-m-Y'),
                ];
            });

        return response()->json([
            'birthdays' => $birthdays,
            'birthday_count' => $birthdays->count(),
        ]);
    }
}
