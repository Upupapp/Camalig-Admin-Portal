{{-- Recent activity, on every dashboard view: the audit entries GET
     /admin/dashboard sends (dash, the Overview's x-data, the parent of every
     view). An account that cannot open Audit Logs gets only its own actions
     (activities_scope own, 18 Nov): "Your recent activity", and no View All
     to a page it cannot open.
     Camalig design (Dec 2026): a table (Who, What happened, Module, When)
     with a module filter and a View All button. --}}
<div {{ $attributes->merge(['class' => 'flex flex-col']) }} x-data="{ actModule: 'all' }">
    <x-ui.card class="h-full flex flex-col gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <h3 class="text-[16px] font-bold text-ink" x-text="activityTitle">Recent activity</h3>
            <select x-model="actModule" aria-label="Filter activity by module" class="ml-auto h-[34px] pl-2.5 pr-8 rounded-lg border border-line bg-white text-[12.5px] font-semibold text-ink cursor-pointer">
                <option value="all">All modules</option>
                <template x-for="m in [...new Set((dash?.activities || []).map((a) => moduleLabel(a.module)).filter(Boolean))]" :key="m">
                    <option :value="m" x-text="m"></option>
                </template>
            </select>
            <a x-show="mayAudit" x-cloak href="{{ route('admin.audit-logs') }}" class="h-[34px] px-3 inline-flex items-center rounded-lg bg-brand-600 text-white text-[12.5px] font-bold hover:bg-brand-700 transition-colors">View All</a>
        </div>
        <div class="overflow-x-auto">
            <div class="min-w-[560px]">
                <div aria-hidden="true" class="grid grid-cols-[minmax(0,1.25fr)_minmax(0,2fr)_minmax(0,.9fr)_minmax(0,.7fr)] gap-3 px-3 py-2.5 rounded-lg bg-brand-100 text-[12px] font-semibold text-ink-body">
                    <span>Who</span><span>What happened</span><span>Module</span><span class="text-right">When</span>
                </div>
                <ol class="list-none m-0 p-0" aria-label="Recent activity">
                    <template x-for="(activity, i) in (dash?.activities || []).filter((a) => actModule === 'all' || moduleLabel(a.module) === actModule).slice(0, 6)" :key="i">
                        <li class="grid grid-cols-[minmax(0,1.25fr)_minmax(0,2fr)_minmax(0,.9fr)_minmax(0,.7fr)] gap-3 items-center px-3 py-2.5 border-b border-line text-[13px] hover:bg-well transition-colors">
                            <span class="flex items-center gap-2.5 min-w-0 font-bold text-ink">
                                <span class="w-[30px] h-[30px] rounded-lg bg-brand-100 grid place-items-center text-brand-600 shrink-0"><i :data-lucide="activityIcon(activity)" class="w-[15px] h-[15px]"></i></span>
                                <span class="truncate" x-text="activity.actor || 'System'"></span>
                            </span>
                            {{-- In words: a failed sign-in read 'null — auth.login_failed' (QA run 2026-10-05). --}}
                            <span class="text-ink-body break-words" x-text="[activity.summary || activity.action, activity.target].filter(Boolean).join(' · ')"></span>
                            <span><span class="px-2 py-[3px] rounded-md bg-well text-[11.5px] font-bold text-brand-600 whitespace-nowrap" x-text="moduleLabel(activity.module)"></span></span>
                            <span class="text-right text-ink-muted whitespace-nowrap" x-text="activity.at ? new Date(activity.at).toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' }) : ''"></span>
                        </li>
                    </template>
                    <li x-show="dash && !(dash.activities || []).filter((a) => actModule === 'all' || moduleLabel(a.module) === actModule).length" class="px-4 py-6 text-center">
                        <span class="block text-[13.5px] font-bold text-ink">No recent activity.</span>
                        <span class="block mt-1 text-[12px] text-ink-muted">What you and your team do in the portal shows here.</span>
                    </li>
                    <li x-show="!dash" class="space-y-3 py-3">
                        <x-ui.skeleton class="h-4 w-3/4" /><x-ui.skeleton class="h-4 w-2/3" /><x-ui.skeleton class="h-4 w-1/2" />
                    </li>
                </ol>
            </div>
        </div>
    </x-ui.card>
</div>
