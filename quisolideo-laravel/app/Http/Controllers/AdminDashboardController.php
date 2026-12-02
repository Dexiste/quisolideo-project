<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Partner;
use App\Models\Training;
use App\Models\TrainingRegistration;

class AdminDashboardController extends Controller
{
    public function entreprenariat()
    {
        $kpis = [
            'trainings' => Training::count(),
            'partners' => Partner::count(),
            'messages_total' => ContactMessage::count(),
            'messages_unread' => ContactMessage::where('read_flag', false)->count(),
            'registrations_total' => TrainingRegistration::count(),
            'registrations_today' => TrainingRegistration::whereDate('created_at', now()->toDateString())->count(),
            'messages_today' => ContactMessage::whereDate('created_at', now()->toDateString())->count(),
        ];

        $recentMessages = ContactMessage::withCount('replies')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentRegistrations = TrainingRegistration::with('training')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $start = now()->subDays(6)->startOfDay();

        $messagesByDay = ContactMessage::where('created_at', '>=', $start)
            ->get()
            ->groupBy(fn ($message) => $message->created_at->format('Y-m-d'))
            ->map->count();

        $registrationsByDay = TrainingRegistration::where('created_at', '>=', $start)
            ->get()
            ->groupBy(fn ($registration) => $registration->created_at->format('Y-m-d'))
            ->map->count();

        $dayLabels = ['dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.'];

        $chart = collect(range(6, 0))->map(function ($daysAgo) use ($messagesByDay, $registrationsByDay, $dayLabels) {
            $day = now()->subDays($daysAgo);

            return [
                'label' => $dayLabels[(int) $day->dayOfWeek],
                'short' => $day->format('d/m'),
                'messages' => (int) ($messagesByDay[$day->format('Y-m-d')] ?? 0),
                'registrations' => (int) ($registrationsByDay[$day->format('Y-m-d')] ?? 0),
            ];
        });

        $chartMax = max(1, (int) $chart->max(fn ($item) => max($item['messages'], $item['registrations'])));

        return view('admin.dashboard_entreprenariat', compact(
            'kpis',
            'recentMessages',
            'recentRegistrations',
            'chart',
            'chartMax'
        ));
    }
}
