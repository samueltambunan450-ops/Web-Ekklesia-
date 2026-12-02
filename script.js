// Data
const kegiatanData = [
    {
        name: 'Ibadah Naposo',
        sub: 'Ibadah mingguan khusus anak muda setiap Minggu',
        image: 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=400'
    },
    {
        name: 'Retreat Rohani',
        sub: 'Kegiatan retreat tahunan untuk pendalaman iman',
        image: 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400'
    },
    {
        name: 'Pelayanan Sosial',
        sub: 'Kegiatan bakti sosial ke masyarakat sekitar',
        image: 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400'
    }
];

const programData = [
    {
        badge: 'MINGGUAN',
        title: 'Ibadah Minggu',
        meta: 'Setiap Minggu, 19:00 WIB',
        image: 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=300'
    },
    {
        badge: 'BULANAN',
        title: 'Persekutuan Doa',
        meta: 'Minggu pertama setiap bulan',
        image: 'https://images.unsplash.com/photo-1528459584353-5297db1a9c01?w=300'
    },
    {
        badge: 'TAHUNAN',
        title: 'Camp Rohani',
        meta: 'Setiap akhir tahun',
        image: 'https://images.unsplash.com/photo-1504052434569-70ad5836ab65?w=300'
    }
];

const instagramData = [
    { no: '1', t: 'Ibadah Minggu', d: 'Kebaktian minggu kemarin', image: 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=300' },
    { no: '2', t: 'Fellowship', d: 'Persekutuan pemuda', image: 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=300' },
    { no: '3', t: 'Retreat', d: 'Retreat rohani 2026', image: 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=300' },
    { no: '4', t: 'Pelayanan', d: 'Bakti sosial', image: 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=300' }
];

const testimoniData = [
    {
        name: 'Sarah Simanjuntak',
        meta: 'Sektor Musik / Angkatan 2024',
        text: 'Bergabung dengan Naposo Ekklesia memberikan saya kesempatan untuk bertumbuh dalam iman dan melayani Tuhan bersama teman-teman seiman. Pengalaman yang luar biasa!',
        photo: 'https://i.pravatar.cc/150?img=1'
    },
    {
        name: 'Daniel Hutabarat',
        meta: 'Sektor Multimedia / Angkatan 2023',
        text: 'Di Naposo, saya belajar banyak tentang kepemimpinan dan pelayanan. Keluarga kedua yang selalu mendukung dan menguatkan.',
        photo: 'https://i.pravatar.cc/150?img=12'
    }
];

const aboutFeatures = [
    {
        title: 'Visi',
        body: 'Menjadi wadah pembinaan anak muda HKBP yang beriman, berkarakter, dan bertalenta dalam melayani Tuhan.'
    },
    {
        title: 'Misi',
        body: 'Membina dan mengembangkan potensi anak muda melalui kegiatan rohani, persekutuan, dan kreativitas.'
    }
];

const bphData = [
    { role: 'Ketua', name: 'John Siahaan', photo: 'https://i.pravatar.cc/150?img=13' },
    { role: 'Wakil Ketua', name: 'Maria Tampubolon', photo: 'https://i.pravatar.cc/150?img=5' },
    { role: 'Sekretaris', name: 'David Sitompul', photo: 'https://i.pravatar.cc/150?img=14' },
    { role: 'Bendahara', name: 'Ruth Panjaitan', photo: 'https://i.pravatar.cc/150?img=9' }
];

const eventsData = [
    {
        date: '15 Desember 2026',
        name: 'Natal Naposo 2026',
        place: 'Aula HKBP Mahanaim',
        image: 'https://images.unsplash.com/photo-1512389142860-9c449e58a543?w=400'
    },
    {
        date: '20 Desember 2026',
        name: 'Camp Akhir Tahun',
        place: 'Villa Retreat Batam',
        image: 'https://images.unsplash.com/photo-1504052434569-70ad5836ab65?w=400'
    },
    {
        date: '1 Januari 2027',
        name: 'Tahun Baru Bersama',
        place: 'HKBP Mahanaim',
        image: 'https://images.unsplash.com/photo-1467810563316-b5476525c0f9?w=400'
    }
];

const galleryData = [
    { label: 'Ibadah Minggu', category: 'ibadah', image: 'https://images.unsplash.com/photo-1438232992991-995b7058bbb3?w=400' },
    { label: 'Retreat Rohani', category: 'retreat', image: 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400' },
    { label: 'Pelayanan Sosial', category: 'pelayanan', image: 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400' },
    { label: 'Persekutuan Pemuda', category: 'sosial', image: 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=400' },
    { label: 'Doa Bersama', category: 'ibadah', image: 'https://images.unsplash.com/photo-1528459584353-5297db1a9c01?w=400' },
    { label: 'Camp Tahunan', category: 'retreat', image: 'https://images.unsplash.com/photo-1504052434569-70ad5836ab65?w=400' }
];

// Load content
document.addEventListener('DOMContentLoaded', function() {
    loadKegiatan();
    loadProgram();
    loadInstagram();
    loadTestimoni();
    loadAboutFeatures();
    loadBPH();
    loadEvents();
    loadGallery();
    initNavigation();
    initModal();
    initForms();
    initGalleryFilter();
    initCalendar();
});

function loadKegiatan() {
    const grid = document.getElementById('kegiatanGrid');
    grid.innerHTML = kegiatanData.map(k => `
        <div class="kegiatan-card">
            <img src="${k.image}" alt="${k.name}">
            <div class="kegiatan-card-content">
                <h3>${k.name}</h3>
                <p>${k.sub}</p>
            </div>
        </div>
    `).join('');
}

function loadProgram() {
    const grid = document.getElementById('programGrid');
    grid.innerHTML = programData.map(p => `
        <div class="program-card">
            <div class="program-badge">${p.badge}</div>
            <img src="${p.image}" alt="${p.title}">
            <div class="program-card-content">
                <h3>${p.title}</h3>
                <p class="program-meta">${p.meta}</p>
            </div>
        </div>
    `).join('');
}

function loadInstagram() {
    const feed = document.getElementById('instagramFeed');
    feed.innerHTML = instagramData.map(f => `
        <div class="instagram-item">
            <img src="${f.image}" alt="${f.t}">
            <div class="instagram-overlay">
                <div>
                    <h4>${f.t}</h4>
                    <p>${f.d}</p>
                </div>
            </div>
        </div>
    `).join('');
}

function loadTestimoni() {
    const slider = document.getElementById('testimoniSlider');
    let currentIndex = 0;
    
    function showTestimoni(index) {
        const t = testimoniData[index];
        slider.innerHTML = `
            <div class="testimoni-item">
                <img src="${t.photo}" alt="${t.name}" class="testimoni-photo">
                <h4>${t.name}</h4>
                <p class="testimoni-meta">${t.meta}</p>
                <p class="testimoni-text">"${t.text}"</p>
            </div>
        `;
    }
    
    showTestimoni(currentIndex);
    
    setInterval(() => {
        currentIndex = (currentIndex + 1) % testimoniData.length;
        showTestimoni(currentIndex);
    }, 5000);
}

function loadAboutFeatures() {
    const container = document.getElementById('aboutFeatures');
    container.innerHTML = aboutFeatures.map(a => `
        <div class="feature-item">
            <h4>${a.title}</h4>
            <p>${a.body}</p>
        </div>
    `).join('');
}

function loadBPH() {
    const list = document.getElementById('bphList');
    list.innerHTML = bphData.map(b => `
        <div class="bph-item">
            <img src="${b.photo}" alt="${b.name}" class="bph-photo">
            <p class="bph-role">${b.role}</p>
            <p class="bph-name">${b.name}</p>
        </div>
    `).join('');
}

function loadEvents() {
    const grid = document.getElementById('eventsGrid');
    grid.innerHTML = eventsData.map(e => `
        <div class="event-card">
            <img src="${e.image}" alt="${e.name}">
            <div class="event-card-content">
                <p class="event-date">${e.date}</p>
                <h3>${e.name}</h3>
                <p class="event-place"><i class="fas fa-map-marker-alt"></i> ${e.place}</p>
            </div>
        </div>
    `).join('');
}

function loadGallery() {
    const grid = document.getElementById('galleryGrid');
    grid.innerHTML = galleryData.map(p => `
        <div class="gallery-item" data-category="${p.category}">
            <img src="${p.image}" alt="${p.label}">
            <div class="gallery-overlay">
                <p>${p.label}</p>
            </div>
        </div>
    `).join('');
}

function initNavigation() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');
    });
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                navMenu.classList.remove('active');
            }
        });
    });
}

function initModal() {
    const modal = document.getElementById('adminModal');
    const adminLink = document.querySelector('a[href="#admin"]');
    const closeBtn = document.querySelector('.close');
    
    adminLink.addEventListener('click', (e) => {
        e.preventDefault();
        modal.style.display = 'block';
    });
    
    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
}

function initForms() {
    // Contact form
    const contactForm = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');
    
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        contactForm.style.display = 'none';
        formSuccess.style.display = 'block';
        
        setTimeout(() => {
            contactForm.style.display = 'block';
            formSuccess.style.display = 'none';
            contactForm.reset();
        }, 3000);
    });
    
    // Login form
    const loginForm = document.getElementById('loginForm');
    const loginError = document.getElementById('loginError');
    const adminLogin = document.getElementById('adminLogin');
    const adminPanel = document.getElementById('adminPanel');
    
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const password = document.getElementById('password').value;
        
        if (password === 'naposo') {
            adminLogin.style.display = 'none';
            adminPanel.style.display = 'block';
            loginError.style.display = 'none';
            loadAdminCalendarEvents();
            loadAdminGallery();
        } else {
            loginError.style.display = 'block';
        }
    });
    
    // Logout
    const logoutBtn = document.getElementById('logoutBtn');
    logoutBtn.addEventListener('click', () => {
        adminLogin.style.display = 'block';
        adminPanel.style.display = 'none';
        loginForm.reset();
    });
    
    // Upload form
    const uploadForm = document.getElementById('uploadForm');
    uploadForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const title = document.getElementById('eventTitle').value;
        const date = document.getElementById('eventDate').value;
        const photo = document.getElementById('eventPhoto').files[0];
        
        if (photo) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const newPhoto = {
                    title: title,
                    date: date,
                    image: e.target.result
                };
                
                let adminPhotos = JSON.parse(localStorage.getItem('adminPhotos') || '[]');
                adminPhotos.push(newPhoto);
                localStorage.setItem('adminPhotos', JSON.stringify(adminPhotos));
                
                uploadForm.reset();
                loadAdminGallery();
            };
            reader.readAsDataURL(photo);
        }
    });
}

function loadAdminGallery() {
    const grid = document.getElementById('adminGalleryGrid');
    const countEl = document.getElementById('photoCount');
    const photos = JSON.parse(localStorage.getItem('adminPhotos') || '[]');
    
    countEl.textContent = photos.length;
    
    if (photos.length === 0) {
        grid.innerHTML = '<p class="empty-message">Belum ada foto. Tambahkan lewat formulir di atas, lalu cek hasilnya di menu Galeri.</p>';
    } else {
        grid.innerHTML = photos.map((p, index) => `
            <div class="admin-gallery-item">
                <img src="${p.image}" alt="${p.title}">
                <div class="admin-gallery-info">
                    <h4>${p.title}</h4>
                    <p>${p.date}</p>
                    <button class="btn-delete" onclick="deletePhoto(${index})">Hapus</button>
                </div>
            </div>
        `).join('');
    }
}

function deletePhoto(index) {
    let photos = JSON.parse(localStorage.getItem('adminPhotos') || '[]');
    photos.splice(index, 1);
    localStorage.setItem('adminPhotos', JSON.stringify(photos));
    loadAdminGallery();
}

function initGalleryFilter() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const filter = btn.dataset.filter;
            
            galleryItems.forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
}

// ==========================================
// KALENDER KEGIATAN & ADMIN KALENDER
// ==========================================

const defaultCalendarEvents = [
    {
        title: 'Latihan Musik & Song Leader',
        date: '2026-11-02',
        time: '18:30 WIB',
        category: 'latihan',
        categoryLabel: 'Latihan',
        color: '#10B981',
        location: 'Ruang Konsistori HKBP Mahanaim',
        description: 'Latihan rutin pemusik dan pemandu lagu untuk ibadah pemuda.'
    },
    {
        title: 'Ibadah Pemuda Naposo Ekklesia',
        date: '2026-11-07',
        time: '19:00 WIB',
        category: 'ibadah',
        categoryLabel: 'Ibadah',
        color: '#1E6BFF',
        location: 'Gedung Gereja HKBP Mahanaim',
        description: 'Ibadah persekutuan pemuda-pemudi bertumbuh dalam iman.'
    },
    {
        title: 'Latihan Vokal & Choir Naposo',
        date: '2026-11-09',
        time: '19:00 WIB',
        category: 'latihan',
        categoryLabel: 'Latihan',
        color: '#10B981',
        location: 'Gedung Serbaguna HKBP',
        description: 'Latihan pembagian suara dan persiapan koor pemuda.'
    },
    {
        title: 'Fellowship & Games Rohani',
        date: '2026-11-14',
        time: '16:30 WIB',
        category: 'fellowship',
        categoryLabel: 'Fellowship',
        color: '#F59E0B',
        location: 'Taman & Aula HKBP Mahanaim',
        description: 'Persekutuan santai, sharing firman Tuhan, dan games kebersamaan.'
    },
    {
        title: 'Pelayanan Kasih & Diakonia',
        date: '2026-11-21',
        time: '09:00 WIB',
        category: 'pelayanan',
        categoryLabel: 'Pelayanan',
        color: '#8B5CF6',
        location: 'Panti Asuhan Kasih Batam',
        description: 'Aksi bakti sosial dan kunjungan kasih bersama pemuda.'
    },
    {
        title: 'Latihan Paduan Suara Akbar',
        date: '2026-12-02',
        time: '19:00 WIB',
        category: 'latihan',
        categoryLabel: 'Latihan',
        color: '#10B981',
        location: 'Gedung Gereja HKBP Mahanaim',
        description: 'Latihan koor akbar perayaan Natal Naposo Ekklesia.'
    },
    {
        title: 'Ibadah Masa Adven & Doa Malam',
        date: '2026-12-07',
        time: '19:00 WIB',
        category: 'ibadah',
        categoryLabel: 'Ibadah',
        color: '#1E6BFF',
        location: 'Gedung Gereja HKBP Mahanaim',
        description: 'Ibadah menyambut masa Adven dan doa bersama.'
    }
];

let calCurrentDate = new Date(2026, 10, 1); // November 2026
let calActiveFilter = 'all';
let calSelectedDay = 2; // Default select day 2 (Latihan)

function getStoredEvents() {
    const raw = localStorage.getItem('adminEvents');
    if (!raw) {
        localStorage.setItem('adminEvents', JSON.stringify(defaultCalendarEvents));
        return defaultCalendarEvents;
    }
    try {
        return JSON.parse(raw);
    } catch (e) {
        return defaultCalendarEvents;
    }
}

function saveStoredEvents(events) {
    localStorage.setItem('adminEvents', JSON.stringify(events));
}

function initCalendar() {
    renderCalendar();
    
    // Nav buttons
    const prevBtn = document.getElementById('calPrevBtn');
    const nextBtn = document.getElementById('calNextBtn');
    const todayBtn = document.getElementById('calTodayBtn');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            calCurrentDate = new Date(calCurrentDate.getFullYear(), calCurrentDate.getMonth() - 1, 1);
            calSelectedDay = 1;
            renderCalendar();
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            calCurrentDate = new Date(calCurrentDate.getFullYear(), calCurrentDate.getMonth() + 1, 1);
            calSelectedDay = 1;
            renderCalendar();
        });
    }
    
    if (todayBtn) {
        todayBtn.addEventListener('click', () => {
            calCurrentDate = new Date();
            calSelectedDay = calCurrentDate.getDate();
            renderCalendar();
        });
    }

    // Filter buttons
    const filterBtns = document.querySelectorAll('.cal-filter-btn');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            calActiveFilter = btn.dataset.cat;
            renderCalendar();
        });
    });

    // Admin Tabs & Calendar Form init
    initAdminCalendar();
}

function renderCalendar() {
    const monthYearEl = document.getElementById('calMonthYear');
    const gridEl = document.getElementById('calDatesGrid');
    if (!monthYearEl || !gridEl) return;

    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const year = calCurrentDate.getFullYear();
    const month = calCurrentDate.getMonth();
    monthYearEl.textContent = `${monthNames[month]} ${year}`;

    const firstDayIndex = new Date(year, month, 1).getDay();
    const totalDays = new Date(year, month + 1, 0).getDate();
    const today = new Date();

    const allEvents = getStoredEvents();
    
    // Filter events for this month & category
    const monthEvents = allEvents.filter(ev => {
        const evDate = new Date(ev.date);
        const matchMonth = evDate.getFullYear() === year && evDate.getMonth() === month;
        const matchCat = calActiveFilter === 'all' || ev.category === calActiveFilter;
        return matchMonth && matchCat;
    });

    let html = '';

    // Empty blank cells
    for (let i = 0; i < firstDayIndex; i++) {
        html += `<div class="cal-cell empty"></div>`;
    }

    // Days in month
    for (let day = 1; day <= totalDays; day++) {
        const isToday = today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;
        const isSun = new Date(year, month, day).getDay() === 0;
        const isSelected = calSelectedDay === day;

        // Events for this exact day
        const dayEvents = monthEvents.filter(ev => {
            const evDate = new Date(ev.date);
            return evDate.getDate() === day;
        });

        const hasEvents = dayEvents.length > 0;
        let cellClasses = 'cal-cell';
        if (isToday) cellClasses += ' is-today';
        if (isSun) cellClasses += ' is-sun';
        if (isSelected) cellClasses += ' selected';
        if (hasEvents) cellClasses += ' has-events';

        let badgesHtml = '';
        if (hasEvents) {
            badgesHtml = `<div class="cal-badges-wrap">` + dayEvents.map(ev => {
                const catClass = `cal-badge-${ev.category || 'ibadah'}`;
                return `<div class="cal-badge ${catClass}" title="${ev.title}">
                    <strong>${ev.categoryLabel || ev.category || 'Kegiatan'}:</strong> ${ev.title}
                </div>`;
            }).join('') + `</div>`;
        }

        html += `
            <div class="${cellClasses}" onclick="selectCalDate(${day})">
                <div class="cal-date-top">
                    <span class="cal-num">${day}</span>
                </div>
                ${badgesHtml}
            </div>
        `;
    }

    gridEl.innerHTML = html;

    // Render Side Panel
    renderSelectedDatePanel(monthEvents, year, month);
    renderUpcomingEvents(allEvents);
}

function selectCalDate(day) {
    calSelectedDay = day;
    renderCalendar();
}

function renderSelectedDatePanel(monthEvents, year, month) {
    const headingEl = document.getElementById('selectedDateHeading');
    const badgeEl = document.getElementById('selectedBadgeCount');
    const listEl = document.getElementById('selectedDateEventsList');
    if (!headingEl || !listEl) return;

    const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const monthNames = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const dateObj = new Date(year, month, calSelectedDay);
    headingEl.textContent = `${dayNames[dateObj.getDay()]}, ${calSelectedDay} ${monthNames[month]}`;

    const dayEvents = monthEvents.filter(ev => {
        const evDate = new Date(ev.date);
        return evDate.getDate() === calSelectedDay;
    });

    if (badgeEl) badgeEl.textContent = dayEvents.length;

    if (dayEvents.length === 0) {
        listEl.innerHTML = `<p class="empty-text">Tidak ada kegiatan di tanggal ini. Pilih tanggal bertanda pada kalender untuk melihat kegiatan.</p>`;
    } else {
        listEl.innerHTML = dayEvents.map(ev => {
            const catBadgeClass = `cal-badge-${ev.category || 'ibadah'}`;
            return `
                <div class="event-item-card">
                    <div class="event-item-header">
                        <span class="cal-badge ${catBadgeClass}">${ev.categoryLabel || ev.category || 'Kegiatan'}</span>
                        <span class="event-time"><i class="fas fa-clock"></i> ${ev.time || '19:00 WIB'}</span>
                    </div>
                    <h5>${ev.title}</h5>
                    <div class="event-meta">
                        <i class="fas fa-map-marker-alt"></i> ${ev.location || 'HKBP Mahanaim'}
                    </div>
                    ${ev.description ? `<p class="event-desc">${ev.description}</p>` : ''}
                </div>
            `;
        }).join('');
    }
}

function renderUpcomingEvents(allEvents) {
    const container = document.getElementById('upcomingEventsContainer');
    if (!container) return;

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const sorted = [...allEvents].sort((a, b) => new Date(a.date) - new Date(b.date));
    
    if (sorted.length === 0) {
        container.innerHTML = `<p style="font-size: 0.8rem; opacity: 0.7;">Belum ada agenda mendatang.</p>`;
        return;
    }

    container.innerHTML = sorted.slice(0, 4).map(ev => {
        const evDate = new Date(ev.date);
        const dayNum = evDate.getDate();
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const monthName = monthNames[evDate.getMonth()];

        return `
            <div class="upcoming-item" onclick="jumpToCalendarDate('${ev.date}')">
                <div class="upcoming-day-badge" style="background-color: ${ev.color || '#1E6BFF'};">
                    ${dayNum}
                </div>
                <div class="upcoming-info">
                    <h6>${ev.title}</h6>
                    <p>${monthName} &bull; ${ev.categoryLabel || ev.category} &bull; ${ev.time || '19:00 WIB'}</p>
                </div>
            </div>
        `;
    }).join('');
}

function jumpToCalendarDate(dateStr) {
    const d = new Date(dateStr);
    calCurrentDate = new Date(d.getFullYear(), d.getMonth(), 1);
    calSelectedDay = d.getDate();
    renderCalendar();
    const el = document.getElementById('kalender');
    if (el) el.scrollIntoView({ behavior: 'smooth' });
}

function initAdminCalendar() {
    // Admin Tabs
    const tabCalBtn = document.getElementById('tabCalendarBtn');
    const tabGalBtn = document.getElementById('tabGalleryBtn');
    const tabCalContent = document.getElementById('tabCalendarContent');
    const tabGalContent = document.getElementById('tabGalleryContent');

    if (tabCalBtn && tabGalBtn && tabCalContent && tabGalContent) {
        tabCalBtn.addEventListener('click', () => {
            tabCalBtn.classList.add('active');
            tabGalBtn.classList.remove('active');
            tabCalContent.style.display = 'block';
            tabGalContent.style.display = 'none';
            loadAdminCalendarEvents();
        });

        tabGalBtn.addEventListener('click', () => {
            tabGalBtn.classList.add('active');
            tabCalBtn.classList.remove('active');
            tabGalContent.style.display = 'block';
            tabCalContent.style.display = 'none';
            loadAdminGallery();
        });
    }

    // Admin Calendar Form
    const calForm = document.getElementById('adminCalendarForm');
    const calSuccess = document.getElementById('calEventSuccess');

    if (calForm) {
        calForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const date = document.getElementById('calEventDate').value;
            const category = document.getElementById('calEventCategory').value;
            const title = document.getElementById('calEventTitle').value;
            const time = document.getElementById('calEventTime').value || '19:00 WIB';
            const location = document.getElementById('calEventLocation').value || 'HKBP Mahanaim Batam';
            const desc = document.getElementById('calEventDesc').value;

            const categoryLabels = {
                latihan: 'Latihan',
                ibadah: 'Ibadah',
                fellowship: 'Fellowship',
                pelayanan: 'Pelayanan',
                rapat: 'Rapat'
            };

            const categoryColors = {
                latihan: '#10B981',
                ibadah: '#1E6BFF',
                fellowship: '#F59E0B',
                pelayanan: '#8B5CF6',
                rapat: '#EC4899'
            };

            const newEvent = {
                title: title,
                date: date,
                time: time,
                category: category,
                categoryLabel: categoryLabels[category] || category,
                color: categoryColors[category] || '#1E6BFF',
                location: location,
                description: desc
            };

            let events = getStoredEvents();
            events.push(newEvent);
            saveStoredEvents(events);

            if (calSuccess) {
                calSuccess.style.display = 'block';
                setTimeout(() => {
                    calSuccess.style.display = 'none';
                }, 3000);
            }

            calForm.reset();
            const timeInput = document.getElementById('calEventTime');
            const locInput = document.getElementById('calEventLocation');
            if (timeInput) timeInput.value = '19:00 WIB';
            if (locInput) locInput.value = 'HKBP Mahanaim Batam';

            loadAdminCalendarEvents();
            renderCalendar();
        });
    }
}

function loadAdminCalendarEvents() {
    const listEl = document.getElementById('adminCalendarEventsList');
    const countEl = document.getElementById('calEventsCount');
    if (!listEl) return;

    const events = getStoredEvents();
    if (countEl) countEl.textContent = events.length;

    if (events.length === 0) {
        listEl.innerHTML = '<p class="empty-message">Belum ada kegiatan yang ditandai di kalender.</p>';
        return;
    }

    const sorted = [...events].sort((a, b) => new Date(a.date) - new Date(b.date));

    listEl.innerHTML = sorted.map((ev, index) => {
        const d = new Date(ev.date);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const dateStr = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        
        return `
            <div class="admin-cal-item">
                <div class="admin-cal-item-info">
                    <h5>
                        <span class="cal-badge cal-badge-${ev.category}" style="margin-right: 6px;">${ev.categoryLabel || ev.category}</span>
                        ${ev.title}
                    </h5>
                    <p><i class="fas fa-calendar"></i> ${dateStr} &bull; <i class="fas fa-clock"></i> ${ev.time} &bull; <i class="fas fa-map-marker-alt"></i> ${ev.location}</p>
                </div>
                <button type="button" class="btn-delete-cal" onclick="deleteAdminCalendarEvent(${index})">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        `;
    }).join('');
}

function deleteAdminCalendarEvent(index) {
    let events = getStoredEvents();
    events.splice(index, 1);
    saveStoredEvents(events);
    loadAdminCalendarEvents();
    renderCalendar();
}

