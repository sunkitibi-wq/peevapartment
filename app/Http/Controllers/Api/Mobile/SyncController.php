<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function pull(Request $request)
    {
        $request->validate([
            'last_pulled_at' => 'required|numeric',
            'schema_version' => 'nullable|integer',
            'migration' => 'nullable|array',
        ]);

        $timestamp = now()->timestamp;
        $lastPulledAt = $request->last_pulled_at;

        $changes = [];

        // Collect changes for each synced table since lastPulledAt
        $tables = [
            'bookings' => \App\Models\Booking::class,
            'housekeeping_tasks' => \App\Models\HousekeepingTask::class,
            'maintenance_requests' => \App\Models\MaintenanceRequest::class,
            'digital_keys' => \App\Models\DigitalKey::class,
            'push_notifications' => \App\Models\PushNotification::class,
        ];

        foreach ($tables as $key => $modelClass) {
            $records = $modelClass::where('updated_at', '>=', date('Y-m-d H:i:s', $lastPulledAt / 1000))
                ->get();

            $created = [];
            $updated = [];
            $deleted = [];

            foreach ($records as $record) {
                if ($record->deleted_at) {
                    $deleted[] = ['id' => $record->id];
                } elseif ($record->created_at?->timestamp > $lastPulledAt / 1000) {
                    $created[] = $record->toArray();
                } else {
                    $updated[] = $record->toArray();
                }
            }

            if ($created || $updated || $deleted) {
                $changes[$key] = [
                    'created' => $created,
                    'updated' => $updated,
                    'deleted' => $deleted,
                ];
            }
        }

        return response()->json([
            'changes' => $changes,
            'timestamp' => $timestamp,
        ]);
    }

    public function push(Request $request)
    {
        $request->validate([
            'changes' => 'required|array',
            'last_pulled_at' => 'required|numeric',
        ]);

        $changes = $request->changes;

        // Process creates
        foreach (($changes['created'] ?? []) as $table => $rows) {
            $modelClass = $this->getModelForTable($table);
            if ($modelClass) {
                foreach ($rows as $row) {
                    $modelClass::create($row);
                }
            }
        }

        // Process updates
        foreach (($changes['updated'] ?? []) as $table => $rows) {
            $modelClass = $this->getModelForTable($table);
            if ($modelClass) {
                foreach ($rows as $row) {
                    $modelClass::where('id', $row['id'])->update($row);
                }
            }
        }

        // Process deletes
        foreach (($changes['deleted'] ?? []) as $table => $rows) {
            $modelClass = $this->getModelForTable($table);
            if ($modelClass) {
                foreach ($rows as $row) {
                    $modelClass::where('id', $row['id'])->delete();
                }
            }
        }

        return response()->json(['message' => 'Sync successful']);
    }

    private function getModelForTable(string $table): ?string
    {
        return match ($table) {
            'bookings' => \App\Models\Booking::class,
            'housekeeping_tasks' => \App\Models\HousekeepingTask::class,
            'maintenance_requests' => \App\Models\MaintenanceRequest::class,
            'digital_keys' => \App\Models\DigitalKey::class,
            'push_notifications' => \App\Models\PushNotification::class,
            default => null,
        };
    }
}
