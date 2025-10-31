<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Events\NewComplaintCreated;
use App\Events\ComplaintStatusUpdated;

class ComplaintController extends Controller
{
    //
    public function store(Request $request)
{
    $request->validate([
        'order_id' => 'nullable|exists:orders,id',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|max:1000',
    ]);

    $complaint = Complaint::create([
        'user_id' => auth()->id(),
        'order_id' => $request->order_id,
        'complaint_date' => now(),
        'subject' => $request->subject,
        'message' => $request->message,
        'status' => 'en attente',
    ]);

    // Charger les relations pour la notification
    $complaint->load(['user', 'order']);

    // Envoyer des notifications aux administrateurs et gérants
    $this->notifyAdminsAndGerants($complaint);

    // Émettre un événement WebSocket pour mise à jour en temps réel (ne pas faire échouer si le broadcasting échoue)
    try {
        event(new NewComplaintCreated($complaint));
    } catch (\Exception $e) {
        \Log::warning('Erreur broadcasting NewComplaintCreated:', ['error' => $e->getMessage()]);
    }

    return response()->json([
        'message' => 'Réclamation envoyée avec succès',
        'complaint' => $complaint
    ], 201);
}

public function userComplaints()
{
    $complaints = Complaint::where('user_id', auth()->id())
        ->with(['order'])
        ->orderBy('created_at', 'desc')
        ->get();
    return response()->json($complaints);
}

/**
 * Notifier les administrateurs et gérants d'une nouvelle réclamation
 */
private function notifyAdminsAndGerants($complaint)
{
    // Récupérer tous les administrateurs et gérants
    $adminsAndGerants = \App\Models\User::whereIn('role', ['admin', 'gerant'])->get();

    foreach ($adminsAndGerants as $user) {
        // Créer une notification en base de données
        \App\Models\Notification::create([
            'user_id' => $user->id,
            'type' => 'new_complaint',
            'title' => 'Nouvelle réclamation reçue',
            'message' => "Une nouvelle réclamation a été déposée par {$complaint->user->name}: {$complaint->subject}",
            'data' => json_encode([
                'complaint_id' => $complaint->id,
                'user_name' => $complaint->user->name,
                'subject' => $complaint->subject,
                'created_at' => $complaint->created_at
            ]),
            'read_at' => null
        ]);
    }
}

/**
 * Récupérer toutes les réclamations (pour admin/gérant)
 */
public function getAllComplaints()
{
    $complaints = Complaint::with(['user', 'order'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'complaints' => $complaints,
        'total' => $complaints->count(),
        'pending' => $complaints->where('status', 'en attente')->count()
    ]);
}

/**
 * Marquer une réclamation comme traitée
 */
public function resolveComplaint(Request $request, $id)
{
    $complaint = Complaint::findOrFail($id);

    $request->validate([
        'response' => 'required|string|max:1000'
    ]);

    $complaint->update([
        'status' => 'traitée',
        'response' => $request->response
    ]);

    // Notifier l'utilisateur de la réponse
    \App\Models\Notification::create([
        'user_id' => $complaint->user_id,
        'type' => 'complaint_resolved',
        'title' => 'Réclamation traitée',
        'message' => "Votre réclamation '{$complaint->subject}' a été traitée",
        'data' => json_encode([
            'complaint_id' => $complaint->id,
            'response' => $request->response
        ]),
        'read_at' => null
    ]);

    // Émettre un événement WebSocket pour mise à jour en temps réel (ne pas faire échouer si le broadcasting échoue)
    try {
        event(new ComplaintStatusUpdated($complaint));
    } catch (\Exception $e) {
        \Log::warning('Erreur broadcasting ComplaintStatusUpdated:', ['error' => $e->getMessage()]);
    }

    return response()->json([
        'message' => 'Réclamation traitée avec succès',
        'complaint' => $complaint
    ]);
}

}
