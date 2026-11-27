// Admin-only behaviour. Kept tiny and free of inline handlers so the Content-Security-Policy can stay strict.

// <form data-confirm="Are you sure?"> asks before submitting (deletes etc.)
document.addEventListener('submit', (event) => {
    const message = event.target instanceof HTMLFormElement ? event.target.getAttribute('data-confirm') : null;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// <input type="file" data-preview="#target"> shows thumbnails of the chosen images before saving.
document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    const target = document.querySelector(input.getAttribute('data-preview'));
    if (!target) return;

    input.addEventListener('change', () => {
        target.innerHTML = '';
        Array.from(input.files || []).forEach((file) => {
            if (!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.className = 'h-20 w-20 rounded-lg border border-stone-200 object-cover';
            img.onload = () => URL.revokeObjectURL(img.src);
            target.appendChild(img);
        });
    });
});
