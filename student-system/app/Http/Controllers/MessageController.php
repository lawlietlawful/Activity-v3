<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // ── ANNOUNCEMENTS ─────────────────────────────────────────

    /**
     * List all announcements (both roles).
     */
    public function announcements()
    {
        $announcements = Announcement::with('creator:id,name')
            ->latest()
            ->take(20)
            ->get()
            ->map(fn($a) => [
                'id'         => $a->id,
                'title'      => $a->title,
                'message'    => $a->message,
                'priority'   => $a->priority,
                'creator'    => $a->creator->name ?? 'Admin',
                'created_at' => $a->created_at->diffForHumans(),
                'raw_date'   => $a->created_at->format('M d, Y g:i A'),
            ]);

        return response()->json($announcements);
    }

    /**
     * Create an announcement (admin only).
     */
    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'message'  => 'required|string|max:1000',
            'priority' => 'in:normal,important',
        ]);

        Announcement::create([
            'title'      => $request->title,
            'message'    => $request->message,
            'priority'   => $request->priority ?? 'normal',
            'created_by' => Auth::id(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete an announcement (admin only).
     */
    public function destroyAnnouncement($id)
    {
        Announcement::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    // ── DIRECT MESSAGES ───────────────────────────────────────

    /**
     * List conversations for the current user.
     */
    public function conversations()
    {
        $userId = Auth::id();
        $user   = Auth::user();

        // Get all users this person has exchanged messages with
        $partnerIds = Message::where('sender_id', $userId)
            ->pluck('receiver_id')
            ->merge(
                Message::where('receiver_id', $userId)->pluck('sender_id')
            )
            ->unique()
            ->values();

        // For admin: also show all student users (even those without messages yet)
        if ($user->isAdmin()) {
            $studentUserIds = User::where('role', 'student')->pluck('id');
            $partnerIds = $partnerIds->merge($studentUserIds)->unique()->values();
        }

        $conversations = [];
        foreach ($partnerIds as $partnerId) {
            $partner = User::select('id', 'name', 'username', 'role', 'profile_photo_path', 'student_id')
                ->find($partnerId);
            if (!$partner) continue;

            // Get last message
            $lastMessage = Message::where(function ($q) use ($userId, $partnerId) {
                    $q->where('sender_id', $userId)->where('receiver_id', $partnerId);
                })
                ->orWhere(function ($q) use ($userId, $partnerId) {
                    $q->where('sender_id', $partnerId)->where('receiver_id', $userId);
                })
                ->latest()
                ->first();

            // Count unread
            $unread = Message::where('sender_id', $partnerId)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->count();

            // Get student initials for avatar
            $initials = strtoupper(substr($partner->name, 0, 2));
            if ($partner->student_id) {
                $student = \App\Models\Student::where('student_id', $partner->student_id)->first();
                if ($student) {
                    $initials = strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1));
                }
            }

            $conversations[] = [
                'user_id'    => $partner->id,
                'name'       => $partner->name,
                'username'   => $partner->username,
                'role'       => $partner->role,
                'photo'      => $partner->profile_photo_path ? asset($partner->profile_photo_path) : null,
                'initials'   => $initials,
                'last_msg'   => $lastMessage?->message ?? null,
                'last_time'  => $lastMessage?->created_at?->diffForHumans() ?? null,
                'unread'     => $unread,
            ];
        }

        // Sort: unread first, then by most recent message
        usort($conversations, function ($a, $b) {
            if ($a['unread'] !== $b['unread']) return $b['unread'] - $a['unread'];
            return 0;
        });

        return response()->json($conversations);
    }

    /**
     * Get messages with a specific user.
     */
    public function messages($userId)
    {
        $myId = Auth::id();

        // Mark incoming messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $myId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = Message::where(function ($q) use ($myId, $userId) {
                $q->where('sender_id', $myId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($myId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $myId);
            })
            ->orderBy('created_at', 'asc')
            ->take(50)
            ->get()
            ->map(fn($m) => [
                'id'        => $m->id,
                'sender_id' => $m->sender_id,
                'message'   => $m->message,
                'is_mine'   => $m->sender_id === $myId,
                'time'      => $m->created_at->format('g:i A'),
                'date'      => $m->created_at->format('M d'),
            ]);

        return response()->json($messages);
    }

    /**
     * Send a message.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message'     => 'required|string|max:1000',
        ]);

        $msg = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'id'        => $msg->id,
                'sender_id' => $msg->sender_id,
                'message'   => $msg->message,
                'is_mine'   => true,
                'time'      => $msg->created_at->format('g:i A'),
                'date'      => $msg->created_at->format('M d'),
            ],
        ]);
    }

    /**
     * Get total unread message count.
     */
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $announcementCount = Announcement::count();

        return response()->json([
            'messages'      => $count,
            'announcements' => $announcementCount,
        ]);
    }
}
