<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request a Custom System Quote — NexusCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <span class="text-xs uppercase tracking-wider font-semibold text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 px-3 py-1 rounded-full">
                Instant Project Consultation
            </span>
            <a href="/" class="text-xs text-slate-400 hover:text-white">← Back to CRM</a>
        </div>

        <h1 class="text-2xl font-bold">Get a Tailored System Quote</h1>
        <p class="text-xs text-slate-400 mt-1.5 mb-6">
            Tell us what your business needs—our specialist will auto-assign your enquiry and reach out via WhatsApp within 15 minutes.
        </p>

        @if(session('success'))
            <div class="mb-6 bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-xs">
                {{ session('success') }}
            </div>
        @endif

        <form action="/leads" method="POST" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="from_public" value="1">
            <input type="hidden" name="source" value="Website">
            <input type="hidden" name="assigned_to" value="Auto">

            <div>
                <label class="block text-slate-400 mb-1">Your Name</label>
                <input type="text" name="name" required placeholder="e.g. Amirul Hakim"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-slate-400 mb-1">WhatsApp Number</label>
                <input type="text" name="phone" required placeholder="e.g. 012-3456789"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-slate-400 mb-1">Business Name & What You Need</label>
                <input type="text" name="company_or_interest" required placeholder="e.g. Klinik Prima — Online Booking & WhatsApp Reminder"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-slate-400 mb-1">Estimated Budget Tier</label>
                <select name="deal_value" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">
                    <option value="1800">Starter Web Portal (RM 1,800)</option>
                    <option value="3500" selected>Custom Booking / CRM System (RM 3,500)</option>
                    <option value="6000">Full Multi-Branch Automation (RM 6,000+)</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-indigo-950/60">
                Submit Enquiry →
            </button>
        </form>
    </div>
</body>
</html>