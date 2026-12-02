{{-- One office's dashboard (owner, 2026-10-14; the MSWDO first): what waits
     on the office, what it served in the period, by program, by barangay and
     by who was helped, what is overdue, and its printed reports. Counted by
     GET /admin/dashboard/department; a department account sees its own office
     only. Inside the Dashboard page's dashboardHost (subjects, catalog).
     Laid out as the Camalig design (Dec 2026): the toolbar, six figures in one
     row, then a 12-column bento. --}}
<div x-data="deptDashboard()" class="flex flex-col gap-[18px]"
    x-effect="$dispatch('dashboard-download-ready', !!(summary && data))"
    @dashboard-download.window="summary && data && print('dept_summary')">

    {{-- Office, barangay and period on one line; the filters under a hairline. --}}
    <div class="surface-glass rounded-[14px] px-[18px] py-4 flex flex-col gap-3.5">
        <div class="dash-tb">
            <div class="dash-fld is-wide">
                <label class="dash-fl" for="dept-office">Office</label>
                <select id="dept-office" x-show="choosesOffice" x-model="office" @change="officeChanged()" class="dash-dd">
                    <template x-for="o in subjects.offices" :key="o.name">
                        <option :value="o.name" x-text="o.name" :selected="o.name === office"></option>
                    </template>
                </select>
                <p x-show="!choosesOffice" class="dash-dd grid items-center !bg-none cursor-default" x-text="data ? data.office : (office || 'No office')"></p>
            </div>
            <div class="dash-fld">
                <label class="dash-fl" for="dept-barangay">Barangay</label>
                <select id="dept-barangay" x-model="barangay" @change="load()" class="dash-dd">
                    <option value="">All barangays</option>
                    <template x-for="b in barangays" :key="b">
                        <option :value="b" x-text="'Brgy. ' + b" :selected="b === barangay"></option>
                    </template>
                </select>
            </div>
            <div class="dash-fld">
                <span class="dash-fl">Period</span>
                <x-admin.dashboards.period-picker variant="seg" />
            </div>
        </div>
        {{-- Narrow the dashboard and its reports (2026-10-28): one program,
             and who was helped. --}}
        <div class="dash-tf">
            <span class="is-label flex items-center gap-1.5 pr-1.5 text-[13px] font-bold text-ink"><i data-lucide="sliders-horizontal" class="w-4 h-4"></i>Filters</span>
            <label class="sr-only" for="dept-service">Program or document</label>
            <select id="dept-service" x-model="service" @change="changed()" :disabled="services.length < 2" class="dash-fc disabled:opacity-60 disabled:cursor-default">
                <option value="">Program or document</option>
                <template x-for="o in services" :key="o.key">
                    <option :value="o.key" x-text="o.name" :selected="o.key === service"></option>
                </template>
            </select>
            <label class="sr-only" for="dept-sex">Sex</label>
            <select id="dept-sex" x-model="sex" @change="changed()" class="dash-fc">
                <option value="">Any sex</option>
                <template x-for="o in sexOptions" :key="o.value">
                    <option :value="o.value" x-text="o.label" :selected="o.value === sex"></option>
                </template>
            </select>
            <label class="sr-only" for="dept-age">Age group</label>
            <select id="dept-age" x-model="age" @change="changed()" class="dash-fc">
                <option value="">Any age</option>
                <template x-for="o in ageOptions" :key="o.value">
                    <option :value="o.value" x-text="o.label" :selected="o.value === age"></option>
                </template>
            </select>
            <label class="sr-only" for="dept-sector">Sector</label>
            <select id="dept-sector" x-model="sector" @change="changed()" class="dash-fc">
                <option value="">Any sector</option>
                <template x-for="o in sectorOptions" :key="o.value">
                    <option :value="o.value" x-text="o.label" :selected="o.value === sector"></option>
                </template>
            </select>
            {{-- Where the records came from (2026-11-20): imported past records
                 count by their real date unless one kind is chosen. --}}
            <label class="sr-only" for="dept-source">Source</label>
            <select id="dept-source" x-model="source" @change="changed()" class="dash-fc">
                <option value="">All records</option>
                <template x-for="o in sourceOptions" :key="o.value">
                    <option :value="o.value" x-text="o.label" :selected="o.value === source"></option>
                </template>
            </select>
            <button type="button" @click="clearFilters()" :disabled="!anyFilter()" class="dash-clr disabled:opacity-50 disabled:cursor-default">Clear filters</button>
        </div>
        <p x-show="personFilter()" x-cloak class="-mt-1.5 text-[12px] text-ink-muted">Counting only cases linked to a resident record, with each person's age as it was on the day counted.</p>
    </div>

    <div x-show="loading && !data" class="grid gap-4 grid-cols-2 sm:grid-cols-3 xl:grid-cols-[repeat(auto-fit,minmax(140px,1fr))]">
        @for ($i = 0; $i < 6; $i++)
            <div class="surface-glass rounded-[14px] min-h-[120px] p-4 space-y-3"><x-ui.skeleton class="h-3 w-24" /><x-ui.skeleton class="h-9 w-16" /></div>
        @endfor
    </div>
    <div x-show="failed" x-cloak>
        <x-ui.error-state messageExpr="error" retryExpr="load()" :retryable="true" />
    </div>
    <div x-show="!office && !loading" x-cloak class="surface-pressed rounded-2xl px-4 py-6 text-center text-[13.5px] font-bold text-ink">
        No office with Dokyu or Tulong services is linked to your account.
    </div>

    <template x-if="data">
        <div class="flex flex-col gap-[18px] transition-opacity duration-200" :class="loading && 'opacity-60'">

            {{-- Six figures in one row. An office with Tulong leads with what it
                 received, served and released; one that only issues documents
                 with what it received, waits on and released. --}}
            <div class="dash-kpis" :style="'--kpis:' + (hasTulong ? 4 + (hasDokyu ? 1 : 0) + (data.ids ? 1 : 0) : 4 + (showPayments ? 1 : 0) + 1)">
                <div x-show="hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.assistance-requests')" label="Applications" valueBind="num(glance.applications)" icon="file-text" tone="sky" sublabel="In the period" /></div>
                <div x-show="hasTulong"><x-ui.stat-card class="h-full" label="People served" valueBind="num(glance.people)" icon="users" tone="brand" sublabel="Unique residents" /></div>
                <div x-show="hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.payments')" label="Cash released" valueBind="pesoTile(glance.cash)" icon="wallet" tone="teal" sublabel="In the period" /></div>
                <div x-show="hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.assistance-requests') . '?status=Ready%20for%20Release'" label="Awaiting release" valueBind="num(glance.awaiting)" icon="package" tone="gold" sublabel="Ready now" /></div>
                <div x-show="hasTulong && hasDokyu"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="Documents released" valueBind="num(k.served_dokyu)" icon="package-check" tone="deep" sublabel="Indigency and more" /></div>
                <div x-show="hasTulong && data.ids"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="IDs released" valueBind="num(idsReleased)" icon="badge-check" tone="violet" sublabelBind="idsNote" /></div>

                <div x-show="!hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="Requests received" valueBind="num(k.received)" icon="file-text" tone="sky" sublabel="In the period" /></div>
                <div x-show="!hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.document-requests') . '?open=1'" label="Waiting on the office" valueBind="num(k.needs_action)" icon="inbox" tone="amber" sublabelBind="num(k.open) + ' open in all'" /></div>
                <div x-show="!hasTulong"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="Documents released" valueBind="num(k.served)" icon="package-check" tone="teal" sublabel="In the period" /></div>
                <div x-show="!hasTulong && showPayments"><x-ui.stat-card class="h-full" :href="route('admin.payments')" label="Fees collected" valueBind="pesoTile(payments && payments.collected)" icon="wallet" tone="gold" sublabelBind="payments ? num(payments.awaiting_verification) + ' to verify' : ''" /></div>
                <div x-show="!hasTulong"><x-ui.stat-card class="h-full" label="Overdue" valueBind="num(k.overdue)" icon="timer" tone="rose" sublabel="Past the days allowed" /></div>
                <div x-show="!hasTulong"><x-ui.stat-card class="h-full" label="Processing time" valueBind="daysText" icon="calendar-clock" tone="deep" sublabel="Average, filing to release" /></div>
            </div>

            <section class="dash-bento" aria-label="Office dashboard">
                {{-- Casework: what waits on this account first (a head approves,
                     staff work their own cases; owner, 18 Nov), then the rest. --}}
                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-3.5" style="grid-column: span 4; grid-row: span 2">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-[10px] bg-brand-100 text-brand-600 grid place-items-center shrink-0"><i data-lucide="briefcase" class="w-5 h-5"></i></span>
                        <div class="min-w-0">
                            <h3 class="text-[16px] font-bold text-ink truncate" x-text="'Casework · ' + (data.short || data.office)"></h3>
                            <p class="mt-0.5 text-[13px] text-ink-muted truncate" x-show="data.head" x-text="'Head: ' + data.head"></p>
                        </div>
                    </div>
                    <a :href="caseLead.href" class="flex items-center justify-between gap-3 px-[18px] py-4 rounded-xl bg-brand-100 hover:bg-brand-200/70 transition-colors">
                        <span class="min-w-0">
                            <span class="block text-[13px] font-semibold text-brand-600" x-text="caseLead.label"></span>
                            <span class="block mt-1.5 text-[44px] font-extrabold leading-none tracking-[-.02em] text-ink tabular-nums" x-text="num(caseLead.value)"></span>
                            <span class="block mt-1.5 text-[12px] text-ink-muted" x-show="caseLead.note" x-text="caseLead.note"></span>
                        </span>
                        <span class="w-12 h-12 rounded-xl bg-brand-600 text-white grid place-items-center shrink-0"><i :data-lucide="caseLead.icon" class="w-6 h-6"></i></span>
                    </a>
                    <div class="flex-1 flex flex-col gap-0.5">
                        <template x-for="r in caseRows" :key="r.key">
                            <a :href="r.href || null" class="flex-1 min-h-[52px] flex items-center gap-3 px-2 py-1.5 -mx-2 rounded-[10px] transition-colors" :class="r.href ? 'hover:bg-brand-50' : 'cursor-default'">
                                <span class="w-[34px] h-[34px] shrink-0 rounded-[9px] grid place-items-center" :class="r.late ? 'bg-[#fdecec] text-[#b42318]' : 'bg-brand-50 text-brand-600'"><i :data-lucide="r.icon" class="w-[18px] h-[18px]"></i></span>
                                <span class="flex-1 min-w-0">
                                    <span class="block text-[14px] font-bold text-ink truncate" x-text="r.label"></span>
                                    <span class="block text-[12px] text-ink-muted truncate" x-text="r.note"></span>
                                </span>
                                <span class="min-w-[34px] h-7 px-2.5 shrink-0 rounded-lg grid place-items-center text-[13.5px] font-extrabold whitespace-nowrap tabular-nums" :class="r.late ? 'bg-[#fdecec] text-[#b42318]' : 'bg-brand-50 text-ink'" x-text="r.value"></span>
                            </a>
                        </template>
                    </div>
                    <a :href="caseLead.href" class="flex items-center justify-center gap-2 min-h-11 rounded-[10px] bg-brand-600 hover:bg-brand-700 text-white text-[14px] font-bold transition-colors"><span x-text="caseLead.cta"></span><i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                </div>

                {{-- Where the open requests stand, stage by stage. --}}
                <div class="is-full surface-glass rounded-[14px] px-[22px] py-5 flex flex-col gap-3.5" style="grid-column: span 8">
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <div>
                            <h3 class="text-[16px] font-bold text-ink" x-text="hasTulong ? 'Applications by stage' : 'Requests by stage'"></h3>
                            <p class="mt-0.5 text-[13px] text-[#4f6157]" x-text="num(stageOpen) + ' open' + (k.avg_working_days !== null && k.avg_working_days !== undefined ? ' · average ' + daysText.replace(' d', ' days') + ' from filing to release' : '')"></p>
                        </div>
                        <a :href="listUrl" class="text-[13.5px] font-bold text-brand-600 hover:text-brand-700">View Details</a>
                    </div>
                    <x-admin.dashboards.stage-board view="stageView" />
                </div>

                {{-- What the office served, by program (or document). --}}
                <div class="is-full surface-glass rounded-[14px] p-5 flex flex-col gap-3.5" style="grid-column: span 8">
                    <div>
                        <h3 class="text-[16px] font-bold text-ink" x-text="hasTulong ? 'Assistance by program' : 'Documents released'"></h3>
                        <p class="mt-0.5 text-[13px] text-[#4f6157]" x-text="hasTulong ? 'Completed assistance in the period' : 'Released in the period, by document'"></p>
                    </div>
                    <div class="flex-1 flex flex-col justify-between gap-2.5">
                        <template x-for="p in serviceRows.slice(0, 6)" :key="p.key">
                            <div class="grid grid-cols-[minmax(0,1.25fr)_minmax(0,2fr)_92px] items-center gap-3">
                                <span class="text-[13px] font-semibold text-ink truncate" x-text="p.label"></span>
                                <div class="h-3 rounded-full bg-[#dde9e0] overflow-hidden"><div class="h-full rounded-full bg-[linear-gradient(90deg,#0a6f8f,#4fbad6)] transition-all duration-[600ms]" :style="'width:' + Math.max(3, p.pct) + '%'"></div></div>
                                <span class="text-right text-[12.5px] text-[#4f6157] whitespace-nowrap"><strong class="font-extrabold text-ink" x-text="num(p.value)"></strong><span x-show="p.amount" x-text="' · ' + p.amount"></span></span>
                            </div>
                        </template>
                        <p x-show="!serviceRows.length" class="flex-1 grid place-content-center py-8 text-center text-sm text-ink-muted" x-text="hasTulong ? 'No assistance completed in this period.' : 'Nothing released in this period.'"></p>
                    </div>
                </div>

                {{-- Heads: who carries the open cases (by_assignee). Staff see
                     where the open cases are, the office's or their own. --}}
                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-3" style="grid-column: span 4">
                    <div class="flex items-center justify-between gap-2.5">
                        <div>
                            <h3 class="text-[16px] font-bold text-ink" x-text="data.by_assignee ? 'Team workload' : 'Where the open cases are'"></h3>
                            <p class="mt-0.5 text-[13px] text-[#4f6157]" x-text="data.by_assignee ? 'Open cases per officer' : 'Orange: waiting on the office'"></p>
                        </div>
                        <div x-show="!data.by_assignee && hasMine" class="inline-flex p-[3px] rounded-xl bg-brand-50 shrink-0" role="tablist" aria-label="Whose cases">
                            <button type="button" role="tab" :aria-selected="!pipeMine" @click="pipeMine = false" class="px-2.5 py-[5px] rounded-[9px] text-[12px] transition-colors" :class="!pipeMine ? 'bg-white text-brand-600 font-bold' : 'font-semibold text-[#4f6157] hover:text-ink'">All</button>
                            <button type="button" role="tab" :aria-selected="pipeMine" @click="pipeMine = true" class="px-2.5 py-[5px] rounded-[9px] text-[12px] transition-colors" :class="pipeMine ? 'bg-white text-brand-600 font-bold' : 'font-semibold text-[#4f6157] hover:text-ink'">Yours</button>
                        </div>
                    </div>
                    <div x-show="data.by_assignee" class="flex-1 flex flex-col justify-between gap-3">
                        <template x-for="(t, i) in team.slice(0, 6)" :key="t.key">
                            <div class="flex items-center gap-2.5">
                                <span class="w-[34px] h-[34px] rounded-full shrink-0 grid place-items-center text-[12px] font-extrabold" :class="t.key === 'none' ? 'bg-slate-200 text-slate-700' : ['bg-brand-100 text-brand-800', 'bg-gold-100 text-gold-700', 'bg-violet-100 text-violet-800', 'bg-teal-100 text-teal-700', 'bg-slate-200 text-slate-700'][i % 5]" x-text="t.key === 'none' ? '—' : t.label.split(' ').filter(Boolean).map((w) => w[0]).slice(0, 2).join('')"></span>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between gap-2 text-[13px] mb-1"><span class="font-bold text-ink truncate" x-text="t.label"></span><span class="font-bold text-[#33443a] tabular-nums" x-text="num(t.value)"></span></div>
                                    <div class="h-[7px] rounded-full bg-[#dde9e0] overflow-hidden"><div class="h-full rounded-full" :class="t.key === 'none' ? 'bg-slate-400' : 'bg-[linear-gradient(90deg,#5b4fe0,#a39cf4)]'" :style="'width:' + Math.max(3, t.pct) + '%'"></div></div>
                                </div>
                            </div>
                        </template>
                        <p x-show="!team.length" class="flex-1 grid place-content-center py-6 text-center text-sm text-ink-muted">No open cases.</p>
                    </div>
                    <x-ui.clay-bars x-show="!data.by_assignee" class="min-h-0 overflow-y-auto scrollbar-thin -mr-1.5 pr-1.5" rows="pipeline" empty="No open cases." />
                </div>

                {{-- Who was served: sex as one split bar, then age group and sector. --}}
                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-4" style="grid-column: span 5">
                    <div class="flex items-center justify-between gap-2.5">
                        <h3 class="text-[16px] font-bold text-ink">Who was served</h3>
                        <span class="inline-flex items-center min-h-6 px-2.5 rounded-full bg-brand-50 text-[12px] font-semibold text-[#33443a]" x-text="plural(demo.people, 'person', 'persons')"></span>
                    </div>
                    <div x-show="demo.sex.length">
                        <div class="flex flex-wrap justify-between gap-x-3 gap-y-1 mb-1.5 text-[13px]">
                            <template x-for="r in demo.sex" :key="r.label">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-[3px]" :style="'background:' + r.color"></span>
                                    <span class="font-semibold text-ink" x-text="r.label"></span>
                                    <strong class="font-extrabold text-ink tabular-nums" x-text="num(r.value)"></strong>
                                    <span class="text-[#4f6157] tabular-nums" x-text="Math.round(r.value / Math.max(1, demo.people) * 100) + '%'"></span>
                                </span>
                            </template>
                        </div>
                        <div role="img" :aria-label="demo.sex.map((r) => r.label + ' ' + r.value).join(', ')" class="flex gap-[3px] h-2.5 rounded-full overflow-hidden">
                            <template x-for="r in demo.sex" :key="r.label">
                                <div :style="'flex:' + r.value + ';background:' + r.color"></div>
                            </template>
                        </div>
                    </div>
                    <p x-show="!demo.sex.length" class="py-3 text-center text-sm text-ink-muted">No one served in this period.</p>
                    <div class="flex-1 grid gap-[22px] sm:grid-cols-2">
                        <div class="flex flex-col">
                            <p class="mb-2.5 text-[12px] font-bold uppercase tracking-[.06em] text-[#4f6157]">Age group</p>
                            <x-ui.clay-bars rows="ageRows" tone="brand" />
                            <p class="mt-2 text-[11.5px] text-ink-faint" x-show="demo.unknownAge" x-text="plural(demo.unknownAge, 'person', 'persons') + ' with no birth date on record'"></p>
                        </div>
                        <div class="flex flex-col">
                            <p class="mb-2.5 text-[12px] font-bold uppercase tracking-[.06em] text-[#4f6157]">Sector</p>
                            <x-ui.clay-bars rows="demo.sectors" tone="teal" />
                        </div>
                    </div>
                </div>

                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-3" style="grid-column: span 3">
                    <h3 class="text-[16px] font-bold text-ink">Served by barangay</h3>
                    <x-ui.clay-bars class="min-h-0" rows="byBarangay.slice(0, 6).map((r) => ({ ...r, sub: '' }))" tone="brand" empty="No one served in this period." />
                </div>

                <div class="surface-glass rounded-[14px] px-[22px] py-5 flex flex-col gap-3.5" style="grid-column: span 7">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-[16px] font-bold text-ink">Twelve months</h3>
                            <p class="mt-0.5 text-[13px] text-[#4f6157]" x-text="hasTulong ? 'Cases received and served' : 'Requests received and released'"></p>
                        </div>
                        <p class="flex items-center gap-3.5 pt-1 text-[13px] font-semibold text-[#4f6157]">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-[3px] bg-[#cfe5d3]"></span>Received</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-[3px] bg-brand-600"></span><span x-text="hasTulong ? 'Served' : 'Released'"></span></span>
                        </p>
                    </div>
                    <x-ui.clay-columns class="min-h-[300px]" data="trendColumns" :initials="true" label="Cases received and served in each of the last twelve months" />
                </div>

                <div class="surface-glass rounded-[14px] px-[22px] py-5 flex flex-col gap-3" style="grid-column: span 5">
                    <div>
                        <h3 class="text-[16px] font-bold text-ink">Printable reports</h3>
                        <p class="mt-0.5 text-[13px] leading-[1.45] text-[#4f6157]">Ready to print in the LGU's report format, with the letterhead, totals and signature lines.</p>
                    </div>
                    <div class="flex-1 flex flex-col gap-2.5">
                        <template x-for="r in reports()" :key="r.key">
                            <button type="button" @click="mayOpen(r) && print(r.key)" :disabled="!mayOpen(r)" :title="mayOpen(r) ? info(r.key).desc : 'Department Head and administrators only'" class="flex-1 min-h-16 flex items-center gap-3.5 px-4 py-3 rounded-xl bg-white border border-[#edf0ed] text-left hover:border-brand-200 transition-colors disabled:opacity-55">
                                <span class="w-[42px] h-[42px] rounded-[13px] bg-[#dcede0] text-brand-600 grid place-items-center shrink-0"><i :data-lucide="info(r.key).icon" class="w-5 h-5"></i></span>
                                <span class="flex-1 min-w-0 text-[14px] font-bold leading-[1.35] text-ink" x-text="r.title || (hasTulong ? 'Report of Assistance Extended' : 'Report of Documents Issued')"></span>
                                <span class="inline-flex items-center min-h-[34px] px-3 rounded-[11px] bg-[#e4eee6] text-[12.5px] font-bold text-brand-600 shrink-0" x-text="mayOpen(r) ? 'Preview' : 'Heads only'"></span>
                            </button>
                        </template>
                        <p x-show="!reports().length" class="flex-1 grid place-content-center py-6 text-center text-sm text-ink-muted">No printable reports for this account.</p>
                    </div>
                </div>

                <div id="dept-overdue" class="is-full surface-glass rounded-[14px] p-5 flex flex-col gap-3 scroll-mt-4" style="grid-column: span 12">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-[16px] font-bold text-ink">Overdue</h3>
                        <span x-show="data.overdue.length" class="inline-flex items-center min-h-6 px-2.5 rounded-full bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200 text-[12px] font-semibold" x-text="num(data.overdue.length) + ' past the days allowed'"></span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="dash-tbl" x-show="data.overdue.length">
                            <thead>
                                <tr><th scope="col">Reference</th><th scope="col">Applicant</th><th scope="col" class="hidden md:table-cell" x-text="hasTulong ? 'Program' : 'Document'">Program</th><th scope="col" class="hidden sm:table-cell">Barangay</th><th scope="col" class="hidden sm:table-cell">Status</th><th scope="col" class="!text-right">Days late</th></tr>
                            </thead>
                            <tbody>
                                <template x-for="r in data.overdue" :key="r.ref">
                                    <tr>
                                        <td><a :href="requestsUrl(r)" class="font-mono text-[12.5px] font-semibold text-[#1f5240] hover:underline whitespace-nowrap" x-text="r.ref"></a></td>
                                        <td class="font-bold text-ink" x-text="r.applicant"></td>
                                        <td class="hidden md:table-cell" x-text="r.service"></td>
                                        <td class="hidden sm:table-cell" x-text="r.barangay"></td>
                                        <td class="hidden sm:table-cell"><span class="inline-flex items-center min-h-6 px-2.5 rounded-full text-[12px] font-semibold whitespace-nowrap" :class="statusPill(r.status)" x-text="r.status"></span></td>
                                        <td class="text-right font-extrabold text-rose-700 tabular-nums whitespace-nowrap" x-text="plural(r.days_overdue, 'day', 'days')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <p x-show="!data.overdue.length" class="py-5 text-center text-sm font-semibold text-brand-700">Nothing is overdue.</p>
                    </div>
                </div>
            </section>

            {{-- The office's own account: what waits on it (the inbox), its
                 activity and its Sakuna alerts (they were on an Overview tab it
                 no longer has, 18 Nov). --}}
            <div x-show="isHome" class="dash-bento">
                <div class="action-list-host flex flex-col" style="grid-column: span 4"><x-admin.dashboards.action-list x-show="isHome" /></div>
                <div class="is-full flex flex-col" style="grid-column: span 8"><x-admin.dashboards.activity /></div>
                <div x-show="$store.session.can('sakuna')" class="flex flex-col" style="grid-column: span 4"><x-admin.dashboards.alerts /></div>
            </div>
        </div>
    </template>
</div>
