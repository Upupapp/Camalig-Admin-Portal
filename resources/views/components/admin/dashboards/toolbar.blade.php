{{-- The head of an area dashboard (Balita, Sakuna, Records, Front desk),
     Camalig design (Dec 2026): the period as one segmented control, the
     barangay it covers (a select for a municipal account) and the period's
     dates. No title card: the header's view menu names the dashboard, and
     its report button opens Reports. Reads the areaDashboard x-data.
     eyebrow and title are kept for the call sites; the slot is not shown. --}}
@props(['eyebrow' => null, 'title' => 'scopeTitle', 'sakunaReports' => false])
<div class="flex flex-wrap items-center gap-3">
    <div class="w-full sm:w-[330px]"><x-admin.dashboards.period-picker variant="seg" /></div>
    <label class="sr-only" :for="'area-brgy-' + area">Barangay</label>
    <select :id="'area-brgy-' + area" x-show="choosesBarangay" x-cloak x-model="barangay" @change="load()" class="dash-dd !w-auto min-w-[200px] max-w-full !bg-white">
        <option value="">All barangays</option>
        <template x-for="b in barangayChoices" :key="b">
            <option :value="b" x-text="'Brgy. ' + b" :selected="b === barangay"></option>
        </template>
    </select>
    <p class="ml-auto text-[12.5px] font-semibold text-ink-muted" x-show="data" x-text="periodText"></p>
    @if ($sakunaReports)
        <a href="{{ route('admin.sakuna.reports') }}" x-show="!$store.session.can('reports') && $store.session.canPerm('sakuna_reports', 'view')" x-cloak class="inline-flex items-center gap-2 h-[42px] px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-[13.5px] font-bold transition-colors"><i data-lucide="file-chart-column" class="w-4 h-4"></i>Open Sakuna Reports</a>
    @endif
</div>
