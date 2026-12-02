<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $read = (string) $request->query('read', '');
        $reply = (string) $request->query('reply', '');

        $messages = ContactMessage::query()
            ->withCount('replies')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhere('message', 'like', '%' . $q . '%');
                });
            })
            ->when($read === 'yes', function ($query) {
                $query->where('read_flag', true);
            })
            ->when($read === 'no', function ($query) {
                $query->where('read_flag', false);
            })
            ->when($reply === 'yes', function ($query) {
                $query->has('replies');
            })
            ->when($reply === 'no', function ($query) {
                $query->doesntHave('replies');
            })
            ->orderByDesc('created_at')
            ->get();

        $unreadCount = ContactMessage::where('read_flag', false)->count();
        $repliedCount = ContactMessage::has('replies')->count();

        return view('admin.messages.index', compact('messages', 'unreadCount', 'repliedCount'));
    }

    public function show(ContactMessage $message)
    {
        if (!$message->read_flag) {
            $message->update(['read_flag' => true]);
        }

        $message->load('replies');

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:180',
            'body' => 'required|string|min:2|max:10000',
        ]);

        try {
            Mail::raw($data['body'], function ($mail) use ($message, $data) {
                $mail->to($message->email, $message->name)
                    ->replyTo('contact@quisolideo.com', 'Éditions Qui Soli Deo')
                    ->bcc('contact@quisolideo.com')
                    ->subject($data['subject']);
            });
        } catch (\Throwable $e) {
            Log::error('Réponse admin impossible pour le message #' . $message->id . ' : ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', "La réponse n'a pas pu être envoyée. Vérifiez la configuration email puis réessayez.");
        }

        $message->replies()->create([
            'subject' => $data['subject'],
            'body' => $data['body'],
            'to_email' => $message->email,
            'sent_by' => session('admin_name') ?: 'Admin Entreprenariat',
            'sent_at' => now(),
        ]);

        $message->update(['read_flag' => true]);

        return back()->with('success', 'Réponse envoyée à ' . $message->email . '.');
    }

    public function toggleRead(ContactMessage $message)
    {
        $message->update(['read_flag' => !$message->read_flag]);

        return back()->with(
            'success',
            $message->read_flag ? 'Message marqué comme lu.' : 'Message marqué comme non lu.'
        );
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message supprimé.');
    }
}
