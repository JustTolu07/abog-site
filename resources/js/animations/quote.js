// Shared "Request a Quote" modal: opens from any .open-quote-modal button, submits to /quote via fetch.
export function initQuote() {
    const modal = document.getElementById('quote-modal');
    if (!modal) return;

    const dialog = modal.firstElementChild;
    const form = document.getElementById('quote-modal-form');
    const success = document.getElementById('quote-success-notice');
    const errorBox = document.getElementById('quote-error');
    const submitBtn = document.getElementById('quote-submit');
    const titleEl = document.getElementById('modal-product-title');
    const catEl = document.getElementById('modal-product-category');
    const imgEl = document.getElementById('modal-product-img');
    const nameInput = document.getElementById('quote-product-name');
    const materialWrap = document.getElementById('quote-material-wrap');
    const waLink = document.getElementById('quote-whatsapp');
    const fab = document.getElementById('whatsapp-fab');
    const waBase = waLink ? waLink.href.split('?')[0] : '';
    let lastTrigger = null;
    let isOpen = false;
    modal.inert = true;

    const focusables = () => Array.from(dialog.querySelectorAll('a[href], button:not([disabled]), input:not([type="hidden"]):not([tabindex="-1"]), select, textarea'))
        .filter((el) => el.offsetParent !== null);

    function setError(msg) {
        errorBox.textContent = msg || '';
        errorBox.classList.toggle('hidden', !msg);
    }

    function openModal(btn) {
        lastTrigger = btn;
        const title = btn.getAttribute('data-product-title') || 'General enquiry';
        const cat = btn.getAttribute('data-product-category') || '';
        const img = btn.getAttribute('data-product-img') || '';
        const general = title === 'General enquiry';

        titleEl.textContent = general ? 'Request a quote' : title;
        catEl.textContent = cat;
        nameInput.value = general ? '' : title;
        materialWrap.classList.toggle('hidden', general);
        if (img) { imgEl.src = img; imgEl.classList.remove('hidden'); } else { imgEl.removeAttribute('src'); imgEl.classList.add('hidden'); }
        if (waLink) {
            const text = general ? 'Hello ABog, I would like a quote for my project.' : `Hello ABog, I would like a quote for the ${title}.`;
            waLink.href = `${waBase}?text=${encodeURIComponent(text)}`;
        }

        // Close the mobile menu if the modal was opened from inside it
        const burger = document.getElementById('mobile-menu-toggle');
        if (burger && burger.getAttribute('aria-expanded') === 'true') burger.click();

        setError('');
        form.classList.remove('hidden');
        success.classList.add('hidden');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.inert = false;
        modal.setAttribute('aria-hidden', 'false');
        fab?.classList.add('hidden');
        window.__lenis?.stop();
        document.documentElement.style.overflow = 'hidden';
        isOpen = true;
        setTimeout(() => document.getElementById('quote-name')?.focus(), 50);
    }

    function closeModal() {
        if (!isOpen) return;
        isOpen = false;
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.setAttribute('aria-hidden', 'true');
        modal.inert = true;
        fab?.classList.remove('hidden');
        window.__lenis?.start();
        document.documentElement.style.overflow = '';
        lastTrigger?.focus?.();
    }

    document.querySelectorAll('.open-quote-modal').forEach((btn) => {
        btn.addEventListener('click', (e) => { e.preventDefault(); openModal(btn); });
    });
    document.getElementById('close-quote-modal')?.addEventListener('click', closeModal);
    modal.querySelectorAll('[data-close-quote]').forEach((b) => b.addEventListener('click', closeModal));
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

    window.addEventListener('keydown', (e) => {
        if (!isOpen) return;
        if (e.key === 'Escape') { closeModal(); return; }
        if (e.key === 'Tab') {
            const items = focusables();
            if (!items.length) return;
            const first = items[0], last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        setError('');
        const name = form.elements.name.value.trim();
        const email = form.elements.email.value.trim();
        const phone = form.elements.phone.value.trim();
        if (!name) { setError('Please tell us your name.'); form.elements.name.focus(); return; }
        if (!email && !phone) { setError('Please add a phone number or an email so we can reach you.'); form.elements.phone.focus(); return; }

        submitBtn.disabled = true;
        const label = submitBtn.textContent;
        submitBtn.textContent = 'Sending…';
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: new FormData(form),
            });
            if (res.status === 422) {
                const data = await res.json();
                setError(Object.values(data.errors || {}).flat().join(' ') || 'Please check your details and try again.');
            } else if (res.status === 429) {
                setError('Too many attempts. Please wait a minute, or message us on WhatsApp.');
            } else if (!res.ok) {
                throw new Error('bad status');
            } else {
                form.reset();
                form.classList.add('hidden');
                success.classList.remove('hidden');
                success.focus();
                window.gtag?.('event', 'generate_lead', { value: 1 });
                window.fbq?.('track', 'Lead');
            }
        } catch (err) {
            setError('Sorry, something went wrong. Please try again, or reach us on WhatsApp or by phone.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = label;
        }
    });
}
