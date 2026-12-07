<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\SalesRep;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        if (SalesRep::count() === 0) {
            SalesRep::insert([
                ['name' => 'Aiman', 'role' => 'Senior Sales', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Priya', 'role' => 'Account Executive', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        $reps = SalesRep::orderBy('name')->get();
        $query = Lead::with('activities')->latest();

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('phone', 'like', "%{$term}%")
                  ->orWhere('company_or_interest', 'like', "%{$term}%");
            });
        }

        if ($request->filled('rep') && $request->rep !== 'All') {
            $query->where('assigned_to', $request->rep);
        }

        if ($request->boolean('overdue')) {
            $query->whereNotIn('stage', ['Won', 'Lost'])
                  ->whereDate('next_followup', '<=', now()->toDateString());
        }

        $leads = $query->get();
        $allLeads = Lead::all();

        $stats = [
            'pipeline_value' => $allLeads->whereNotIn('stage', ['Won', 'Lost'])->sum('deal_value'),
            'won_value' => $allLeads->where('stage', 'Won')->sum('deal_value'),
            'due_today' => $allLeads->whereNotIn('stage', ['Won', 'Lost'])
                                    ->filter(fn ($l) => $l->next_followup && $l->next_followup->lte(now()->startOfDay()))
                                    ->count(),
            'win_rate' => $allLeads->count() > 0
                ? round(($allLeads->where('stage', 'Won')->count() / $allLeads->count()) * 100)
                : 0,
        ];

        return view('crm.dashboard', compact('leads', 'stats', 'reps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'company_or_interest' => 'required|string|max:200',
            'source' => 'required|string|max:50',
            'deal_value' => 'nullable|numeric|min:0',
            'assigned_to' => 'nullable|string|max:50',
            'next_followup' => 'nullable|date',
        ]);

        // Auto round-robin assignment across active database reps
        if (empty($data['assigned_to']) || $data['assigned_to'] === 'Auto') {
            $reps = SalesRep::orderBy('id')->pluck('name')->toArray();
            $data['assigned_to'] = count($reps) > 0
                ? $reps[Lead::count() % count($reps)]
                : 'Unassigned';
        }

        $data['deal_value'] = $data['deal_value'] ?? 0;
        $data['stage'] = 'New';
        $data['next_followup'] = $data['next_followup'] ?? now()->toDateString();

        $lead = Lead::create($data);
        $lead->activities()->create([
            'type' => 'created',
            'description' => "Lead added via {$lead->source} (Est. RM " . number_format($lead->deal_value, 2) . ") — assigned to {$lead->assigned_to}.",
        ]);

        if ($request->boolean('from_public')) {
            return redirect('/enquire')->with('success', 'Thank you! Our specialist will WhatsApp you shortly.');
        }

        return redirect('/')->with('success', "Added {$lead->name} to New Leads.");
    }

    public function updateStage(Request $request, Lead $lead)
    {
        $request->validate(['stage' => 'required|in:New,Contacted,Quoted,Won,Lost']);
        $old = $lead->stage;
        $lead->update([
            'stage' => $request->stage,
            'last_contacted_at' => now(),
        ]);

        if ($old !== $request->stage) {
            $lead->activities()->create([
                'type' => 'status',
                'description' => "Moved pipeline stage from {$old} → {$request->stage}.",
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', "{$lead->name} moved to {$request->stage}.");
    }

    public function addNote(Request $request, Lead $lead)
    {
        $request->validate([
            'description' => 'required|string|max:500',
            'type' => 'nullable|string|max:30',
            'next_followup' => 'nullable|date',
        ]);

        $lead->activities()->create([
            'type' => $request->input('type', 'note'),
            'description' => $request->description,
        ]);

        $updates = ['last_contacted_at' => now()];
        if ($request->filled('next_followup')) {
            $updates['next_followup'] = $request->next_followup;
        }
        $lead->update($updates);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Activity logged.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return redirect('/')->with('success', 'Lead removed from pipeline.');
    }

    public function enquire()
    {
        return view('crm.enquire');
    }

    public function storeRep(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60|unique:sales_reps,name',
            'role' => 'nullable|string|max:80',
        ]);
        $data['role'] = $data['role'] ?: 'Sales Executive';
        SalesRep::create($data);

        return back()->with('success', "Added {$data['name']} to the sales team.");
    }

    public function destroyRep(SalesRep $rep)
    {
        $rep->delete();
        return back()->with('success', "Removed {$rep->name} from active reps.");
    }
}