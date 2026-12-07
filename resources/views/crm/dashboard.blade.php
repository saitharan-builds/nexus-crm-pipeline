<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NexusCRM — SME Sales Pipeline & WhatsApp Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-30 border-b border-slate-800 bg-slate-950/90 backdrop-blur-md px-6 py-4">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-950">
                    N
                </div>
                <div>
                    <h1 class="font-bold text-lg tracking-tight leading-none">Nexus<span class="text-indigo-400">CRM</span></h1>
                    <p class="text-[11px] text-slate-400 mt-0.5">SME Revenue & WhatsApp Pipeline</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <button onclick="document.getElementById('team-modal').classList.remove('hidden')"
                    class="text-xs font-medium text-slate-300 hover:text-indigo-400 bg-slate-900 border border-slate-700 px-3.5 py-2 rounded-xl transition">
                    👥 Team ({{ $reps->count() }})
                </button>
                <a href="/enquire" target="_blank"
                    class="text-xs font-medium text-slate-300 hover:text-indigo-400 bg-slate-900 border border-slate-700 px-3.5 py-2 rounded-xl transition">
                    ↗ Live Enquiry Widget
                </a>
                <button onclick="openNewLeadModal()"
                    class="text-xs font-semibold bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-xl transition shadow-lg shadow-indigo-950/60">
                    + New Lead
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-6 space-y-6">

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-xs flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-400 font-bold">✕</button>
            </div>
        @endif

        <!-- Revenue & Follow-Up Radar (KPI Strip) -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Active Pipeline</p>
                <p class="text-2xl font-bold text-white mt-1">RM {{ number_format($stats['pipeline_value'], 2) }}</p>
                <p class="text-[11px] text-indigo-400 mt-1">Open deals in progress</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Closed Won</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">RM {{ number_format($stats['won_value'], 2) }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Confirmed revenue</p>
            </div>

            <a href="{{ request()->boolean('overdue') ? '/' : '/?overdue=1' }}"
                class="block bg-slate-900 border {{ request()->boolean('overdue') ? 'border-amber-500 ring-1 ring-amber-500/40' : 'border-slate-800 hover:border-amber-500/50' }} rounded-2xl p-4 transition">
                <div class="flex justify-between items-center">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Follow-Up Radar</p>
                    <span class="text-[10px] bg-amber-500/10 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-full">
                        {{ request()->boolean('overdue') ? 'Filtered' : 'Click to filter' }}
                    </span>
                </div>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $stats['due_today'] }} Leads</p>
                <p class="text-[11px] text-slate-400 mt-1">Due today or overdue</p>
            </a>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Win Rate</p>
                <p class="text-2xl font-bold text-sky-400 mt-1">{{ $stats['win_rate'] }}%</p>
                <p class="text-[11px] text-slate-400 mt-1">Overall conversion ratio</p>
            </div>
        </section>

        <!-- Search, Sales Rep Filter & View Switcher -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-wrap justify-between items-center gap-4">
            <form method="GET" action="/" class="flex flex-wrap items-center gap-3 flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search client, phone, or project..."
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2 text-xs w-full sm:w-64 focus:outline-none focus:border-indigo-500">

                <select name="rep" onchange="this.form.submit()"
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-indigo-500">
                    <option value="All" {{ request('rep') === 'All' ? 'selected' : '' }}>All Sales Reps</option>
                    @foreach($reps as $rep)
                        <option value="{{ $rep->name }}" {{ request('rep') === $rep->name ? 'selected' : '' }}>
                            Rep: {{ $rep->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 px-3.5 py-2 rounded-xl text-xs font-medium transition">
                    Search
                </button>

                @if(request()->hasAny(['search', 'rep', 'overdue']))
                    <a href="/" class="text-xs text-slate-400 hover:text-white underline">Reset</a>
                @endif
            </form>

            <!-- Kanban vs List Toggle -->
            <div class="flex items-center bg-slate-950 border border-slate-800 rounded-xl p-1 text-xs">
                <button id="btn-kanban" onclick="switchView('kanban')"
                    class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-medium transition">
                    Kanban Board
                </button>
                <button id="btn-list" onclick="switchView('list')"
                    class="px-3 py-1.5 rounded-lg text-slate-400 hover:text-white font-medium transition">
                    List Table
                </button>
            </div>
        </section>

        @php
            $stages = [
                'New' => ['label' => 'New Leads', 'accent' => 'border-sky-500/40', 'dot' => 'bg-sky-400'],
                'Contacted' => ['label' => 'Contacted', 'accent' => 'border-indigo-500/40', 'dot' => 'bg-indigo-400'],
                'Quoted' => ['label' => 'Quotation Sent', 'accent' => 'border-amber-500/40', 'dot' => 'bg-amber-400'],
                'Won' => ['label' => 'Closed Won', 'accent' => 'border-emerald-500/40', 'dot' => 'bg-emerald-400'],
                'Lost' => ['label' => 'Closed Lost', 'accent' => 'border-rose-500/40', 'dot' => 'bg-rose-400'],
            ];
        @endphp

        <!-- KANBAN PIPELINE BOARD (Drag & Drop Enabled) -->
        <section id="kanban-view" class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-5 gap-4 items-start">
            @foreach($stages as $stageKey => $meta)
                @php
                    $stageLeads = $leads->where('stage', $stageKey);
                    $stageTotal = $stageLeads->sum('deal_value');
                @endphp
                <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-3.5 min-h-[420px] flex flex-col"
                    ondragover="allowDrop(event)"
                    ondrop="dropLead(event, '{{ $stageKey }}')">

                    <div class="flex justify-between items-center pb-3 mb-3 border-b border-slate-800">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full {{ $meta['dot'] }}"></span>
                            <h2 class="font-semibold text-xs uppercase tracking-wider text-slate-200">{{ $meta['label'] }}</h2>
                            <span class="text-[11px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded-full">{{ $stageLeads->count() }}</span>
                        </div>
                    </div>

                    <div class="text-[11px] text-slate-400 mb-3 font-medium">
                        Stage Value: <span class="text-slate-200 font-semibold">RM {{ number_format($stageTotal, 2) }}</span>
                    </div>

                    <div class="space-y-3 flex-1">
                        @forelse($stageLeads as $lead)
                            @php
                                $isOverdue = !in_array($lead->stage, ['Won', 'Lost'])
                                    && $lead->next_followup
                                    && $lead->next_followup->lte(now()->startOfDay());
                            @endphp
                            <div draggable="true"
                                ondragstart="dragLead(event, {{ $lead->id }})"
                                onclick='openDrawer(@json($lead))'
                                class="cursor-pointer group bg-slate-950 hover:bg-slate-900 border {{ $isOverdue ? 'border-amber-500/60' : 'border-slate-800 hover:border-indigo-500/50' }} rounded-xl p-3.5 shadow transition">

                                <div class="flex justify-between items-start gap-2">
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-slate-800 text-slate-300">
                                        {{ $lead->source }}
                                    </span>
                                    @if($isOverdue)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-500/15 text-amber-400 animate-pulse">
                                            Follow-up Due
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-semibold text-sm text-white group-hover:text-indigo-400 transition mt-2">
                                    {{ $lead->name }}
                                </h3>
                                <p class="text-xs text-slate-400 line-clamp-2 mt-0.5">{{ $lead->company_or_interest }}</p>

                                <div class="mt-3 pt-2.5 border-t border-slate-800/80 flex justify-between items-center text-[11px]">
                                    <span class="font-bold text-emerald-400">RM {{ number_format($lead->deal_value, 2) }}</span>
                                    <span class="text-slate-400">👤 {{ $lead->assigned_to }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="border border-dashed border-slate-800 rounded-xl p-6 text-center text-xs text-slate-500">
                                Drag lead card here
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <!-- COMPACT LIST TABLE VIEW -->
        <section id="list-view" class="hidden bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-950/70 text-slate-400 uppercase text-[11px] border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-3.5">Client / Project</th>
                            <th class="px-5 py-3.5">Source</th>
                            <th class="px-5 py-3.5">Deal Value</th>
                            <th class="px-5 py-3.5">Stage</th>
                            <th class="px-5 py-3.5">Owner</th>
                            <th class="px-5 py-3.5">Next Follow-Up</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($leads as $lead)
                            <tr onclick='openDrawer(@json($lead))' class="cursor-pointer hover:bg-slate-800/50 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-white">{{ $lead->name }}</div>
                                    <div class="text-slate-400 text-[11px]">{{ $lead->company_or_interest }}</div>
                                </td>
                                <td class="px-5 py-3.5">{{ $lead->source }}</td>
                                <td class="px-5 py-3.5 font-semibold text-emerald-400">RM {{ number_format($lead->deal_value, 2) }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-200 font-medium">{{ $lead->stage }}</span>
                                </td>
                                <td class="px-5 py-3.5">{{ $lead->assigned_to }}</td>
                                <td class="px-5 py-3.5 text-slate-400">{{ $lead->next_followup ? $lead->next_followup->format('d M Y') : '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- SLIDE-OVER CUSTOMER 360° DRAWER -->
    <div id="drawer-backdrop" onclick="closeDrawer()" class="hidden fixed inset-0 z-40 bg-slate-950/75 backdrop-blur-sm"></div>
    <aside id="lead-drawer" class="fixed top-0 right-0 z-50 h-full w-full max-w-lg bg-slate-900 border-l border-slate-800 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
        <div class="p-6 border-b border-slate-800 flex justify-between items-start">
            <div>
                <span id="drawer-source" class="text-[10px] uppercase tracking-wider font-semibold bg-indigo-500/15 text-indigo-400 px-2.5 py-0.5 rounded-full"></span>
                <h2 id="drawer-name" class="text-xl font-bold text-white mt-2"></h2>
                <p id="drawer-company" class="text-xs text-slate-400 mt-0.5"></p>
            </div>
            <button onclick="closeDrawer()" class="h-8 w-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm">✕</button>
        </div>

        <div class="p-6 overflow-y-auto flex-1 space-y-6">
            <!-- Key Deal Info -->
            <div class="grid grid-cols-2 gap-3 bg-slate-950 border border-slate-800 rounded-xl p-4 text-xs">
                <div>
                    <span class="text-slate-400 block">Estimated Deal</span>
                    <span id="drawer-value" class="text-base font-bold text-emerald-400"></span>
                </div>
                <div>
                    <span class="text-slate-400 block">Phone / WhatsApp</span>
                    <span id="drawer-phone" class="text-sm font-semibold text-white"></span>
                </div>
            </div>

            <!-- Pipeline Stage Quick Switcher -->
            <form id="drawer-stage-form" method="POST" class="space-y-2">
                @csrf
                <label class="block text-xs font-semibold text-slate-300">Pipeline Stage</label>
                <div class="flex gap-2">
                    <select id="drawer-stage-select" name="stage" class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-indigo-500">
                        <option value="New">New Lead</option>
                        <option value="Contacted">Contacted</option>
                        <option value="Quoted">Quotation Sent</option>
                        <option value="Won">Closed Won</option>
                        <option value="Lost">Closed Lost</option>
                    </select>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                        Update
                    </button>
                </div>
            </form>

            <!-- 1-Click Smart WhatsApp Outreach Templates -->
            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-300">1-Click Smart WhatsApp Outreach (Auto-Logs Activity)</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <button type="button" onclick="sendWhatsAppTemplate('intro')"
                        class="bg-emerald-600/15 hover:bg-emerald-600/25 border border-emerald-500/40 text-emerald-300 text-xs font-medium py-2.5 px-3 rounded-xl transition text-left">
                        👋 Intro & Profile
                    </button>
                    <button type="button" onclick="sendWhatsAppTemplate('quote')"
                        class="bg-emerald-600/15 hover:bg-emerald-600/25 border border-emerald-500/40 text-emerald-300 text-xs font-medium py-2.5 px-3 rounded-xl transition text-left">
                        📄 Follow-Up Quote
                    </button>
                    <button type="button" onclick="sendWhatsAppTemplate('call')"
                        class="bg-emerald-600/15 hover:bg-emerald-600/25 border border-emerald-500/40 text-emerald-300 text-xs font-medium py-2.5 px-3 rounded-xl transition text-left">
                        📅 Book Demo Call
                    </button>
                </div>
            </div>

            <!-- Log Manual Note & Next Follow-Up -->
            <form id="drawer-note-form" method="POST" class="space-y-3 bg-slate-950 border border-slate-800 rounded-xl p-4">
                @csrf
                <label class="block text-xs font-semibold text-slate-300">Add Call Note / Schedule Next Follow-Up</label>
                <textarea name="description" rows="2" required placeholder="e.g. Client requested 2-phase payment milestone..."
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-indigo-500"></textarea>
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <span>Next Follow-Up:</span>
                        <input type="date" name="next_followup" class="bg-slate-800 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-slate-200">
                    </div>
                    <button type="submit" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                        Save Note
                    </button>
                </div>
            </form>

            <!-- Activity Timeline -->
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Customer 360° Activity Timeline</h3>
                <div id="drawer-timeline" class="space-y-3 border-l-2 border-slate-800 ml-2 pl-4"></div>
            </div>
        </div>

        <div class="p-4 border-t border-slate-800 flex justify-between items-center">
            <form id="drawer-delete-form" method="POST" onsubmit="return confirm('Delete this lead permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Delete Lead</button>
            </form>
            <button onclick="closeDrawer()" class="text-xs bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-xl">Close</button>
        </div>
    </aside>

    <!-- NEW LEAD MODAL -->
    <div id="new-lead-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Add New Sales Lead</h2>
                <button onclick="closeNewLeadModal()" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form action="/leads" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-400 mb-1">Client Full Name</label>
                    <input type="text" name="name" required placeholder="e.g. Daniel Tan"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">WhatsApp Phone</label>
                        <input type="text" name="phone" required placeholder="012-3456789"
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Est. Deal Value (RM)</label>
                        <input type="number" step="0.01" name="deal_value" value="2500"
                            class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Company & Requirement</label>
                    <input type="text" name="company_or_interest" required placeholder="e.g. Kopi Kita Sdn Bhd — Custom CRM"
                        class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-400 mb-1">Lead Source</label>
                        <select name="source" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5">
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="TikTok">TikTok</option>
                            <option value="Website">Website</option>
                            <option value="Referral">Referral</option>
                            <option value="Walk-In">Walk-In</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-1">Assign Sales Rep</label>
                        <select name="assigned_to" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5">
                            <option value="Auto">⚡ Auto Round-Robin</option>
                            @foreach($reps as $rep)
                                <option value="{{ $rep->name }}">{{ $rep->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl transition">
                    Create Lead & Assign
                </button>
            </form>
        </div>
    </div>

    <!-- MANAGE SALES TEAM MODAL -->
    <div id="team-modal" class="hidden fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 shadow-2xl space-y-5">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold">Manage Sales Team</h2>
                    <p class="text-[11px] text-slate-400">Reps listed here automatically join Auto Round-Robin.</p>
                </div>
                <button onclick="document.getElementById('team-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form action="/reps" method="POST" class="flex gap-2 text-xs">
                @csrf
                <input type="text" name="name" required placeholder="Rep Name (e.g. Faris)"
                    class="flex-1 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                <input type="text" name="role" placeholder="Role (optional)"
                    class="w-32 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2.5 focus:outline-none focus:border-indigo-500">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2.5 rounded-xl transition">
                    Add
                </button>
            </form>

            <div class="divide-y divide-slate-800 border border-slate-800 rounded-xl overflow-hidden text-xs max-h-60 overflow-y-auto">
                @foreach($reps as $rep)
                    <div class="flex justify-between items-center px-4 py-3 bg-slate-950/60">
                        <div>
                            <span class="font-semibold text-white">{{ $rep->name }}</span>
                            <span class="text-slate-400 text-[11px] ml-2">{{ $rep->role }}</span>
                        </div>
                        <form action="/reps/{{ $rep->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:text-rose-300 text-[11px]">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        let activeLead = null;
        let draggedLeadId = null;

        function switchView(mode) {
            const isKanban = mode === 'kanban';
            document.getElementById('kanban-view').classList.toggle('hidden', !isKanban);
            document.getElementById('list-view').classList.toggle('hidden', isKanban);
            document.getElementById('btn-kanban').className = isKanban
                ? 'px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-medium transition'
                : 'px-3 py-1.5 rounded-lg text-slate-400 hover:text-white font-medium transition';
            document.getElementById('btn-list').className = !isKanban
                ? 'px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-medium transition'
                : 'px-3 py-1.5 rounded-lg text-slate-400 hover:text-white font-medium transition';
        }

        function dragLead(ev, leadId) {
            draggedLeadId = leadId;
        }
        function allowDrop(ev) {
            ev.preventDefault();
        }
        function dropLead(ev, targetStage) {
            ev.preventDefault();
            if (!draggedLeadId) return;

            fetch(`/leads/${draggedLeadId}/stage`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ stage: targetStage })
            }).then(() => window.location.reload());
        }

        function openDrawer(lead) {
            activeLead = lead;
            document.getElementById('drawer-source').textContent = `${lead.source} • Owner: ${lead.assigned_to}`;
            document.getElementById('drawer-name').textContent = lead.name;
            document.getElementById('drawer-company').textContent = lead.company_or_interest;
            document.getElementById('drawer-value').textContent = `RM ${Number(lead.deal_value).toLocaleString('en-MY', { minimumFractionDigits: 2 })}`;
            document.getElementById('drawer-phone').textContent = lead.phone;
            document.getElementById('drawer-stage-select').value = lead.stage;

            document.getElementById('drawer-stage-form').action = `/leads/${lead.id}/stage`;
            document.getElementById('drawer-note-form').action = `/leads/${lead.id}/notes`;
            document.getElementById('drawer-delete-form').action = `/leads/${lead.id}`;

            const timeline = document.getElementById('drawer-timeline');
            timeline.innerHTML = (lead.activities || []).map(act => `
                <div class="relative">
                    <span class="absolute -left-[21px] top-1.5 h-2.5 w-2.5 rounded-full bg-indigo-500"></span>
                    <p class="text-xs text-slate-200">${act.description}</p>
                    <span class="text-[10px] text-slate-500">${new Date(act.created_at).toLocaleString()}</span>
                </div>
            `).join('');

            document.getElementById('drawer-backdrop').classList.remove('hidden');
            document.getElementById('lead-drawer').classList.remove('translate-x-full');
        }

        function closeDrawer() {
            document.getElementById('drawer-backdrop').classList.add('hidden');
            document.getElementById('lead-drawer').classList.add('translate-x-full');
        }

        function sendWhatsAppTemplate(type) {
            if (!activeLead) return;
            const cleanPhone = activeLead.phone.replace(/[^0-9]/g, '');
            const waPhone = cleanPhone.startsWith('0') ? '6' + cleanPhone : cleanPhone;
            const amount = Number(activeLead.deal_value).toLocaleString('en-MY', { minimumFractionDigits: 2 });

            const messages = {
                intro: `Hi ${activeLead.name}, thank you for reaching out regarding ${activeLead.company_or_interest}! Happy to share a quick demo and package options whenever convenient.`,
                quote: `Hi ${activeLead.name}, following up on our quotation of RM ${amount} for ${activeLead.company_or_interest}. Let me know if you have any questions or would like to proceed!`,
                call: `Hi ${activeLead.name}, would you be available for a quick 10-minute walkthrough call tomorrow regarding ${activeLead.company_or_interest}?`
            };

            const labels = {
                intro: 'Sent WhatsApp Intro & Company Profile template.',
                quote: `Sent WhatsApp Quotation Follow-Up (RM ${amount}).`,
                call: 'Sent WhatsApp Demo Call scheduling message.'
            };

            fetch(`/leads/${activeLead.id}/notes`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ type: 'whatsapp', description: labels[type] })
            }).then(() => {
                window.open(`https://wa.me/${waPhone}?text=${encodeURIComponent(messages[type])}`, '_blank');
                window.location.reload();
            });
        }

        function openNewLeadModal() {
            document.getElementById('new-lead-modal').classList.remove('hidden');
        }
        function closeNewLeadModal() {
            document.getElementById('new-lead-modal').classList.add('hidden');
        }
    </script>
</body>
</html>