/**
 * Navigasi mobile.
 */
const navToggle = document.querySelector('[data-nav-toggle]');
const navMenu = document.querySelector('[data-nav-menu]');

if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
        const isOpen = navMenu.classList.toggle('hidden') === false;
        navToggle.setAttribute('aria-expanded', String(isOpen));
    });
}

/**
 * Filter status dan pencarian judul event.
 */
const eventGrid = document.querySelector('[data-event-grid]');

if (eventGrid) {
    const cards = [...eventGrid.querySelectorAll('[data-event-card]')];
    const filterButtons = [...document.querySelectorAll('[data-event-filter]')];
    const searchInput = document.querySelector('[data-event-search]');
    const emptyState = document.querySelector('[data-event-empty]');
    let activeStatus = 'semua';

    const applyEventFilters = () => {
        const keyword = (searchInput?.value ?? '').trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach((card) => {
            const matchesStatus = activeStatus === 'semua' || card.dataset.status === activeStatus;
            const matchesKeyword = card.dataset.title.toLowerCase().includes(keyword);
            const isVisible = matchesStatus && matchesKeyword;

            card.classList.toggle('hidden', !isVisible);
            visibleCount += isVisible ? 1 : 0;
        });

        emptyState?.classList.toggle('hidden', visibleCount > 0);
    };

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeStatus = button.dataset.eventFilter;

            filterButtons.forEach((other) => {
                const isActive = other === button;
                const inactiveClass = other.dataset.inactiveClass || 'text-ink';

                other.setAttribute('aria-pressed', String(isActive));
                other.classList.toggle('bg-ink', isActive);
                other.classList.toggle('text-white', isActive);
                other.classList.toggle('bg-white', !isActive);
                other.classList.toggle(inactiveClass, !isActive);
            });

            applyEventFilters();
        });
    });

    searchInput?.addEventListener('input', applyEventFilters);
}

/**
 * Validasi dasar field sebuah form. Mengembalikan true jika semua valid.
 */
const validateForm = (form) => {
    let isValid = true;
    let firstInvalid = null;

    form.querySelectorAll('input[required]').forEach((input) => {
        const errorElement = form.querySelector(`#${input.id}-error`);
        const value = input.value.trim();
        let message = '';

        if (input.type === 'checkbox') {
            if (!input.checked) {
                message = 'Harap setujui Syarat & Ketentuan dan Kebijakan Privasi.';
            }
        } else if (value === '') {
            message = 'Wajib diisi.';
        } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            message = 'Format email tidak valid.';
        } else if (input.minLength > 0 && value.length < input.minLength) {
            message = `Minimal ${input.minLength} karakter.`;
        } else if (input.dataset.match) {
            const targetInput = form.querySelector(`#${input.dataset.match}`);

            if (targetInput && value !== targetInput.value.trim()) {
                message = 'Konfirmasi kata sandi tidak cocok.';
            }
        }

        input.setAttribute('aria-invalid', String(message !== ''));

        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.toggle('hidden', message === '');
        }

        if (message !== '') {
            isValid = false;
            firstInvalid ??= input;
        }
    });

    firstInvalid?.focus();

    return isValid;
};

/**
 * Form placeholder: validasi dulu, lalu tampilkan status sementara karena backend belum tersedia.
 */
document.querySelectorAll('[data-placeholder-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const notice = form.querySelector('[data-placeholder-notice]');

        if (!validateForm(form)) {
            notice?.classList.add('hidden');

            return;
        }

        if (form.dataset.redirectUrl) {
            window.location.assign(form.dataset.redirectUrl);

            return;
        }

        if (notice) {
            notice.textContent = form.dataset.placeholderForm;
            notice.classList.remove('hidden');
        }
    });

    form.querySelectorAll('input[required]').forEach((input) => {
        const clearError = () => {
            input.setAttribute('aria-invalid', 'false');
            form.querySelector(`#${input.id}-error`)?.classList.add('hidden');
        };

        input.addEventListener('input', clearError);
        input.addEventListener('change', clearError);
    });
});

/**
 * Validasi client-side sebelum submit form ke backend Laravel.
 */
document.querySelectorAll('[data-validate-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!validateForm(form)) {
            event.preventDefault();
        }
    });

    form.querySelectorAll('input[required]').forEach((input) => {
        const clearError = () => {
            input.setAttribute('aria-invalid', 'false');
            form.querySelector(`#${input.id}-error`)?.classList.add('hidden');
        };

        input.addEventListener('input', clearError);
        input.addEventListener('change', clearError);
    });
});

/**
 * Tombol tampilkan/sembunyikan kata sandi.
 */
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(isHidden));
        button.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.querySelector('[data-icon-show]').classList.toggle('hidden', isHidden);
        button.querySelector('[data-icon-hide]').classList.toggle('hidden', !isHidden);
    });
});

/**
 * Tab Login / Register.
 */
document.querySelectorAll('[data-auth-tabs]').forEach((container) => {
    const tabs = [...container.querySelectorAll('[data-auth-tab]')];
    const panels = [...container.querySelectorAll('[data-auth-panel]')];
    const headingElement = document.querySelector('[data-auth-heading]');
    const subtitleElement = document.querySelector('[data-auth-subtitle]');

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            tabs.forEach((other) => {
                const isActive = other === tab;

                other.setAttribute('aria-selected', String(isActive));
                other.classList.toggle('bg-white', isActive);
                other.classList.toggle('text-auth-brand', isActive);
                other.classList.toggle('shadow-xs', isActive);
                other.classList.toggle('text-[#64748B]', !isActive);
            });

            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.authPanel !== tab.dataset.authTab);
            });

            if (headingElement && tab.dataset.heading) {
                headingElement.textContent = tab.dataset.heading;
            }

            if (subtitleElement && tab.dataset.subtitle) {
                subtitleElement.textContent = tab.dataset.subtitle;
            }

            if (tab.dataset.title) {
                document.title = tab.dataset.title;
            }

            if (tab.dataset.url) {
                window.history.replaceState({}, '', tab.dataset.url);
            }
        });
    });
});

/**
 * Dropdown profil pengguna pada dashboard.
 */
const profileToggle = document.querySelector('[data-profile-toggle]');
const profileMenu = document.querySelector('[data-profile-menu]');

if (profileToggle && profileMenu) {
    const closeProfileMenu = () => {
        profileMenu.classList.add('hidden');
        profileToggle.setAttribute('aria-expanded', 'false');
    };

    profileToggle.addEventListener('click', (event) => {
        event.stopPropagation();

        const isOpen = profileMenu.classList.toggle('hidden') === false;
        profileToggle.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', (event) => {
        if (!profileMenu.contains(event.target)) {
            closeProfileMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeProfileMenu();
        }
    });
}

/**
 * Interaktivitas halaman Beli Paket Data: pilih kartu, urutkan paket, dan bawa nomor tujuan ke checkout.
 */
const buyPackageGrid = document.querySelector('[data-buy-package-grid]');

if (buyPackageGrid) {
    const cards = [...buyPackageGrid.querySelectorAll('[data-buy-package-card]')];
    const sortSelect = document.querySelector('[data-package-sort]');
    const phoneInput = document.querySelector('[data-target-phone]');

    const selectCard = (selectedCard) => {
        cards.forEach((card) => {
            const isSelected = card === selectedCard;

            card.dataset.selected = String(isSelected);
            card.classList.toggle('border-[#7E61D5]', isSelected);
            card.classList.toggle('bg-auth-panel', isSelected);
            card.classList.toggle('border-transparent', !isSelected);
            card.classList.toggle('bg-white', !isSelected);
            card.classList.toggle('hover:border-[#7E61D5]/40', !isSelected);
        });
    };

    cards.forEach((card) => {
        card.addEventListener('click', (event) => {
            selectCard(card);

            const cta = event.target.closest('[data-buy-package-cta]');

            if (cta && phoneInput) {
                const phone = phoneInput.value.trim();

                if (phone !== '') {
                    const url = new URL(cta.href, window.location.origin);
                    url.searchParams.set('phone', phone);
                    cta.href = url.toString();
                }
            }
        });
    });

    sortSelect?.addEventListener('change', () => {
        const mode = sortSelect.value;
        const sorted = [...cards].sort((a, b) => {
            if (mode === 'price-asc') {
                return Number(a.dataset.price) - Number(b.dataset.price);
            }
            if (mode === 'price-desc') {
                return Number(b.dataset.price) - Number(a.dataset.price);
            }
            if (mode === 'gb-desc') {
                return Number(b.dataset.gb) - Number(a.dataset.gb);
            }

            return Number(a.dataset.recommended) - Number(b.dataset.recommended);
        });

        sorted.forEach((card) => buyPackageGrid.appendChild(card));
    });
}

/**
 * Interaktivitas halaman Checkout Pembelian Paket Data.
 */
const checkoutForm = document.querySelector('[data-checkout-form]');

if (checkoutForm) {
    const unitPrice = Number(checkoutForm.dataset.unitPrice);
    const unitBonus = Number(checkoutForm.dataset.unitBonus);
    const initialBalance = Number(checkoutForm.dataset.initialBalance);
    const formatId = new Intl.NumberFormat('id-ID');

    const qtyValue = checkoutForm.querySelector('[data-qty-value]');
    const qtyInput = checkoutForm.querySelector('[data-qty-input]');
    const summaryQty = checkoutForm.querySelector('[data-summary-qty]');
    const summarySubtotal = checkoutForm.querySelector('[data-summary-subtotal]');
    const summaryTotal = checkoutForm.querySelector('[data-summary-total]');
    const summaryBonus = checkoutForm.querySelector('[data-summary-bonus]');
    const summaryAfterBalance = checkoutForm.querySelector('[data-summary-after-balance]');
    const payButtonLabel = checkoutForm.querySelector('[data-pay-button-label]');
    const phoneInput = checkoutForm.querySelector('[data-checkout-phone]');
    const editPhoneButton = checkoutForm.querySelector('[data-edit-phone]');
    const paymentOptions = [...checkoutForm.querySelectorAll('[data-payment-option]')];
    const vaBankPanel = checkoutForm.querySelector('[data-va-bank-panel]');
    const notice = checkoutForm.querySelector('[data-checkout-notice]');

    let quantity = 1;
    let selectedMethod = 'QRIS';

    const syncTotals = () => {
        const total = unitPrice * quantity;
        const bonus = unitBonus * quantity;
        const formattedTotal = `Rp${formatId.format(total)}`;

        if (qtyValue) qtyValue.textContent = String(quantity);
        if (qtyInput) qtyInput.value = String(quantity);
        if (summaryQty) summaryQty.textContent = String(quantity);
        if (summarySubtotal) summarySubtotal.textContent = formattedTotal;
        if (summaryTotal) summaryTotal.textContent = formattedTotal;
        if (summaryBonus) summaryBonus.textContent = `+${formatId.format(bonus)} suara`;
        if (summaryAfterBalance) summaryAfterBalance.textContent = formatId.format(initialBalance + bonus);
        if (payButtonLabel) payButtonLabel.textContent = `Bayar ${formattedTotal}`;
    };

    checkoutForm.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
        quantity = Math.max(1, quantity - 1);
        syncTotals();
    });

    checkoutForm.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
        quantity = Math.min(10, quantity + 1);
        syncTotals();
    });

    editPhoneButton?.addEventListener('click', () => {
        if (!phoneInput) {
            return;
        }

        const isReadonly = phoneInput.hasAttribute('readonly');

        if (isReadonly) {
            phoneInput.removeAttribute('readonly');
            phoneInput.focus();
            phoneInput.select();
            editPhoneButton.textContent = 'Simpan';
        } else {
            phoneInput.setAttribute('readonly', 'readonly');
            editPhoneButton.textContent = 'Ubah';
        }
    });

    paymentOptions.forEach((option) => {
        option.addEventListener('click', () => {
            selectedMethod = option.dataset.paymentOption;
            vaBankPanel?.classList.toggle('hidden', selectedMethod !== 'Virtual account');

            paymentOptions.forEach((other) => {
                const isSelected = other === option;
                const radio = other.querySelector('input[type="radio"]');
                const icon = other.querySelector('[data-payment-icon]');
                const circle = other.querySelector('[data-payment-radio]');
                const dot = other.querySelector('[data-payment-dot]');

                if (radio) radio.checked = isSelected;

                other.classList.toggle('border-[#7E61D5]', isSelected);
                other.classList.toggle('bg-auth-panel', isSelected);
                other.classList.toggle('border-transparent', !isSelected);
                other.classList.toggle('bg-auth-bg', !isSelected);

                icon?.classList.toggle('text-auth-brand', isSelected);
                icon?.classList.toggle('text-[#475569]', !isSelected);

                circle?.classList.toggle('border-auth-brand', isSelected);
                circle?.classList.toggle('border-[#64748B]', !isSelected);

                dot?.classList.toggle('hidden', !isSelected);
            });
        });
    });

    checkoutForm.addEventListener('submit', (event) => {
        const phone = (phoneInput?.value ?? '').trim();

        if (phone === '') {
            event.preventDefault();
            phoneInput?.removeAttribute('readonly');
            phoneInput?.focus();
            if (editPhoneButton) editPhoneButton.textContent = 'Simpan';
            if (notice) {
                notice.textContent = 'Harap isi nomor tujuan sebelum membayar.';
                notice.classList.remove('hidden');
            }
        }
    });
}

/**
 * Interaktivitas halaman Detail Event & Voting: pilih kandidat, voting real-time ke DB, & klasemen live.
 */
const eventVotingRoot = document.querySelector('[data-event-voting-root]');

if (eventVotingRoot) {
    const formatId = new Intl.NumberFormat('id-ID');
    const candidateCards = [...eventVotingRoot.querySelectorAll('[data-candidate-card]')];
    const votePanel = eventVotingRoot.querySelector('[data-vote-panel]');
    const voteEndpoint = eventVotingRoot.dataset.voteEndpoint;
    const liveEndpoint = eventVotingRoot.dataset.liveEndpoint;
    const csrfToken = eventVotingRoot.dataset.csrf;

    let maxVotes = Math.max(0, Number(votePanel?.dataset.maxVotes ?? 125));
    let selectedCandidateId = votePanel?.dataset.selectedCandidateId ?? '';
    let selectedCandidateNumber = votePanel?.dataset.selectedCandidateNumber ?? '01';

    const candidateLabel = eventVotingRoot.querySelector('[data-selected-candidate-label]');
    const amountElement = eventVotingRoot.querySelector('[data-vote-amount]');
    const remainingElement = eventVotingRoot.querySelector('[data-remaining-balance]');
    const voteBalanceElement = eventVotingRoot.querySelector('[data-vote-balance]');
    const navbarBalanceElement = document.querySelector('[data-navbar-balance]');
    const submitButton = eventVotingRoot.querySelector('[data-vote-submit]');
    const submitLabel = eventVotingRoot.querySelector('[data-vote-submit-label]');
    const noticeElement = eventVotingRoot.querySelector('[data-vote-notice]');

    const leaderboardTotal = document.querySelector('[data-leaderboard-total]');
    const leaderboardUpdated = document.querySelector('[data-leaderboard-updated]');
    const leaderboardList = document.querySelector('[data-leaderboard-list]');

    let voteAmount = Math.min(25, Math.max(1, maxVotes));
    let selectedLabel = candidateLabel?.textContent.trim() ?? '01 · Nara Prameswari';

    const syncVoteSummary = () => {
        if (maxVotes > 0 && voteAmount > maxVotes) {
            voteAmount = maxVotes;
        }
        if (amountElement) amountElement.textContent = String(voteAmount);
        if (remainingElement) remainingElement.textContent = String(Math.max(0, maxVotes - voteAmount));
        if (voteBalanceElement) voteBalanceElement.textContent = String(maxVotes);
        if (navbarBalanceElement) navbarBalanceElement.textContent = String(maxVotes);
        if (submitLabel) submitLabel.textContent = `Konfirmasi & kirim ${voteAmount} suara`;
    };

    const renderLeaderboard = (payload) => {
        if (!payload || !Array.isArray(payload.candidates)) {
            return;
        }

        if (leaderboardTotal) {
            leaderboardTotal.textContent = formatId.format(payload.total_votes ?? 0);
        }

        if (leaderboardUpdated && payload.updated_at) {
            leaderboardUpdated.textContent = payload.updated_at;
        }

        if (!leaderboardList) {
            return;
        }

        const portraitBgMap = {
            lavender: 'bg-[#E0D1F2]',
            peach: 'bg-[#FBD7B7]',
            lime: 'bg-[#DFEB99]',
        };
        const barBgMap = {
            lavender: 'bg-auth-brand',
            peach: 'bg-[#FCCBB2]',
            lime: 'bg-[#D7F281]',
        };

        leaderboardList.innerHTML = '';

        payload.candidates.forEach((candidate) => {
            const li = document.createElement('li');
            li.className = 'grid items-center gap-4 md:grid-cols-[260px_1fr_56px_110px]';

            const portraitBg = portraitBgMap[candidate.theme] ?? 'bg-[#E0D1F2]';
            const barBg = barBgMap[candidate.theme] ?? 'bg-auth-brand';

            li.innerHTML = `
                <div class="flex items-center gap-4">
                    <span class="w-6 text-[15px] font-extrabold text-auth-brand"></span>
                    <div class="size-[42px] shrink-0 overflow-hidden rounded-xl ${portraitBg}">
                        <img class="h-full w-full object-cover object-top" width="498" height="402">
                    </div>
                    <span class="text-[14px] font-extrabold text-[#0F172A]"></span>
                </div>
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-auth-bg" role="presentation">
                    <div class="h-full rounded-full ${barBg} transition-all duration-300" style="width: ${candidate.percentage}%"></div>
                </div>
                <span class="text-right text-[13.5px] font-extrabold text-[#0F172A]">${candidate.percentage}%</span>
                <span class="text-right text-xs text-[#64748B]">${formatId.format(candidate.votes)} suara</span>
            `;

            const spans = li.querySelectorAll('span');
            spans[0].textContent = candidate.number;
            spans[1].textContent = candidate.name;
            const img = li.querySelector('img');
            img.src = candidate.image;
            img.alt = candidate.name;

            leaderboardList.appendChild(li);
        });
    };

    candidateCards.forEach((card) => {
        card.addEventListener('click', () => {
            selectedCandidateId = card.dataset.candidateId ?? '';
            selectedCandidateNumber = card.dataset.number ?? '01';
            selectedLabel = `${card.dataset.number} · ${card.dataset.name}`;

            if (candidateLabel) {
                candidateLabel.textContent = selectedLabel;
            }

            candidateCards.forEach((other) => {
                const isSelected = other === card;

                other.classList.toggle('border-[#6F52D1]', isSelected);
                other.classList.toggle('border-transparent', !isSelected);
                other.classList.toggle('hover:border-[#6F52D1]/40', !isSelected);

                other.querySelector('[data-selected-badge]')?.classList.toggle('hidden', !isSelected);
                other.querySelector('[data-select-button]')?.classList.toggle('hidden', isSelected);
            });

            noticeElement?.classList.add('hidden');
        });
    });

    eventVotingRoot.querySelector('[data-vote-minus]')?.addEventListener('click', () => {
        voteAmount = Math.max(1, voteAmount - 1);
        syncVoteSummary();
    });

    eventVotingRoot.querySelector('[data-vote-plus]')?.addEventListener('click', () => {
        voteAmount = Math.min(Math.max(1, maxVotes), voteAmount + 1);
        syncVoteSummary();
    });

    submitButton?.addEventListener('click', async () => {
        if (!voteEndpoint) {
            return;
        }

        submitButton.disabled = true;

        try {
            const response = await fetch(voteEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken ?? '',
                },
                body: JSON.stringify({
                    candidate_id: selectedCandidateId ? Number(selectedCandidateId) : null,
                    candidate_number: selectedCandidateNumber,
                    votes: voteAmount,
                }),
            });

            const payload = await response.json();

            if (response.status === 401 && payload.redirect) {
                window.location.assign(payload.redirect);

                return;
            }

            if (!response.ok) {
                if (noticeElement) {
                    noticeElement.textContent = payload.message ?? 'Gagal mengirim suara.';
                    noticeElement.classList.remove('hidden');
                }

                return;
            }

            maxVotes = Number(payload.balance ?? maxVotes);
            voteAmount = Math.min(voteAmount, Math.max(1, maxVotes));
            syncVoteSummary();
            renderLeaderboard(payload);

            if (noticeElement) {
                noticeElement.textContent = payload.message ?? 'Suara berhasil dikirim!';
                noticeElement.classList.remove('hidden');
            }
        } catch {
            if (noticeElement) {
                noticeElement.textContent = 'Terjadi kendala koneksi saat mengirim suara.';
                noticeElement.classList.remove('hidden');
            }
        } finally {
            submitButton.disabled = false;
        }
    });

    if (liveEndpoint) {
        const pollLeaderboard = async () => {
            try {
                const response = await fetch(liveEndpoint, { headers: { Accept: 'application/json' } });

                if (response.ok) {
                    renderLeaderboard(await response.json());
                }
            } catch {
                // Abaikan error jaringan sementara saat polling real-time.
            }
        };

        window.setInterval(pollLeaderboard, 5000);
    }
}

/**
 * Hitung mundur real-time (setiap detik) untuk halaman event voting dan pembayaran demo.
 */
document.querySelectorAll('[data-live-countdown]').forEach((element) => {
    const endsAtIso = element.dataset.endsAt;

    if (!endsAtIso) {
        return;
    }

    const targetTime = new Date(endsAtIso).getTime();

    if (Number.isNaN(targetTime)) {
        return;
    }

    const renderCountdown = () => {
        const remainingSeconds = Math.max(0, Math.floor((targetTime - Date.now()) / 1000));
        const days = Math.floor(remainingSeconds / 86400);
        const hours = Math.floor((remainingSeconds % 86400) / 3600);
        const minutes = Math.floor((remainingSeconds % 3600) / 60);
        const seconds = remainingSeconds % 60;
        const pad = (n) => String(n).padStart(2, '0');

        if (days > 0) {
            element.textContent = `${pad(days)}h : ${pad(hours)}j : ${pad(minutes)}m : ${pad(seconds)}d`;
        } else {
            element.textContent = `${pad(hours)}j : ${pad(minutes)}m : ${pad(seconds)}d`;
        }
    };

    renderCountdown();
    window.setInterval(renderCountdown, 1000);
});

/**
 * Tombol salin nomor Virtual Account pada halaman pembayaran demo.
 */
const copyButton = document.querySelector('[data-copy-button]');
const copyTarget = document.querySelector('[data-copy-target]');

if (copyButton && copyTarget) {
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(copyTarget.textContent.trim());
            const original = copyButton.textContent;
            copyButton.textContent = 'Tersalin!';
            window.setTimeout(() => {
                copyButton.textContent = original;
            }, 1800);
        } catch {
            // Abaikan jika browser membatasi clipboard API.
        }
    });
}

/**
 * Filter status transaksi pada halaman Riwayat Pembelian.
 */
const historyRoot = document.querySelector('[data-history-root]');

if (historyRoot) {
    const filterSelect = historyRoot.querySelector('[data-history-filter]');
    const rows = [...historyRoot.querySelectorAll('[data-history-row]')];
    const emptyState = historyRoot.querySelector('[data-history-empty]');

    filterSelect?.addEventListener('change', () => {
        const selectedStatus = filterSelect.value;
        let visibleCount = 0;

        rows.forEach((row) => {
            const isVisible = selectedStatus === 'semua' || row.dataset.status === selectedStatus;
            row.classList.toggle('hidden', !isVisible);
            visibleCount += isVisible ? 1 : 0;
        });

        emptyState?.classList.toggle('hidden', visibleCount > 0);
    });
}

/**
 * Filter aktivitas masuk dan keluar pada halaman Dompet Suara.
 */
const walletRoot = document.querySelector('[data-wallet-root]');

if (walletRoot) {
    const filterButtons = [...walletRoot.querySelectorAll('[data-wallet-filter]')];
    const rows = [...walletRoot.querySelectorAll('[data-wallet-row]')];
    const emptyState = walletRoot.querySelector('[data-wallet-empty]');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedType = button.dataset.walletFilter;
            let visibleCount = 0;

            filterButtons.forEach((other) => {
                const isActive = other === button;

                other.setAttribute('aria-pressed', String(isActive));
                other.classList.toggle('bg-ink', isActive);
                other.classList.toggle('text-white', isActive);
                other.classList.toggle('bg-white', !isActive);
                other.classList.toggle('text-[#64748B]', !isActive);
                other.classList.toggle('hover:text-[#0F172A]', !isActive);
            });

            rows.forEach((row) => {
                const isVisible = selectedType === 'semua' || row.dataset.type === selectedType;

                row.classList.toggle('hidden', !isVisible);
                row.classList.toggle('border-t', isVisible && visibleCount > 0);
                row.classList.toggle('border-[#EAE7DE]', isVisible && visibleCount > 0);

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            emptyState?.classList.toggle('hidden', visibleCount > 0);
        });
    });
}

/**
 * Interaktivitas halaman Admin Kelola Event & Paket.
 */
const adminEventsRoot = document.querySelector('[data-admin-events-root]');

if (adminEventsRoot) {
    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeAllModals = () => {
        adminEventsRoot.querySelectorAll('[data-modal]').forEach((modal) => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
    };

    adminEventsRoot.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => openModal(button.dataset.modalOpen));
    });

    adminEventsRoot.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', closeAllModals);
    });

    adminEventsRoot.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeAllModals();
            }
        });
    });

    adminEventsRoot.querySelectorAll('[data-edit-candidate]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = adminEventsRoot.querySelector('[data-edit-candidate-form]');
            if (form) form.action = button.dataset.action ?? '';
            const nameInput = adminEventsRoot.querySelector('[data-edit-candidate-name]');
            const bioInput = adminEventsRoot.querySelector('[data-edit-candidate-bio]');
            const themeSelect = adminEventsRoot.querySelector('[data-edit-candidate-theme]');
            if (nameInput) nameInput.value = button.dataset.name ?? '';
            if (bioInput) bioInput.value = button.dataset.bio ?? '';
            if (themeSelect) themeSelect.value = button.dataset.theme ?? 'lavender';
            openModal('modal-edit-candidate');
        });
    });

    adminEventsRoot.querySelectorAll('[data-edit-package]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = adminEventsRoot.querySelector('[data-edit-package-form]');
            if (form) form.action = button.dataset.action ?? '';
            const gbInput = adminEventsRoot.querySelector('[data-edit-package-gb]');
            const durationInput = adminEventsRoot.querySelector('[data-edit-package-duration]');
            const priceInput = adminEventsRoot.querySelector('[data-edit-package-price]');
            const bonusInput = adminEventsRoot.querySelector('[data-edit-package-bonus]');
            if (gbInput) gbInput.value = button.dataset.gb ?? '';
            if (durationInput) durationInput.value = button.dataset.duration ?? '30 hari';
            if (priceInput) priceInput.value = button.dataset.price ?? '';
            if (bonusInput) bonusInput.value = button.dataset.bonus ?? '';
            openModal('modal-edit-package');
        });
    });
}

/**
 * Pencarian, filter event/kandidat, dan ekspor CSV pada halaman Admin Audit Voting.
 */
const adminAuditRoot = document.querySelector('[data-admin-audit-root]');

if (adminAuditRoot) {
    const searchInput = adminAuditRoot.querySelector('[data-audit-search]');
    const eventSelect = adminAuditRoot.querySelector('[data-audit-event]');
    const candidateSelect = adminAuditRoot.querySelector('[data-audit-candidate]');
    const rows = [...adminAuditRoot.querySelectorAll('[data-audit-row]')];
    const emptyState = adminAuditRoot.querySelector('[data-audit-empty]');
    const summaryElement = adminAuditRoot.querySelector('[data-audit-summary]');
    const exportButton = adminAuditRoot.querySelector('[data-audit-export]');

    const applyAuditFilters = () => {
        const keyword = (searchInput?.value ?? '').trim().toLowerCase();
        const selectedEvent = eventSelect?.value ?? 'Semua event';
        const selectedCandidate = candidateSelect?.value ?? 'Semua kandidat';
        let visibleCount = 0;

        rows.forEach((row) => {
            const matchesKeyword =
                keyword === '' ||
                row.dataset.voter.toLowerCase().includes(keyword) ||
                row.dataset.email.toLowerCase().includes(keyword);
            const matchesEvent = selectedEvent === 'Semua event' || row.dataset.event === selectedEvent;
            const matchesCandidate =
                selectedCandidate === 'Semua kandidat' || row.dataset.candidate === selectedCandidate;

            const isVisible = matchesKeyword && matchesEvent && matchesCandidate;
            row.classList.toggle('hidden', !isVisible);
            visibleCount += isVisible ? 1 : 0;
        });

        emptyState?.classList.toggle('hidden', visibleCount > 0);

        if (summaryElement) {
            if (keyword === '' && selectedEvent === 'Community Heroes 2026' && selectedCandidate === 'Semua kandidat') {
                summaryElement.textContent = 'Menampilkan 1–5 dari 962 transaksi';
            } else {
                summaryElement.textContent = `Menampilkan ${visibleCount} transaksi sesuai filter`;
            }
        }
    };

    searchInput?.addEventListener('input', applyAuditFilters);
    eventSelect?.addEventListener('change', applyAuditFilters);
    candidateSelect?.addEventListener('change', applyAuditFilters);

    exportButton?.addEventListener('click', () => {
        const escapeCsv = (value) => `"${String(value).replaceAll('"', '""')}"`;
        const visibleRows = rows.filter((row) => !row.classList.contains('hidden'));
        const csvLines = [
            ['Pemilih', 'Email', 'Waktu', 'Event', 'Kandidat', 'Suara'].map(escapeCsv).join(','),
            ...visibleRows.map((row) =>
                [
                    row.dataset.voter,
                    row.dataset.email,
                    row.dataset.time,
                    row.dataset.event,
                    row.dataset.candidate,
                    row.dataset.votes,
                ]
                    .map(escapeCsv)
                    .join(','),
            ),
        ];

        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'audit-voting-gasvote.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    });
}

/**
 * Interaktivitas halaman Profil & Pengaturan Akun Pengguna.
 */
const profileRoot = document.querySelector('[data-profile-root]');

if (profileRoot) {
    const noticeElement = profileRoot.querySelector('[data-profile-notice]');
    const infoForm = profileRoot.querySelector('[data-profile-info-form]');
    const passwordForm = profileRoot.querySelector('[data-profile-password-form]');

    const showProfileNotice = (message) => {
        if (!noticeElement) {
            return;
        }

        noticeElement.textContent = message;
        noticeElement.classList.remove('hidden');
    };

    profileRoot.querySelectorAll('[data-profile-toggle-switch]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const nextState = toggle.getAttribute('aria-checked') !== 'true';
            const thumb = toggle.querySelector('[data-switch-thumb]');

            toggle.setAttribute('aria-checked', String(nextState));
            toggle.classList.toggle('bg-auth-brand', nextState);
            toggle.classList.toggle('bg-[#CBD5E1]', !nextState);

            thumb?.classList.toggle('translate-x-[20px]', nextState);
            thumb?.classList.toggle('translate-x-0', !nextState);
        });
    });

    infoForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        showProfileNotice('Perubahan informasi pribadi disimpan (mode pratinjau desain).');
    });

    infoForm?.addEventListener('reset', () => {
        noticeElement?.classList.add('hidden');
    });

    passwordForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const newPasswordInput = passwordForm.querySelector('#new-password');
        const value = (newPasswordInput?.value ?? '').trim();

        if (value.length < 8) {
            showProfileNotice('Kata sandi baru minimal 8 karakter.');
            newPasswordInput?.focus();

            return;
        }

        showProfileNotice('Kata sandi baru siap diperbarui (mode pratinjau desain).');
        if (newPasswordInput) newPasswordInput.value = '';
    });

    profileRoot.querySelectorAll('[data-profile-action]').forEach((button) => {
        button.addEventListener('click', () => {
            showProfileNotice(button.dataset.profileAction);
        });
    });
}

/**
 * Interaktivitas halaman Profil & Keamanan Pengelola (Admin).
 */
const adminProfileRoot = document.querySelector('[data-admin-profile-root]');

if (adminProfileRoot) {
    const noticeElement = adminProfileRoot.querySelector('[data-admin-profile-notice]');
    const passwordToggle = adminProfileRoot.querySelector('[data-admin-password-toggle]');
    const passwordPanel = adminProfileRoot.querySelector('[data-admin-password-panel]');
    const passwordCancel = adminProfileRoot.querySelector('[data-admin-password-cancel]');

    const showAdminProfileNotice = (message) => {
        if (!noticeElement) {
            return;
        }

        noticeElement.textContent = message;
        noticeElement.classList.remove('hidden');
    };

    passwordToggle?.addEventListener('click', () => {
        if (!passwordPanel) {
            return;
        }

        const isOpen = passwordPanel.classList.toggle('hidden') === false;
        passwordToggle.setAttribute('aria-expanded', String(isOpen));
    });

    passwordCancel?.addEventListener('click', () => {
        passwordPanel?.classList.add('hidden');
        passwordToggle?.setAttribute('aria-expanded', 'false');
    });

    adminProfileRoot.querySelectorAll('[data-admin-profile-action]').forEach((button) => {
        button.addEventListener('click', () => {
            showAdminProfileNotice(button.dataset.adminProfileAction);
        });
    });
}

