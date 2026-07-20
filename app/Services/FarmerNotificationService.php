<?php

namespace App\Services;

use App\Mail\DuplicateDetectedMail;
use App\Mail\GeneralNotificationMail;
use App\Mail\InterventionAddedMail;
use App\Mail\MasterListSyncedMail;
use App\Models\Farmer;
use App\Models\FarmerNotification;
use App\Models\Intervention;
use App\Models\MasterList;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Log;

class FarmerNotificationService
{
    // ── Send in-system + email to one user ───────────
    public function sendToUser(
        int        $userId,
        string     $title,
        string     $message,
        string     $type     = 'general',
        ?string    $link     = null,
        ?Mailable  $mailable = null
    ): FarmerNotification {

        // 1. In-system notification
        $notification = FarmerNotification::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'link'    => $link,
            'is_read' => false,
        ]);

        // 2. Send email if mailable provided
        if ($mailable) {
            $user = User::find($userId);
            if ($user?->email) {
                try {
                    // Gamita ang ->queue() kung gusto nimo nga background task
                    Mail::to($user->email)->send($mailable);
                } catch (\Exception $e) {
                    Log::error('Mail failed for user ' . $userId . ': ' . $e->getMessage());
                }
            }
        }

        return $notification;
    }

    // ── Send to all admins ────────────────────────────
    public function sendToAdmins(
        string    $title,
        string    $message,
        string    $type     = 'general',
        ?string   $link     = null,
        ?Mailable $mailable = null
    ): void {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $this->sendToUser($admin->id, $title, $message, $type, $link, $mailable);
        }
    }

    // ── Send to all users ─────────────────────────────
    public function sendToAll(
        string    $title,
        string    $message,
        string    $type     = 'general',
        ?string   $link     = null,
        ?Mailable $mailable = null
    ): void {
        $users = User::all();

        foreach ($users as $user) {
            $this->sendToUser($user->id, $title, $message, $type, $link, $mailable);
        }
    }

    // ── Shortcut: Duplicate detected ──────────────────
    public function notifyDuplicate(Farmer $farmer, string $reason, string $confidence): void
    {
        $this->sendToAdmins(
            title:    '⚠ AI Duplicate Detected',
            message:  "Farmer '{$farmer->full_name}' flagged. Reason: {$reason}",
            type:     'duplicate_detected',
            link:     route('ai-duplicates.index'),
            mailable: new DuplicateDetectedMail($farmer, $reason, $confidence),
        );
    }

    // ── Shortcut: Master list synced ──────────────────
    public function notifyMasterListSynced(MasterList $masterList, int $synced, int $duplicates): void
    {
        $this->sendToAll(
            title:    '📋 Master List Synced',
            message:  "'{$masterList->file_name}' synced. {$synced} added, {$duplicates} duplicates.",
            type:     'masterlist_synced',
            link:     route('master-lists.show', $masterList),
            mailable: new MasterListSyncedMail($masterList, $synced, $duplicates),
        );
    }

    // ── Shortcut: Intervention added ──────────────────
    public function notifyInterventionAdded(Intervention $intervention): void
    {
        $this->sendToAdmins(
            title:    '🌱 Intervention Added',
            message:  "New {$intervention->type} added for " . $intervention->farmer->full_name,
            type:     'intervention_added',
            link:     route('farmers.show', $intervention->farmer),
            mailable: new InterventionAddedMail($intervention),
        );
    }

    // ── Shortcut: General (manual send) ──────────────
    public function notifyGeneral(string $title, string $message, string $sendTo = 'all', ?int $userId = null): void
    {
        $mailable = new GeneralNotificationMail($title, $message);

        match($sendTo) {
            'admins'   => $this->sendToAdmins($title, $message, 'general', null, $mailable),
            'specific' => $userId ? $this->sendToUser($userId, $title, $message, 'general', null, $mailable) : null,
            default    => $this->sendToAll($title, $message, 'general', null, $mailable),
        };
    }

    // ── Unread count ──────────────────────────────────
    public function unreadCount(int $userId): int
    {
        return FarmerNotification::where('user_id', $userId)->where('is_read', false)->count();
    }

    // ── Mark one as read ──────────────────────────────
    public function markAsRead(FarmerNotification $notification): void
    {
        $notification->update(['is_read' => true, 'read_at' => now()]);
    }

    // ── Mark all as read ──────────────────────────────
    public function markAllAsRead(int $userId): void
    {
        FarmerNotification::where('user_id', $userId)->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }
}
