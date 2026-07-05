document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toggle-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const habitId = btn.dataset.habitId;
            const tanggal = btn.dataset.date;

            btn.disabled = true;

            try {
                const res = await fetch('log_toggle.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `habit_id=${encodeURIComponent(habitId)}&tanggal=${encodeURIComponent(tanggal)}`,
                });
                const data = await res.json();

                if (data.success) {
                    // Update tombol
                    if (data.status) {
                        btn.textContent = '✔ Selesai Hari Ini';
                        btn.classList.remove('bg-gray-100', 'text-gray-600');
                        btn.classList.add('bg-emerald-600', 'text-white');
                    } else {
                        btn.textContent = 'Tandai Selesai Hari Ini';
                        btn.classList.remove('bg-emerald-600', 'text-white');
                        btn.classList.add('bg-gray-100', 'text-gray-600');
                    }

                    // Update kotak terakhir di grid kalender (hari ini = kotak paling kanan-bawah)
                    const grid = document.getElementById(`grid-${habitId}`);
                    if (grid) {
                        const lastBox = grid.lastElementChild;
                        if (lastBox) {
                            lastBox.classList.toggle('bg-emerald-500', data.status);
                            lastBox.classList.toggle('bg-gray-200', !data.status);
                        }
                    }

                    // Update teks streak & konsistensi di dalam card
                    const card = document.getElementById(`habit-card-${habitId}`);
                    if (card) {
                        const streakEl = card.querySelector('.text-orange-500');
                        const rateEl = card.querySelector('.text-gray-500');
                        if (streakEl) streakEl.textContent = `🔥 Streak: ${data.streak} hari`;
                        if (rateEl) rateEl.textContent = `Konsistensi: ${data.rate}%`;
                    }
                } else {
                    alert('Gagal menyimpan perubahan. Coba lagi.');
                }
            } catch (err) {
                alert('Terjadi kesalahan jaringan.');
                console.error(err);
            } finally {
                btn.disabled = false;
            }
        });
    });
});
