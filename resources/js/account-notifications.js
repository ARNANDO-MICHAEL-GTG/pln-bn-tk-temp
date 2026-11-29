document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('accountNotificationModal');

    if (!modal) return;

    // Elemen notifikasi ulang tahun untuk Admin dan Karyawan
    const birthdayList = document.getElementById('birthdayNotificationList');
    const birthdayCount = document.getElementById('birthdayTabCount');
    const birthdayMessage = document.getElementById('birthdayNotificationMessage');
    const birthdayUrl = modal.dataset.birthdayUrl;

    // Elemen notifikasi akun khusus Admin
    const isAdmin = modal.dataset.isAdmin === 'true';

    const badge = document.getElementById('accountNotificationBadge');
    const accountMessage = document.getElementById('accountNotificationMessage');

    const lists = {
        pending: document.getElementById('pendingAccountList'),
        approved: document.getElementById('approvedAccountList'),
        rejected: document.getElementById('rejectedAccountList')
    };

    const counts = {
        pending: document.getElementById('pendingTabCount'),
        approved: document.getElementById('approvedTabCount'),
        rejected: document.getElementById('rejectedTabCount')
    };

    let birthdayTotal = 0;
    let pendingTotal = 0;

    let accounts = {
        pending: [],
        approved: [],
        rejected: []
    };

    function createElement(tag, className, text) {
        const element = document.createElement(tag);

        if (className) element.className = className;
        if (text !== undefined) element.textContent = text;

        return element;
    }

    function updateBadge() {
        if (!badge) return;

        const total = birthdayTotal + (isAdmin ? pendingTotal : 0);

        badge.textContent = total;
        badge.hidden = total < 1;
    }

    // Memuat pemberitahuan ulang tahun untuk semua role
    async function loadBirthdays() {
        birthdayMessage.classList.add('d-none');

        birthdayList.replaceChildren(
            createElement('div', 'text-center text-muted py-4', 'Memuat data ulang tahun...')
        );

        try {
            const response = await fetch(birthdayUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data ulang tahun.');
            }

            const data = await response.json();
            const birthdays = data.birthdays || [];

            birthdayTotal = data.birthday_count ?? birthdays.length;
            birthdayCount.textContent = birthdayTotal;

            updateBadge();

            birthdayList.replaceChildren();

            if (!birthdays.length) {
                birthdayList.appendChild(
                    createElement(
                        'div',
                        'text-center text-muted py-4',
                        'Tidak ada pegawai yang berulang tahun hari ini.'
                    )
                );

                return;
            }

            birthdays.forEach(employee => {
                const card = createElement('div', 'card mb-2');
                const body = createElement(
                    'div',
                    'card-body d-flex align-items-center gap-3'
                );

                const avatar = createElement(
                    'div',
                    'avatar flex-shrink-0'
                );

                const initials = createElement(
                    'span',
                    'avatar-initial rounded-circle bg-label-primary',
                    employee.nama.charAt(0).toUpperCase()
                );

                avatar.appendChild(initials);

                const info = createElement('div', 'flex-grow-1');

                info.appendChild(
                    createElement('h6', 'mb-1', employee.nama)
                );

                info.appendChild(
                    createElement(
                        'div',
                        'text-muted small',
                        `Tanggal lahir: ${employee.tanggal_lahir}`
                    )
                );

                body.append(avatar, info);

                const label = createElement(
                    'span',
                    'badge bg-label-primary',
                    'Hari ini'
                );

                body.appendChild(label);
                card.appendChild(body);
                birthdayList.appendChild(card);
            });

        } catch (error) {
            birthdayList.replaceChildren();
            birthdayMessage.textContent = error.message;
            birthdayMessage.classList.remove('d-none');
        }
    }

    // Fungsi khusus pengelolaan akun Admin
   if (isAdmin) {
    const listUrl = modal.dataset.listUrl;
    const approveUrl = modal.dataset.approveUrl;
    const rejectUrl = modal.dataset.rejectUrl;
    const deleteUrl = modal.dataset.deleteUrl;
    const csrf = modal.dataset.csrf;

        function showAccountMessage(text) {
            accountMessage.textContent = text;
            accountMessage.classList.remove('d-none');
        }

        function hideAccountMessage() {
            accountMessage.textContent = '';
            accountMessage.classList.add('d-none');
        }

        function renderList(status) {
            const container = lists[status];
            const users = accounts[status];

            container.replaceChildren();

            if (!users.length) {
                container.appendChild(
                    createElement(
                        'div',
                        'text-center text-muted py-5',
                        status === 'pending'
                            ? 'Tidak ada pendaftaran yang menunggu persetujuan.'
                            : 'Belum ada akun dalam kategori ini.'
                    )
                );

                return;
            }

            users.forEach(user => {
                const card = createElement('div', 'card mb-3');

                const body = createElement(
                    'div',
                    'card-body d-flex flex-wrap justify-content-between align-items-center gap-3'
                );

                const info = createElement('div', 'flex-grow-1');

                info.appendChild(
                    createElement('h6', 'mb-1', user.name)
                );

                info.appendChild(
                    createElement('div', 'text-muted small', user.email)
                );

                const date = user.created_at
                    ? new Date(user.created_at).toLocaleString('id-ID')
                    : '-';

                info.appendChild(
                    createElement('div', 'text-muted small mt-1', `Terdaftar: ${date}`)
                );

                body.appendChild(info);

                if (status === 'pending') {
                    const actions = createElement('div', 'd-flex gap-2 flex-wrap');

                    const approveButton = createElement(
                        'button',
                        'btn btn-sm btn-success',
                        'Setujui'
                    );

                    approveButton.type = 'button';
                    approveButton.dataset.action = 'approve';
                    approveButton.dataset.id = user.id;

                    const rejectButton = createElement(
                        'button',
                        'btn btn-sm btn-danger',
                        'Tolak'
                    );

                    rejectButton.type = 'button';
                    rejectButton.dataset.action = 'reject';
                    rejectButton.dataset.id = user.id;

                    actions.append(approveButton, rejectButton);
                    body.appendChild(actions);
                } else {
    const actions = createElement('div', 'd-flex gap-2 align-items-center flex-wrap');

    const statusBadge = createElement(
        'span',
        status === 'approved'
            ? 'badge bg-label-success'
            : 'badge bg-label-secondary',
        status === 'approved' ? 'Disetujui' : 'Ditolak'
    );

    const deleteButton = createElement(
        'button',
        'btn btn-sm btn-outline-danger',
        'Hapus Akun'
    );

    deleteButton.type = 'button';
    deleteButton.dataset.action = 'delete';
    deleteButton.dataset.id = user.id;

    actions.append(statusBadge, deleteButton);
    body.appendChild(actions);
}

                card.appendChild(body);
                container.appendChild(card);
            });
        }

        async function loadAccounts() {
            hideAccountMessage();

            Object.values(lists).forEach(container => {
                container.replaceChildren(
                    createElement('div', 'text-center text-muted py-4', 'Memuat data...')
                );
            });

            try {
                const response = await fetch(listUrl, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data notifikasi akun.');
                }

                const data = await response.json();

                accounts = {
                    pending: data.pending || [],
                    approved: data.approved || [],
                    rejected: data.rejected || []
                };

                counts.pending.textContent = accounts.pending.length;
                counts.approved.textContent = accounts.approved.length;
                counts.rejected.textContent = accounts.rejected.length;

                pendingTotal = data.pending_count ?? accounts.pending.length;

                updateBadge();

                renderList('pending');
                renderList('approved');
                renderList('rejected');

            } catch (error) {
                Object.values(lists).forEach(container => {
                    container.replaceChildren();
                });

                showAccountMessage(error.message);
            }
        }

        async function updateAccount(action, id, button) {
    let urlTemplate;
    let method;
    let confirmation;

    if (action === 'approve') {
        urlTemplate = approveUrl;
        method = 'PATCH';
        confirmation = 'Apakah Anda yakin ingin menyetujui akun ini?';
    } else if (action === 'reject') {
        urlTemplate = rejectUrl;
        method = 'PATCH';
        confirmation = 'Apakah Anda yakin ingin menolak akun ini?';
    } else if (action === 'delete') {
        urlTemplate = deleteUrl;
        method = 'DELETE';
        confirmation = 'Apakah Anda yakin ingin menghapus akun ini secara permanen? Data pegawai di menu Employee tidak akan dihapus oleh fitur ini.';
    } else {
        return;
    }

    const url = urlTemplate.replace('__ID__', encodeURIComponent(id));

    if (!window.confirm(confirmation)) return;

    button.disabled = true;
    hideAccountMessage();

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify({})
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Tindakan gagal dilakukan.');
        }

        await loadAccounts();

    } catch (error) {
        showAccountMessage(error.message);
        button.disabled = false;
    }
}

        modal.addEventListener('click', event => {
            const button = event.target.closest('button[data-action]');

            if (!button || button.disabled) return;

            updateAccount(button.dataset.action, button.dataset.id, button);
        });

        // Muat data akun khusus Admin ketika pop-up dibuka
modal.addEventListener('show.bs.modal', loadAccounts);

// Muat data akun otomatis ketika halaman dibuka
loadAccounts();
    }

 // Muat data ulang tahun ketika pop-up dibuka
modal.addEventListener('show.bs.modal', loadBirthdays);

// Muat data ulang tahun otomatis ketika halaman dibuka
loadBirthdays();
});