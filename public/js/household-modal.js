(function () {
    const modalEl = document.getElementById('householdModal');
    if (!modalEl) { return; }

    const $ = function (id) { return document.getElementById(id); };
    const modal = new bootstrap.Modal(modalEl);

    function reset() {
        $('householdTitle').textContent = 'Loading…';
        $('hhAddress').textContent = '—';
        $('hhContact').textContent = '—';
        $('hhRisk').textContent = '';
        $('hhRisk').className = 'risk-pill';
        $('hhMembersTitle').textContent = 'Registered Household Members';
        $('hhRows').replaceChildren();
        $('householdError').classList.add('d-none');
    }

    function render(d) {
        $('householdTitle').textContent = d.title;
        $('hhAddress').textContent = d.address;
        $('hhContact').textContent = d.contact;

        const risk = $('hhRisk');
        risk.textContent = d.risk + ' risk';
        risk.className = 'risk-pill risk-pill-' + d.risk.toLowerCase();

        const n = d.members.length;
        $('hhMembersTitle').textContent =
            'Registered Household Members (' + n + (n === 1 ? ' individual' : ' individuals') + ')';

        const tbody = $('hhRows');
        tbody.replaceChildren();
        d.members.forEach(function (m) {
            const tr = document.createElement('tr');
            [m.name, m.age, m.gender, m.occupation, m.needs].forEach(function (value, i) {
                const td = document.createElement('td');
                td.textContent = value;
                if (i === 0) { td.className = 'cell-strong'; }
                tr.appendChild(td);
            });
            tbody.appendChild(tr);
        });
    }

    
    document.addEventListener('click', async function (e) {
        if (e.target.closest('.row-action')) { return; }
        const trigger = e.target.closest('[data-household-url]');
        if (!trigger) { return; }
        e.preventDefault();

        reset();
        modal.show();

        try {
            const res = await fetch(trigger.dataset.householdUrl, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) { throw new Error('Request failed'); }
            render(await res.json());
        } catch (err) {
            $('householdTitle').textContent = 'Household';
            const box = $('householdError');
            box.textContent = 'Could not load this household record. Please try again.';
            box.classList.remove('d-none');
        }
    });
})();