<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminOrganizationController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_organizations'  => Organization::count(),
            'active_organizations' => Organization::where('is_blocked', false)->count(),
            'blocked_organizations'=> Organization::where('is_blocked', true)->count(),
            'pending_requests'     => OrganizationRequest::where('status', 'pending')->count(),
            'total_users'          => User::where('role', '!=', 'super_admin')->count(),
            'francophone_count'    => Organization::where('subsystem', 'francophone')->count(),
            'anglophone_count'     => Organization::where('subsystem', 'anglophone')->count(),
        ];

        $pendingRequests = OrganizationRequest::where('status', 'pending')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentOrganizations = Organization::orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingRequests', 'recentOrganizations'));
    }

    public function index(Request $request)
    {
        $query = Organization::withCount('users')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('subsystem')) {
            $query->where('subsystem', $request->subsystem);
        }

        if ($request->filled('sector')) {
            $query->where('sector', $request->sector);
        }

        if ($request->filled('status')) {
            $query->where('is_blocked', $request->status === 'blocked');
        }

        $organizations = $query->paginate(15);

        return view('admin.organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('admin.organizations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'code'      => ['required', 'string', 'max:255', 'unique:organizations,code'],
            'subsystem' => ['required', 'in:francophone,anglophone'],
            'sector'    => ['required', 'in:primaire,secondaire,les_deux'],
        ]);

        $organization = Organization::create($data);

        // Générer automatiquement un compte Admin Organisation
        $adminLogin = strtolower(Str::slug($data['code'])) . '_admin';
        $adminPassword = Str::random(10);

        $admin = User::create([
            'name'               => 'Admin ' . $data['name'],
            'login'              => $adminLogin,
            'email'              => strtolower(Str::slug($data['code'])) . '@' . strtolower(Str::slug($data['code'])) . '.local',
            'password'           => bcrypt($adminPassword),
            'establishment_code' => $data['code'],
            'organization_id'    => $organization->id,
            'role'               => 'org_admin',
            'is_blocked'         => false,
        ]);

        return redirect()->route('admin.organizations.index')
            ->with('status', "Établissement créé. Admin généré — Login : {$admin->login} | Mot de passe : {$adminPassword}");
    }

    public function toggleBlock(Organization $organization)
    {
        $organization->is_blocked = ! $organization->is_blocked;
        $organization->save();

        $label = $organization->is_blocked ? 'bloqué' : 'débloqué';

        return back()->with('status', "L'établissement « {$organization->name} » a été {$label}.");
    }

    public function destroy(Organization $organization)
    {
        $name = $organization->name;
        $organization->delete();

        return redirect()->route('admin.organizations.index')
            ->with('status', "L'établissement « {$name} » a été supprimé.");
    }

    public function users(Organization $organization)
    {
        $users = $organization->users()->orderBy('name')->get();

        return view('admin.organizations.users', compact('organization', 'users'));
    }

    public function createUser(Organization $organization)
    {
        return view('admin.organizations.users-create', compact('organization'));
    }

    public function storeUser(Request $request, Organization $organization)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'login'                 => ['required', 'string', 'max:255', 'unique:users,login'],
            'email'                 => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'               => $data['name'],
            'login'              => $data['login'],
            'email'              => $data['email'],
            'password'           => bcrypt($data['password']),
            'establishment_code' => $organization->code,
            'organization_id'    => $organization->id,
            'role'               => 'user',
            'is_blocked'         => false,
        ]);

        return redirect()->route('admin.organizations.users', $organization)
            ->with('status', 'Utilisateur créé avec succès.');
    }

    public function toggleUserBlock(Organization $organization, User $user)
    {
        if ($user->organization_id !== $organization->id) {
            abort(404);
        }

        if ($user->role === 'super_admin') {
            abort(403, 'Impossible de bloquer un super administrateur.');
        }

        $user->is_blocked = ! $user->is_blocked;
        $user->save();

        $label = $user->is_blocked ? 'bloqué' : 'débloqué';

        return back()->with('status', "L'utilisateur « {$user->name} » a été {$label}.");
    }
}
