<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Employee;
use App\Models\Complaint;
use App\Models\User;
use App\Models\MenuItem;
use App\Events\ComplaintStatusUpdated;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class GerantController extends Controller
{
    /**
     * Supervision des commandes en temps réel
     */
    public function superviseOrders(Request $request)
    {
        $status = $request->query('status');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Order::with(['user', 'items.menuItem']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->where('created_at', '>=', Carbon::parse($dateFrom));
        }

        if ($dateTo) {
            $query->where('created_at', '<=', Carbon::parse($dateTo));
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // Statistiques rapides
        $stats = [
            'total_orders' => $orders->count(),
            'en_preparation' => $orders->where('status', 'en préparation')->count(),
            'livre' => $orders->where('status', 'livré')->count(),
            'annule' => $orders->where('status', 'annulé')->count(),
            'total_revenue' => $orders->where('payment_status', 'success')->sum('total_amount'),
        ];

        return response()->json([
            'orders' => $orders,
            'stats' => $stats
        ]);
    }

    /**
     * Gestion des employés - Créer un employé
     */
    public function createEmployee(Request $request)
    {
        // Validation personnalisée avec messages d'erreur clairs
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|string|min:8|same:password',
            'role' => 'required|string|in:employee,gerant',
            'phone' => 'nullable|string'
        ], [
            'name.required' => 'Le nom est obligatoire',
            'email.required' => 'L\'adresse email est obligatoire',
            'email.email' => 'L\'adresse email n\'est pas valide',
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre utilisateur',
            'password.required' => 'Le mot de passe est obligatoire',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password_confirmation.required' => 'La confirmation du mot de passe est obligatoire',
            'password_confirmation.same' => 'La confirmation du mot de passe ne correspond pas',
            'role.required' => 'Le rôle est obligatoire',
            'role.in' => 'Le rôle doit être "employee" ou "gerant"',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        // Générer un code de parrainage basé sur le rôle
        $referralPrefix = $validated['role'] === 'gerant' ? 'GER' : 'EMP';
        $referralCode = $referralPrefix . strtoupper(substr(md5($validated['email']), 0, 6));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            'loyalty_points' => 0,
            'referral_code' => $referralCode,
            'email_verified_at' => now()
        ]);

        $roleLabel = $validated['role'] === 'gerant' ? 'Gérant' : 'Employé';

        return response()->json([
            'success' => true,
            'message' => $roleLabel . ' créé avec succès',
            'employee' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'created_at' => $user->created_at
            ]
        ], 201);
    }

    /**
     * Gestion des employés - Liste des employés
     */
    public function listEmployees()
    {
        $employees = User::whereIn('role', ['employee', 'gerant'])
            ->get(['id', 'name', 'email', 'phone', 'role', 'created_at']);

        return response()->json([
            'employees' => $employees
        ]);
    }

    /**
     * Gestion des employés - Désactiver/Activer un employé
     */
    public function toggleEmployeeStatus($id)
    {
        $employee = User::role('employee')->findOrFail($id);

        // Simuler activation/désactivation avec un champ status
        $currentStatus = $employee->email_verified_at ? 'active' : 'inactive';
        $newStatus = $currentStatus === 'active' ? null : now();

        $employee->update(['email_verified_at' => $newStatus]);

        return response()->json([
            'message' => 'Statut de l\'employé mis à jour',
            'status' => $newStatus ? 'active' : 'inactive'
        ]);
    }

    /**
     * Gestion des réclamations - Liste avec filtres
     */
    public function manageComplaints(Request $request)
    {
        $status = $request->query('status');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Complaint::with(['user', 'order']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->where('complaint_date', '>=', Carbon::parse($dateFrom));
        }

        if ($dateTo) {
            $query->where('complaint_date', '<=', Carbon::parse($dateTo));
        }

        $complaints = $query->orderBy('complaint_date', 'desc')->get();

        // Statistiques des réclamations
        $stats = [
            'total' => $complaints->count(),
            'en_attente' => $complaints->where('status', 'en attente')->count(),
            'traitee' => $complaints->where('status', 'traitée')->count(),
            'rejetee' => $complaints->where('status', 'rejetée')->count(),
        ];

        return response()->json([
            'complaints' => $complaints,
            'stats' => $stats
        ]);
    }

    /**
     * Gestion des réclamations - Répondre à une réclamation
     */
    public function respondToComplaint(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|string',
            'status' => 'required|in:en attente,traitée,rejetée'
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'response' => $request->response,
            'status' => $request->status
        ]);

        // Émettre un événement WebSocket pour mise à jour en temps réel
        // Émettre l'événement de mise à jour de la réclamation (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new ComplaintStatusUpdated($complaint));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting ComplaintStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Réponse enregistrée avec succès',
            'complaint' => $complaint
        ]);
    }

    /**
     * Statistiques générales du restaurant
     */
    public function generalStats(Request $request)
    {
        $period = $request->query('period', 'month'); // day, week, month

        switch ($period) {
            case 'day':
                $from = Carbon::now()->startOfDay();
                break;
            case 'week':
                $from = Carbon::now()->startOfWeek();
                break;
            case 'month':
            default:
                $from = Carbon::now()->startOfMonth();
                break;
        }

        $orders = Order::where('created_at', '>=', $from);
        $complaints = Complaint::where('complaint_date', '>=', $from);

        $stats = [
            'period' => $period,
            'from' => $from->toISOString(),
            'orders' => [
                'total' => $orders->count(),
                'revenue' => $orders->where('payment_status', 'success')->sum('total_amount'),
                'average_order_value' => $orders->where('payment_status', 'success')->avg('total_amount'),
                'by_status' => $orders->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
            ],
            'complaints' => [
                'total' => $complaints->count(),
                'by_status' => $complaints->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
            ],
            'loyalty_program' => [
                'total_points_distributed' => User::sum('loyalty_points'),
                'active_users' => User::where('loyalty_points', '>', 0)->count()
            ]
        ];

        return response()->json($stats);
    }
}
