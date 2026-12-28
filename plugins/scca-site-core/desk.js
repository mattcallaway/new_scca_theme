(function () {
    'use strict';
    const all = document.getElementById('desk-all');
    if (all) {
        const boxes = Array.from(all.form.querySelectorAll('input[name="ids[]"]'));
        const button = all.form.querySelector('button');
        function sync() {
            const count = boxes.filter(b => b.checked).length;
            all.indeterminate = count > 0 && count < boxes.length;
            all.checked = count > 0 && count === boxes.length;
            button.disabled = !count;
            button.textContent = count ? 'Review selected (' + count + ')' : 'Review selected';
        }
        all.addEventListener('change', () => { boxes.forEach(b => b.checked = all.checked); sync(); });
        boxes.forEach(b => b.addEventListener('change', sync));
        window.addEventListener('pageshow', sync);
        sync();
    }
    // Relocate only recognized marketing prompts. Other notifications stay in place.
    window.addEventListener('load', function () {
        const promos = Array.from(document.querySelectorAll('#wpbody-content .notice')).filter(el =>
            !el.matches('.notice-error,.notice-warning,.inline,[role=alert]') &&
            /enjoying WPCode|set up website analytics to see audience insights|AccessiYes.{0,180}review/is.test(el.textContent));
        if (!promos.length) return;
        const group = document.createElement('details');
        group.id = 'scca-promos';
        const label = document.createElement('summary');
        label.textContent = 'Other plugin prompts (' + promos.length + ')';
        group.appendChild(label);
        document.querySelector('#wpbody-content .wrap').appendChild(group);
        promos.forEach(el => group.appendChild(el));
    });
})();
