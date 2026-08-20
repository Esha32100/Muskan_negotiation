{{--
    Client-side account store.

    The brief is frontend-only, so there is no database to register against — but
    "register, then the dashboard is yours" still has to be true. localStorage gives
    us a real account that survives a refresh and is readable from every page, which
    is enough to make the whole product behave like it knows who you are.

    Loaded from partials/head.blade.php, before Alpine, so `x-data` components can
    read the account during their own init().

      PropCid.account()            the stored account, or null
      PropCid.save({...})          create or update it
      PropCid.signOut()            forget it
      PropCid.requireAccount()     bounce to /register when signed out
      PropCid.isFresh()            true until the account has any activity
      PropCid.stats()              the numbers a dashboard should show
      PropCid.bump('offersSent')   record an action

    Two account modes:
      fresh  a real new account — every counter starts at zero
      demo   the seeded showcase, so the populated screens stay one click away
--}}
<script>
(function () {
    const KEY = 'propcid.account.v1';

    /* The seeded figures the dashboards used to hardcode. */
    const DEMO_STATS = {
        activeNegotiations: 4,
        offersSent: 11,
        avgSaving: 4.2,
        dealsClosed: 2,
        savedCount: 6,
        meetings: 2,
        messages: 3,
        pending: 4,
        negotiating: 3,
        accepted: 2,
        rejected: 1,
        expired: 1,
    };

    const FRESH_STATS = {
        activeNegotiations: 0,
        offersSent: 0,
        avgSaving: 0,
        dealsClosed: 0,
        savedCount: 0,
        meetings: 0,
        messages: 0,
        pending: 0,
        negotiating: 0,
        accepted: 0,
        rejected: 0,
        expired: 0,
    };

    const initials = (name) => (name || '')
        .split(/\s+/).filter(Boolean).slice(0, 2)
        .map(w => w[0]).join('').toUpperCase() || '?';

    const read = () => {
        try {
            const raw = localStorage.getItem(KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;                       // private mode, or corrupted entry
        }
    };

    const write = (account) => {
        try { localStorage.setItem(KEY, JSON.stringify(account)); } catch (e) { /* non-fatal */ }
        return account;
    };

    window.PropCid = {
        DEMO_STATS,
        FRESH_STATS,

        account: read,

        save(patch = {}) {
            const now = new Date().toISOString();
            const current = read() || {};

            const account = Object.assign({
                name: 'New user',
                email: '',
                role: 'buyer',
                city: '',
                mode: 'fresh',
                registeredAt: now,
                stats: Object.assign({}, FRESH_STATS),
            }, current, patch);

            account.initials = initials(account.name);

            /* Switching to demo mode loads the seeded numbers; fresh zeroes them. */
            if (patch.mode === 'demo') account.stats = Object.assign({}, DEMO_STATS);
            if (patch.mode === 'fresh') account.stats = Object.assign({}, FRESH_STATS);

            return write(account);
        },

        signOut() {
            try { localStorage.removeItem(KEY); } catch (e) { /* non-fatal */ }
        },

        signedIn() { return read() !== null; },

        /* A fresh account is one that has not done anything yet. */
        isFresh() {
            const a = read();
            if (! a) return true;
            const s = a.stats || {};
            return ! (s.offersSent || s.activeNegotiations || s.savedCount || s.dealsClosed);
        },

        stats() {
            const a = read();
            return Object.assign({}, FRESH_STATS, a ? a.stats : {});
        },

        /* Record an action, so the dashboard reflects what the user has actually done. */
        bump(key, by = 1) {
            const a = read();
            if (! a) return null;
            a.stats = Object.assign({}, FRESH_STATS, a.stats);
            a.stats[key] = (a.stats[key] || 0) + by;
            return write(a);
        },

        /*
         * Gate. Called by the dashboard shell: with no account there is nothing
         * personal to show, so send them to register rather than showing someone
         * else's numbers.
         */
        requireAccount() {
            if (read()) return true;
            const back = window.location.pathname + window.location.search;
            window.location.replace('{{ route('auth.register') }}?next=' + encodeURIComponent(back) + '&gate=1');
            return false;
        },
    };
})();
</script>
