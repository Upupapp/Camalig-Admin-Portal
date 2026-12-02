{{-- The loading screen before the sign-in (Camalig design, Dec 2026): Mayon
     across Sumlang Lake fills the screen, the portal's name sits on a light
     scrim at the top and a white loading line runs at the bottom. Shown once
     per browser session; it leaves when the page has loaded and has been up at
     least 3 s (owner, 2026-12-02). Without JavaScript a CSS animation fades it
     out on its own after 4 s, so it can never cover the page. --}}
<div
    x-data="{
        show: true,
        init() {
            let seen = false;
            try { seen = sessionStorage.getItem('camalig.splash') === '1'; } catch (e) {}
            if (seen) { this.show = false; return; }
            const started = performance.now();
            const leave = () => setTimeout(() => {
                this.show = false;
                try { sessionStorage.setItem('camalig.splash', '1'); } catch (e) {}
            }, Math.max(0, 3000 - (performance.now() - started)));
            document.readyState === 'complete' ? leave() : window.addEventListener('load', leave, { once: true });
        },
    }"
    x-show="show"
    x-transition:leave="transition-opacity duration-[400ms] ease-exit"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="splash fixed inset-0 z-[300] overflow-hidden flex flex-col items-center bg-[#cfe6ef] bg-cover bg-no-repeat bg-[center_0%]"
    style="background-image: url('{{ asset('images/camalig/camalig-mayon-lake.jpg') }}')"
    role="status"
    aria-label="Camalig Admin Portal is loading"
>
    <div class="absolute inset-x-0 top-0 h-[340px] bg-[linear-gradient(180deg,rgb(243_248_244/.94)_0%,rgb(243_248_244/.78)_45%,rgb(243_248_244/0)_100%)]" aria-hidden="true"></div>
    <div class="relative px-6 pt-16 flex flex-col items-center text-center">
        <p class="text-[34px] sm:text-[56px] font-extrabold leading-[1.05] tracking-[-.03em] text-ink">Camalig Admin Portal</p>
        <p class="mt-2.5 text-[18px] font-semibold text-[#1f4a3a]">Municipality of Camalig, Albay</p>
    </div>

    <div class="absolute inset-x-0 bottom-0 h-[280px] bg-[linear-gradient(180deg,rgb(6_24_28/0),rgb(6_24_28/.72))]" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-14 flex flex-col items-center gap-3">
        <div role="progressbar" aria-label="Loading the portal" class="relative w-[280px] h-1 rounded-full overflow-hidden bg-white/35">
            <div class="splash-run absolute inset-y-0 left-0 w-[30%] rounded-full bg-white"></div>
        </div>
        <p class="text-[15px] font-semibold text-white">Loading the portal…</p>
    </div>
</div>
