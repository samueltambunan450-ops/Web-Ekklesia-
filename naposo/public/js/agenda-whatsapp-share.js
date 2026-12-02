(() => {
    const posterFiles = new Map();

    function getPosterUrl(event) {
        return event.poster_url ? new URL(event.poster_url, window.location.href).href : '';
    }

    function supportsFileSharing(file) {
        if (typeof navigator.share !== 'function' ||
            typeof navigator.canShare !== 'function' ||
            typeof File === 'undefined') {
            return false;
        }

        const poster = file || new File(['poster'], 'poster.jpg', { type: 'image/jpeg' });
        return navigator.canShare({ files: [poster] });
    }

    function formatDate(dateString) {
        const parts = String(dateString || '').split('-').map(Number);
        if (parts.length !== 3 || parts.some(part => !part)) {
            return String(dateString || '');
        }

        const date = new Date(parts[0], parts[1] - 1, parts[2]);
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        return `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }

    function formatTime(value) {
        const time = String(value || '19:00')
            .replace(/\s*(?:WIB|WITA|WIT)\s*$/i, '')
            .trim();

        return `${time || '19:00'} WIB`;
    }

    function getMessage(event, includePosterLink) {
        const message = [
            'Shalom Nap’s 🙏',
            '',
            'Berikut informasi untuk kita semua:',
            '',
            `*${event.title || 'Agenda'}*`,
            '',
            `📆 ${formatDate(event.date)}`,
            '',
            `🕗 ${formatTime(event.time)}`,
            '',
            `📍 ${event.location || '-'}`,
            '',
            'Mohon kehadiran dan luangkan waktunya ya, Nap’s 🙏',
            '',
            'Demikian informasi ini, mohon dipersiapkan waktunya. Terima kasih.',
            '',
            'Salam 3M',
            '',
            'Shalom 🙏'
        ].join('\n');

        const posterUrl = getPosterUrl(event);
        return includePosterLink && posterUrl ? `${message}\n\nPoster agenda: ${posterUrl}` : message;
    }

    function getWhatsAppUrl(event) {
        return `https://wa.me/?text=${encodeURIComponent(getMessage(event, true))}`;
    }

    function prepare(event) {
        const posterUrl = getPosterUrl(event);
        if (!posterUrl || !supportsFileSharing()) {
            return Promise.resolve(null);
        }

        const cached = posterFiles.get(posterUrl);
        if (cached) {
            return Promise.resolve(cached);
        }

        const request = fetch(posterUrl, { credentials: 'same-origin' })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Poster gagal dimuat (${response.status}).`);
                }
                return response.blob();
            })
            .then(blob => {
                if (!blob.type || !blob.type.startsWith('image/')) {
                    throw new Error('Berkas poster bukan gambar yang valid.');
                }

                const path = new URL(posterUrl).pathname;
                const extension = path.match(/\.([a-z0-9]+)$/i);
                const name = String(event.slug || `agenda-${event.id || 'poster'}`)
                    .replace(/[^a-z0-9_-]+/gi, '-');

                return new File(
                    [blob],
                    `${name}-poster.${extension ? extension[1] : 'jpg'}`,
                    { type: blob.type }
                );
            });

        posterFiles.set(posterUrl, request);
        return request.then(file => {
            posterFiles.set(posterUrl, file);
            return file;
        }, error => {
            posterFiles.delete(posterUrl);
            throw error;
        });
    }

    function share(event) {
        const posterUrl = getPosterUrl(event);
        const file = posterFiles.get(posterUrl);

        if (file instanceof File && supportsFileSharing(file)) {
            try {
                return navigator.share({
                    title: event.title || 'Agenda Naposo Ekklesia',
                    text: getMessage(event, false),
                    files: [file]
                });
            } catch (error) {
                return Promise.reject(error);
            }
        }

        return window.open(getWhatsAppUrl(event), '_blank', 'noopener,noreferrer');
    }

    window.agendaWhatsAppShare = {
        getMessage,
        getWhatsAppUrl,
        prepare,
        share,
        supportsFileSharing
    };
})();
