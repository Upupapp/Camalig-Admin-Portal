{{-- One barangay's dashboard (owner, 2026-10-14): its residents and how well
     they are recorded, the certificates it issued and the fees collected, the
     assistance its residents received from every office, Sakuna, and its
     printed reports. GET /admin/dashboard/barangay; a barangay account sees
     its own barangay only. Each part shows only to an account that may read
     its module. Inside the Dashboard page's dashboardHost. Laid out as the
     Camalig design (Dec 2026): toolbar, six figures, a 12-column bento. --}}
<div x-data="brgyDashboard()" class="flex flex-col gap-[18px]"
    x-effect="$dispatch('dashboard-download-ready', !!(summary && data))"
    @dashboard-download.window="summary && data && print('brgy_summary')">

    <div class="surface-glass rounded-[14px] px-[18px] py-4">
        <div class="dash-tb">
            <div class="dash-fld">
                <label class="dash-fl" for="brgy-pick">Barangay</label>
                <select id="brgy-pick" x-show="choosesBarangay" x-model="barangay" @change="load()" class="dash-dd">
                    <template x-for="b in subjects.barangays" :key="b">
                        <option :value="b" x-text="'Brgy. ' + b" :selected="b === barangay"></option>
                    </template>
                </select>
                <p x-show="!choosesBarangay" class="dash-dd grid items-center !bg-none cursor-default" x-text="'Brgy. ' + (barangay || '')"></p>
            </div>
            <span aria-hidden="true"></span>
            <div class="dash-fld">
                <span class="dash-fl">Period</span>
                <x-admin.dashboards.period-picker variant="seg" />
            </div>
        </div>
    </div>

    <div x-show="loading && !data" class="grid gap-4 grid-cols-2 sm:grid-cols-3 xl:grid-cols-[repeat(auto-fit,minmax(140px,1fr))]">
        @for ($i = 0; $i < 6; $i++)
            <div class="surface-glass rounded-[14px] min-h-[120px] p-4 space-y-3"><x-ui.skeleton class="h-3 w-24" /><x-ui.skeleton class="h-9 w-16" /></div>
        @endfor
    </div>
    <div x-show="failed" x-cloak>
        <x-ui.error-state messageExpr="error" retryExpr="load()" :retryable="true" />
    </div>

    <template x-if="data">
        <div class="flex flex-col gap-[18px] transition-opacity duration-200" :class="loading && 'opacity-60'">

            {{-- The barangay's own account (the Barangay Secretary, 18 Nov): what
                 waits on the barangay hall first. Municipal accounts keep the
                 overview of the barangay. --}}
            <div x-show="own" class="dash-kpis">
                <div x-show="docs"><x-ui.stat-card class="h-full" :href="route('admin.document-requests') . '?open=1'" label="Certificates to act on" valueBind="num(docs && docs.needs_action)" icon="inbox" tone="amber" sublabel="Awaiting barangay" /></div>
                <div x-show="docs"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="Certificates released" valueBind="num(docs && docs.released)" icon="package-check" tone="teal" sublabel="In the period" /></div>
                <div x-show="docs"><x-ui.stat-card class="h-full" :href="route('admin.payments')" label="Fees collected" valueBind="pesoTile(docs ? docs.fees_collected + docs.fees_from_office_records : 0)" icon="wallet" tone="gold" sublabelBind="docs ? 'Paid · ' + plural(docs.receipts, 'receipt', 'receipts') : ''" /></div>
                <div x-show="people"><x-ui.stat-card class="h-full" :href="route('admin.constituents') . '?tab=citizen-verification'" label="Accounts to verify" valueBind="num(people && people.accounts_to_verify)" icon="user-round-check" tone="violet" sublabel="Portal accounts" /></div>
                <div x-show="inboxReady"><x-ui.stat-card class="h-full" :href="route('admin.appointments')" label="Appointments today" valueBind="num(inboxCount('appointments_today'))" icon="calendar-check" tone="brand" sublabel="At barangay hall" /></div>
                <div x-show="people"><x-ui.stat-card class="h-full" :href="route('admin.constituents')" label="Registered residents" valueBind="num(people && people.residents)" icon="users" tone="brand" sublabelBind="people ? plural(people.households, 'household', 'households') : ''" /></div>
            </div>

            <div x-show="!own" class="dash-kpis">
                <div x-show="docs"><x-ui.stat-card class="h-full" :href="route('admin.document-requests') . '?open=1'" label="Certificates to act on" valueBind="num(docs && docs.needs_action)" icon="inbox" tone="amber" sublabelBind="docs ? num(docs.open) + ' open in all' : ''" /></div>
                <div x-show="docs"><x-ui.stat-card class="h-full" :href="route('admin.document-requests')" label="Certificates released" valueBind="num(docs && docs.released)" icon="package-check" tone="teal" sublabel="In the period" /></div>
                <div x-show="docs"><x-ui.stat-card class="h-full" label="Fees collected" valueBind="pesoTile(docs ? docs.fees_collected + docs.fees_from_office_records : 0)" icon="wallet" tone="gold" sublabelBind="docs ? 'Paid · ' + plural(docs.receipts, 'receipt', 'receipts') : ''" /></div>
                <div x-show="people"><x-ui.stat-card class="h-full" label="To verify" valueBind="num(people ? people.accounts_to_verify + people.profiles_to_review : 0)" icon="user-round-check" tone="violet" sublabelBind="people ? plural(people.accounts_to_verify, 'account', 'accounts') + ' · ' + plural(people.profiles_to_review, 'profile', 'profiles') : ''" /></div>
                <div x-show="aid"><x-ui.stat-card class="h-full" label="Residents helped" valueBind="num(aid && aid.people)" icon="hand-heart" tone="sky" sublabelBind="aid ? plural(aid.served, 'case', 'cases') + ' · ' + pesoTile(aid.amount_released) : ''" /></div>
                <div x-show="people"><x-ui.stat-card class="h-full" label="Registered residents" valueBind="num(people && people.residents)" icon="users" tone="brand" sublabelBind="people ? plural(people.households, 'household', 'households') : ''" /></div>
            </div>

            <section class="dash-bento" aria-label="Barangay dashboard">
                {{-- The barangay at a glance: its photo, its name, how much of it is
                     profiled, and its active incidents in red (no seal: owner, Dec 2026). --}}
                <div class="surface-glass rounded-[14px] p-3 flex flex-col" style="grid-column: span 5; grid-row: span 2">
                    <div role="img" aria-label="A road in Camalig with Mayon Volcano behind it" class="flex-[1_1_170px] min-h-[150px] rounded-[10px] bg-[#dfe9e2] bg-cover bg-no-repeat bg-[center_42%]" style="background-image: url('{{ asset('images/camalig/camalig-mayon-road.jpg') }}')"></div>
                    <div class="min-w-0 px-2.5 pt-4">
                        <p class="text-[11.5px] font-bold uppercase tracking-[.1em] text-brand-600">Barangay dashboard</p>
                        <h3 class="mt-0.5 text-[22px] font-extrabold tracking-[-.01em] text-ink truncate" x-text="'Brgy. ' + (barangay || '')"></h3>
                        <p class="mt-0.5 text-[13px] text-ink-muted">Municipality of Camalig, Albay</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4 px-2.5 pt-[18px]">
                        <div x-show="people" class="relative w-28 h-28 shrink-0" role="img" :aria-label="profiledPct + '% of residents profiled'">
                            <svg viewBox="0 0 112 112" class="w-full h-full -rotate-90" aria-hidden="true">
                                <circle cx="56" cy="56" r="47" fill="none" stroke="#e3efe6" stroke-width="11"></circle>
                                <circle cx="56" cy="56" r="47" fill="none" stroke="#2f6a4f" stroke-width="11" stroke-linecap="round" stroke-dasharray="295.3" :stroke-dashoffset="295.3 * (1 - profiledPct / 100)" class="transition-[stroke-dashoffset] duration-[800ms] ease-standard"></circle>
                            </svg>
                            <div class="absolute inset-0 grid place-content-center text-center">
                                <p class="text-[24px] font-extrabold leading-none text-ink tabular-nums" x-text="profiledPct + '%'"></p>
                                <p class="mt-0.5 text-[11px] text-ink-muted">profiled</p>
                            </div>
                        </div>
                        <div class="flex-1 min-w-[200px] grid grid-cols-2 gap-2">
                            <div x-show="people" class="px-3 py-2.5 rounded-[10px] bg-brand-50">
                                <p class="text-[12px] text-ink-muted">Profiled</p>
                                <p class="mt-0.5 text-[20px] font-extrabold text-ink tabular-nums" x-text="num(people && people.residents)"></p>
                            </div>
                            <div x-show="people" class="px-3 py-2.5 rounded-[10px] bg-brand-50">
                                <p class="text-[12px] text-ink-muted">Households</p>
                                <p class="mt-0.5 text-[20px] font-extrabold text-ink tabular-nums" x-text="num(people && people.households)"></p>
                            </div>
                            <div x-show="aid" class="px-3 py-2.5 rounded-[10px] bg-brand-50">
                                <p class="text-[12px] text-ink-muted">Residents helped</p>
                                <p class="mt-0.5 text-[20px] font-extrabold text-ink tabular-nums" x-text="num(aid && aid.people)"></p>
                            </div>
                            <a x-show="sakuna" href="{{ route('admin.sakuna') }}" class="block px-3 py-2.5 rounded-[10px] bg-[#fdecec] hover:bg-[#fbdcdc] transition-colors">
                                <p class="text-[12px] font-semibold text-[#b42318]">Active incidents</p>
                                <p class="mt-0.5 text-[20px] font-extrabold text-[#8f1d14] tabular-nums" x-text="num(sakuna && sakuna.active_incidents)"></p>
                            </a>
                        </div>
                    </div>
                    <p class="flex gap-2 mx-2.5 mt-4 mb-1.5 pt-3 border-t border-line text-[12.5px] leading-[1.45] text-ink-muted"><span class="shrink-0 mt-px"><i data-lucide="info" class="w-4 h-4"></i></span>Reports from this view are prepared by the Barangay Secretary and approved by the Punong Barangay.</p>
                </div>

                {{-- Where the barangay's certificate requests stand. --}}
                <div class="is-full surface-glass rounded-[14px] p-5 flex flex-col gap-3.5" style="grid-column: span 7" x-show="docs">
                    <div class="flex items-center justify-between gap-2.5">
                        <div>
                            <h3 class="text-[16px] font-bold text-ink">Certificate requests by stage</h3>
                            <p class="mt-0.5 text-[13px] text-[#4f6157]" x-text="docs ? num(docs.open) + ' open · ' + num(docs.needs_action) + ' waiting on the barangay' : ''"></p>
                        </div>
                        <a href="{{ route('admin.document-requests') }}?open=1" class="shrink-0 text-[13.5px] font-bold text-brand-600 hover:text-brand-700">View Details</a>
                    </div>
                    <x-admin.dashboards.stage-board view="stageView" :five="true" />
                </div>

                {{-- Residents: sex as one split bar, age groups as bars, the sectors as chips. --}}
                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-3" style="grid-column: span 4" x-show="people">
                    <h3 class="text-[16px] font-bold text-ink">Residents</h3>
                    <div x-show="residentsDemo.sex.length" role="img" :aria-label="residentsDemo.sex.map((r) => r.label + ' ' + r.value).join(', ')" class="flex h-[26px] rounded-[9px] overflow-hidden text-[11.5px] font-bold text-white">
                        <template x-for="r in residentsDemo.sex" :key="r.label">
                            <div class="min-w-[48px] flex items-center pl-2 whitespace-nowrap overflow-hidden" :style="'flex:' + r.value + ';background:' + r.color" x-text="r.label.charAt(0) + ' ' + num(r.value)"></div>
                        </template>
                    </div>
                    <p x-show="!residentsDemo.sex.length" class="py-2 text-center text-sm text-ink-muted">No residents on record yet.</p>
                    <p class="mt-0.5 text-[12px] font-bold uppercase tracking-[.06em] text-[#4f6157]">Age group</p>
                    <div class="flex-1 flex flex-col justify-between gap-2.5">
                        <template x-for="a in residentAges" :key="a.key">
                            <div class="grid grid-cols-[48px_minmax(0,1fr)_44px] items-center gap-2 text-[12.5px]">
                                <span class="text-[#4f6157]" x-text="a.label"></span>
                                <div class="h-2 rounded-full bg-[#dde9e0] overflow-hidden"><div class="h-full rounded-full bg-[#6d9773]" :style="'width:' + Math.max(a.value ? 3 : 0, a.pct) + '%'"></div></div>
                                <span class="text-right font-bold text-ink tabular-nums" x-text="num(a.value)"></span>
                            </div>
                        </template>
                    </div>
                    <div x-show="residentsDemo.sectors.some((r) => r.value)" class="flex flex-wrap gap-1.5 mt-1">
                        <template x-for="r in residentsDemo.sectors.filter((r) => r.value)" :key="r.label">
                            <span class="inline-flex items-center min-h-6 px-2.5 rounded-full bg-brand-50 text-[12px] font-semibold text-[#1f5240]" x-text="r.label + ' ' + num(r.value)"></span>
                        </template>
                    </div>
                </div>

                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-2.5" style="grid-column: span 3" x-show="aid">
                    <div>
                        <h3 class="text-[16px] font-bold text-ink">Assistance received</h3>
                        <p class="mt-0.5 text-[12.5px] text-[#4f6157]">From every office, for residents of this barangay.</p>
                    </div>
                    <div class="flex-1 flex flex-col justify-between gap-2.5">
                        <template x-for="p in (aid ? aid.by_program : []).slice(0, 5)" :key="p.program">
                            <div class="flex justify-between gap-2 py-2 border-b border-brand-600/[.08] text-[13px]">
                                <span class="min-w-0"><span class="block font-semibold text-ink truncate" x-text="p.program"></span><span class="text-[12px] text-[#4f6157]" x-text="Number(p.amount_released) ? pesoTile(p.amount_released) : 'In kind'"></span></span>
                                <span class="font-extrabold text-ink tabular-nums" x-text="num(p.served)"></span>
                            </div>
                        </template>
                        <p x-show="aid && !aid.by_program.length" class="flex-1 grid place-content-center py-6 text-center text-sm text-ink-muted">No assistance completed in this period.</p>
                    </div>
                </div>

                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-2.5" style="grid-column: span 5" x-show="people">
                    <h3 class="text-[16px] font-bold text-ink">Records to look after</h3>
                    <div class="flex-1 flex flex-col gap-2.5">
                        <template x-for="r in [
                            { key: 'accounts', label: 'Portal accounts waiting for verification', value: people ? people.accounts_to_verify : 0, icon: 'badge-check', tone: 'bg-violet-100 text-violet-700', href: '{{ route('admin.constituents') }}?tab=citizen-verification' },
                            { key: 'profiles', label: 'Resident profiles waiting for review', value: people ? people.profiles_to_review : 0, icon: 'user-round-search', tone: 'bg-[#dcede0] text-brand-600', href: '{{ route('admin.constituents') }}' },
                            { key: 'dq', label: 'Data quality issues open', value: people ? people.data_quality_open : 0, icon: 'triangle-alert', tone: 'bg-rose-100 text-rose-700', href: '{{ route('admin.constituents') }}?tab=data-quality' },
                            { key: 'new', label: 'Accounts registered in the period', value: people ? people.accounts_registered_in_period : 0, icon: 'user-plus', tone: 'bg-teal-100 text-teal-700', href: '{{ route('admin.constituents') }}' },
                        ]" :key="r.key">
                            <a :href="r.href" class="flex-1 flex items-center gap-3 p-3 rounded-xl bg-white border border-[#edf0ed] hover:border-brand-200 transition-colors">
                                <span class="w-[38px] h-[38px] rounded-xl grid place-items-center shrink-0" :class="r.tone"><i :data-lucide="r.icon" class="w-[18px] h-[18px]"></i></span>
                                <span class="flex-1 min-w-0 text-[13.5px] font-semibold leading-[1.35] text-ink" x-text="r.label"></span>
                                <span class="text-[20px] font-extrabold text-ink tabular-nums" x-text="num(r.value)"></span>
                            </a>
                        </template>
                        <div class="mt-1 rounded-xl bg-brand-50 px-3.5 py-3">
                            <div class="flex justify-between text-[13px]"><span class="font-bold text-ink">Households profiled</span><span class="font-bold tabular-nums" x-text="people && people.households_profiled_pct !== null ? people.households_profiled_pct + '%' : '—'"></span></div>
                            <div class="mt-2 h-2 rounded-full bg-white overflow-hidden"><div class="h-full rounded-full bg-[linear-gradient(90deg,#2e8b3a,#4ade80)]" :style="'width:' + Math.min(100, (people && people.households_profiled_pct) || 0) + '%'"></div></div>
                        </div>
                    </div>
                </div>

                <div class="is-full surface-glass rounded-[14px] p-5 flex flex-col gap-3" style="grid-column: span 4" x-show="trend.series.length">
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <h3 class="text-[16px] font-bold text-ink">Twelve months</h3>
                        <p class="flex gap-3 text-[12.5px] font-semibold text-[#4f6157]">
                            <span x-show="data.trend && data.trend.documents" class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-[3px] bg-[#14b8a6]"></span>Certificates</span>
                            <span x-show="data.trend && data.trend.assistance" class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-[3px] bg-[#d68a27]"></span>Assistance</span>
                        </p>
                    </div>
                    <x-ui.clay-columns class="min-h-[250px]" data="trendColumns" :initials="true" label="Certificates released and assistance completed in each of the last twelve months" />
                </div>

                <div class="surface-glass rounded-[14px] p-5 flex flex-col gap-2.5" style="grid-column: span 3" x-show="docs">
                    <h3 class="text-[16px] font-bold text-ink">Certificates released</h3>
                    <x-ui.clay-bars rows="docRows.slice(0, 6)" tone="sea" empty="No certificates released in this period." />
                </div>

                {{-- The barangay's printed reports, on one amber strip. --}}
                <div x-show="reports().length" class="is-full flex flex-wrap items-center gap-3.5 rounded-[14px] p-5 bg-[#fff6de] border border-[#ffd873]" style="grid-column: span 12">
                    <span class="w-10 h-10 rounded-xl bg-gold-400 text-ink grid place-items-center shrink-0"><i data-lucide="printer" class="w-5 h-5"></i></span>
                    <h3 class="text-[16px] font-bold text-ink">Printable reports</h3>
                    <p class="flex-[1_1_320px] text-[13px] leading-[1.45] text-[#6e3e0c]">Ready to print in the LGU's report format: prepared by the Barangay Secretary, approved by the Punong Barangay.</p>
                    <a :href="'{{ route('admin.reports') }}?barangay=' + encodeURIComponent(barangay || '')" class="inline-flex items-center justify-center min-h-11 px-[22px] rounded-xl bg-gold-400 hover:bg-gold-300 text-ink text-[14px] font-extrabold transition-colors">Preview and print</a>
                </div>
            </section>

            {{-- The barangay's own account: what waits on the hall and what it did last. --}}
            <div x-show="isHome" class="dash-bento">
                <div class="action-list-host flex flex-col" style="grid-column: span 5"><x-admin.dashboards.action-list x-show="isHome" /></div>
                <div class="is-full flex flex-col" style="grid-column: span 7"><x-admin.dashboards.activity x-show="isHome" /></div>
            </div>
        </div>
    </template>
</div>
