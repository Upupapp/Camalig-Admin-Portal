{{-- LGU personnel sign-in: the entry point of the Camalig Administrative Portal. --}}
<x-layouts.guest title="LGU Personnel Login" fullscreen :lang-switch="false" variant="signin">
    <div
        x-data="{
            barangayNames: [],
            scope: '',
            scopeSearch: '',
            employeeId: '',
            password: '',
            mfaCode: '',
            // Straight to Employee ID and password: the account already knows
            // its scope, and a list of 21 scopes was the first thing every
            // officer had to get right (live test 2026-10-07, UX-2). The
            // scope step stays reachable only from the chip below, which shows
            // once the server has said which scope this account is.
            step: 'credentials',
            loading: false,
            error: '',
            notice: '',
            scopeLabel(s) { return s === 'Municipal' ? 'Municipal-wide access' : 'Brgy. ' + s; },
            async init() {
                // What the browser or a password manager filled in before the page's
                // scripts ran stays: x-model would otherwise empty the fields (2026-11-12).
                this.employeeId = this.$el.querySelector('[name=employee_id]')?.value || '';
                this.password = this.$el.querySelector('[name=password]')?.value || '';
                try {
                    const result = await $api.get('/barangays');
                    this.barangayNames = (result.data || []).map((b) => b.name);
                } catch { this.barangayNames = []; }
            },
            get filteredScopes() {
                const q = this.scopeSearch.trim().toLowerCase();
                return this.barangayNames.filter(b => !q || b.toLowerCase().includes(q));
            },
            chooseScope(s) {
                this.scope = s;
                this.error = '';
                this.step = 'credentials';
                this.$nextTick(() => this.$refs.employeeId?.focus());
            },
            async submit() {
                if (this.loading) return;
                this.error = '';
                this.notice = '';
                this.loading = true;
                try {
                    const result = await this.$store.session.login(this.employeeId.trim(), this.password, this.mfaCode || null);
                    // The scope chosen in step 1 must be the account's own. The
                    // server scopes the data either way; this tells the officer
                    // which door they are actually signing in through.
                    if (result.scope && this.scope && result.scope !== this.scope) {
                        const chosen = this.scope;
                        await this.$store.session.logout();
                        this.scope = result.scope;
                        this.mfaCode = '';
                        this.step = 'credentials';
                        this.loading = false;
                        this.error = 'This account is assigned to ' + this.scopeLabel(result.scope) + ', not ' + this.scopeLabel(chosen) + '. The scope has been changed above; press Sign In to continue.';
                        return;
                    }
                    if (result.mfaRequired) {
                        this.step = 'mfa';
                        this.loading = false;
                        this.$nextTick(() => this.$refs.mfaCode?.focus());
                        return;
                    }
                    window.location.href = '{{ route('admin.dashboard') }}';
                } catch (err) {
                    this.loading = false;
                    this.error = err.explain ? err.explain('en') : 'Sign in failed.';
                    if (err.code === 'MFA_CODE_INVALID') {
                        this.mfaCode = '';
                        this.$nextTick(() => this.$refs.mfaCode?.focus());
                    }
                }
            },
            // A new code: signing in again without one sends a fresh code
            // (a wrong code no longer does, so the one being typed stays good).
            async resendCode() {
                if (this.loading) return;
                this.error = '';
                this.notice = '';
                this.mfaCode = '';
                this.loading = true;
                try {
                    await this.$store.session.login(this.employeeId.trim(), this.password, null);
                    this.notice = 'A new code has been sent. Codes sent earlier no longer work.';
                    this.$nextTick(() => this.$refs.mfaCode?.focus());
                } catch (err) {
                    this.error = err.explain ? err.explain('en') : 'Could not send a new code.';
                } finally {
                    this.loading = false;
                }
            },
        }"
    >

        {{-- Camalig design (Dec 2026): a greeting and one line under it, then
             the two fields. The seal and the help line sit in the layout. --}}
        <h1 class="mt-11 text-[30px] sm:text-[36px] font-extrabold leading-[1.15] tracking-[-.025em] text-ink">Magandang araw!</h1>
        <p class="mt-3.5 mx-auto max-w-[420px] text-[16px] leading-[1.65] text-ink-muted" x-text="step === 'scope' ? 'First, select your assigned access scope.' : (step === 'mfa' ? 'Enter the 6-digit code sent to confirm it is you.' : (!scope ? 'Sign in to the Camalig Admin Portal to handle requests, assistance and announcements for the people of Camalig.' : 'Signing in to ' + (scope === 'Municipal' ? 'Municipal-wide access.' : 'Brgy. ' + scope + '.')))">Sign in to the Camalig Admin Portal to handle requests, assistance and announcements for the people of Camalig.</p>

        <!-- Step 1: choose access scope (informational only — the server returns the account's real scope) -->
        <div x-show="step === 'scope'" x-cloak class="mt-8 text-left">
            <button
                type="button" @click="chooseScope('Municipal')"
                class="w-full flex items-center gap-3 text-left rounded-xl border border-[#d9e1dc] bg-white hover:border-brand-600 px-4 py-3 mb-2.5 transition-colors"
            >
                <span class="w-9 h-9 rounded-lg bg-brand-100 text-brand-600 grid place-items-center shrink-0"><i data-lucide="landmark" class="w-[18px] h-[18px]"></i></span>
                <span>
                    <span class="block text-[14px] font-bold text-ink">Municipal-wide</span>
                    <span class="block text-[12px] text-ink-muted">Municipal Hall departments and offices</span>
                </span>
            </button>

            <label class="signin-field mb-2.5 !h-[52px]">
                <span class="sr-only">Search your barangay</span>
                <span class="signin-icon"><i data-lucide="search" class="w-[18px] h-[18px]"></i></span>
                <input type="search" x-model="scopeSearch" placeholder="Search your barangay">
                <span class="w-1.5 shrink-0"></span>
            </label>
            <div class="grid grid-cols-2 gap-1.5 max-h-56 overflow-y-auto scrollbar-thin pr-0.5">
                <template x-for="b in filteredScopes" :key="b">
                    <button
                        type="button" @click="chooseScope(b)"
                        class="flex items-center gap-1.5 text-left rounded-lg border border-[#d9e1dc] bg-white hover:border-brand-600 hover:text-brand-700 px-3 py-2.5 text-[13px] font-medium text-ink-body transition-colors"
                    >
                        <span class="shrink-0 text-ink-muted"><i data-lucide="map-pin" class="w-3.5 h-3.5"></i></span><span class="truncate" x-text="b"></span>
                    </button>
                </template>
                <p class="col-span-2 py-6 text-center text-[13px] text-ink-muted" x-show="filteredScopes.length === 0">No barangay matches "<span x-text="scopeSearch"></span>".</p>
            </div>
        </div>

        <!-- Step 2: credentials -->
        <div x-show="step === 'credentials'" class="mt-10 text-left">
            <button
                type="button" x-show="scope" x-cloak @click="step = 'scope'; scope = ''; scopeSearch = ''"
                class="w-full flex items-center justify-between gap-2 rounded-xl bg-brand-50 border border-brand-100 px-4 py-3 mb-4 text-left hover:bg-brand-100 transition-colors"
            >
                <span class="flex items-center gap-2 text-[14px] font-semibold text-ink min-w-0">
                    <span class="shrink-0 text-brand-600"><i :data-lucide="scope === 'Municipal' ? 'landmark' : 'map-pin'" class="w-4 h-4"></i></span>
                    <span class="truncate" x-text="scope === 'Municipal' ? 'Municipal-wide' : 'Brgy. ' + scope"></span>
                </span>
                <span class="text-[12.5px] font-semibold text-brand-600 flex items-center gap-0.5 shrink-0">Change <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></span>
            </button>

            <form @submit.prevent="submit">
                <label class="signin-field" for="employee_id">
                    <span class="sr-only">Employee ID</span>
                    <span class="signin-icon"><i data-lucide="id-card" class="w-[19px] h-[19px]"></i></span>
                    <input id="employee_id" name="employee_id" type="text" placeholder="Employee ID" autocomplete="username" required
                        class="uppercase tracking-[.02em] placeholder:normal-case placeholder:tracking-normal" x-model="employeeId" x-ref="employeeId">
                    <span class="w-1.5 shrink-0"></span>
                </label>

                <label class="signin-field mt-[18px]" for="password" x-data="passwordField">
                    <span class="sr-only">Password</span>
                    <span class="signin-icon"><i data-lucide="lock" class="w-[18px] h-[18px]"></i></span>
                    <input :type="visible ? 'text' : 'password'" name="password" id="password" placeholder="Password" autocomplete="current-password" required x-model="password">
                    <button type="button" class="signin-eye" @click="toggle" :aria-pressed="visible ? 'true' : 'false'" :aria-label="visible ? 'Hide password' : 'Show password'">
                        <span x-show="!visible"><i data-lucide="eye" class="w-5 h-5"></i></span>
                        <span x-show="visible" x-cloak><i data-lucide="eye-off" class="w-5 h-5"></i></span>
                    </button>
                </label>

                <div class="flex justify-end mt-4">
                    <button type="button" @click="error = ''; notice = 'The ICT Office resets personnel passwords. Call the Municipal Hall at (052) 484-1931 or visit the office.'" class="text-[15px] font-semibold text-brand-600 hover:underline underline-offset-[3px]">Forgot password?</button>
                </div>

                <div x-show="error" x-cloak class="mt-4 flex items-center gap-2.5 rounded-xl bg-rose-50 border border-rose-100 px-4 py-3">
                    <span class="shrink-0 text-rose-500"><i data-lucide="circle-alert" class="w-4 h-4"></i></span>
                    <p class="text-[13px] text-rose-700" x-text="error"></p>
                </div>
                <div x-show="notice" x-cloak class="mt-4 flex items-start gap-2.5 rounded-xl bg-brand-50 border border-brand-100 px-4 py-3">
                    <span class="shrink-0 mt-px text-brand-600"><i data-lucide="info" class="w-4 h-4"></i></span>
                    <p class="text-[13px] leading-snug text-ink-body" x-text="notice"></p>
                </div>

                <button
                    type="submit"
                    class="mt-9 w-full h-[60px] inline-flex items-center justify-center gap-2 rounded-[14px] bg-brand-600 hover:bg-brand-700 text-white text-[16px] font-bold shadow-[0_12px_26px_rgb(47_106_79/.28)] transition-colors focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-200 disabled:opacity-60 disabled:pointer-events-none"
                    :disabled="loading"
                >
                    <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="loading ? 'Checking your details…' : 'Log in'">Log in</span>
                </button>
            </form>
        </div>

        <!-- Step 3: MFA challenge (super_admin, municipal_admin — see PersonnelAccount::mfaRequired()) -->
        <div x-show="step === 'mfa'" x-cloak class="mt-10 text-left">
            <form @submit.prevent="submit">
                <label class="signin-field" for="mfa_code">
                    <span class="sr-only">6-digit code</span>
                    <span class="signin-icon"><i data-lucide="shield-check" class="w-[19px] h-[19px]"></i></span>
                    <input id="mfa_code" name="mfa_code" type="text" inputmode="numeric" autocomplete="one-time-code" placeholder="000000" maxlength="6" required
                        class="text-center tracking-[.4em] tabular-nums" x-model="mfaCode" x-ref="mfaCode">
                    <span class="w-1.5 shrink-0"></span>
                </label>

                <div x-show="error" x-cloak class="mt-4 flex items-center gap-2.5 rounded-xl bg-rose-50 border border-rose-100 px-4 py-3">
                    <span class="shrink-0 text-rose-500"><i data-lucide="circle-alert" class="w-4 h-4"></i></span>
                    <p class="text-[13px] text-rose-700" x-text="error"></p>
                </div>
                <div x-show="notice" x-cloak class="mt-4 flex items-center gap-2.5 rounded-xl bg-brand-50 border border-brand-100 px-4 py-3">
                    <span class="shrink-0 text-brand-600"><i data-lucide="mail-check" class="w-4 h-4"></i></span>
                    <p class="text-[13px] text-ink-body" x-text="notice"></p>
                </div>

                <button
                    type="submit"
                    class="mt-8 w-full h-[60px] inline-flex items-center justify-center gap-2 rounded-[14px] bg-brand-600 hover:bg-brand-700 text-white text-[16px] font-bold shadow-[0_12px_26px_rgb(47_106_79/.28)] transition-colors disabled:opacity-60 disabled:pointer-events-none"
                    :disabled="loading"
                >
                    <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="loading ? 'Checking…' : 'Verify and log in'">Verify and log in</span>
                </button>
                <p class="mt-4 text-center text-[13px] text-ink-muted">
                    Didn't get it, or it expired?
                    <button type="button" @click="resendCode()" :disabled="loading" class="font-semibold text-brand-600 hover:underline disabled:opacity-50">Send a new code</button>
                </p>
            </form>
        </div>

    </div>
</x-layouts.guest>
