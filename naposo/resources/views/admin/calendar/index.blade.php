@extends('layouts.admin')

@section('title', 'Tandai & Kelola Kalender Kegiatan - Admin Naposo')

@section('content')
<div x-data="adminCalendar()" x-init="initCalendar()" class="space-y-8">
    <!-- Top Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <span class="p-2.5 bg-blue-bright/10 text-blue-bright rounded-xl">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                    </svg>
                </span>
                <h1 class="text-3xl font-extrabold text-navy">Tandai & Kelola Kalender Kegiatan</h1>
            </div>
            <p class="text-gray-600">
                Tandai tanggal kegiatan (misal: <strong>Latihan</strong>, <strong>Ibadah</strong>, <strong>Fellowship</strong>) agar otomatis muncul di kalender halaman beranda website.
            </p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3">
            <button @click="openCreateModal()" 
                    class="bg-gradient-to-r from-blue-bright to-cyan-bright hover:shadow-lg text-white px-6 py-3 rounded-full font-bold transition-all hover:scale-105 inline-flex items-center shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Tandai Kegiatan Baru
            </button>
            <a href="{{ route('admin.activities.index') }}" 
               class="bg-white hover:bg-gray-50 text-navy border-2 border-gray-200 px-5 py-3 rounded-full font-semibold transition-all inline-flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                Lihat Daftar Tabel
            </a>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
    <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-2xl shadow-sm flex items-center justify-between animate-fade-in">
        <div class="flex items-center">
            <svg class="w-6 h-6 mr-3 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold px-2">&times;</button>
    </div>
    @endif

    <!-- Information Card -->
    <div class="bg-gradient-to-r from-blue-50 via-cyan-50 to-white p-5 rounded-2xl border border-blue-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-start space-x-3">
            <div class="p-2 bg-blue-bright text-white rounded-lg mt-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-navy text-sm md:text-base">Tips Menandai Tanggal Kegiatan</h4>
                <p class="text-gray-600 text-xs md:text-sm">
                    Klik <strong>langsung pada kotak tanggal</strong> di kalender untuk menandai kegiatan pada hari tersebut. Tanggal yang ditandai akan otomatis muncul di kalender halaman beranda website dengan label dan warna kategori!
                </p>
            </div>
        </div>
        <!-- Legend categories -->
        <div class="flex flex-wrap gap-2 text-xs">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                <span class="w-2 h-2 rounded-full bg-blue-600 mr-1.5"></span> Ibadah
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-600 mr-1.5"></span> Latihan
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold">
                <span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span> Fellowship
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-purple-100 text-purple-800 font-semibold">
                <span class="w-2 h-2 rounded-full bg-purple-600 mr-1.5"></span> Pelayanan
            </span>
        </div>
    </div>

    <!-- Calendar Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Calendar Controls -->
        <div class="p-6 md:p-8 bg-gradient-to-r from-navy via-navy-dark to-navy text-white flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-4">
                <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight" x-text="monthYearTitle"></h2>
                <button @click="goToToday()" 
                        class="px-3.5 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-full text-xs font-bold uppercase tracking-wider transition-all">
                    Hari Ini
                </button>
            </div>
            
            <div class="flex items-center space-x-2">
                <button @click="prevMonth()" 
                        class="p-2.5 bg-white/10 hover:bg-white/25 rounded-xl transition-all active:scale-95 text-white" 
                        title="Bulan Sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                
                <span class="text-sm font-semibold text-cyan-bright px-2" x-text="activitiesThisMonthCount + ' kegiatan bulan ini'"></span>

                <button @click="nextMonth()" 
                        class="p-2.5 bg-white/10 hover:bg-white/25 rounded-xl transition-all active:scale-95 text-white" 
                        title="Bulan Berikutnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Days of Week Header -->
        <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200 text-center font-bold text-xs uppercase tracking-wider text-gray-500 py-3.5">
            <div class="text-red-500">Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div class="text-blue-bright">Sab</div>
        </div>

        <!-- Days Grid -->
        <div class="grid grid-cols-7 auto-rows-fr divide-x divide-y divide-gray-100 bg-gray-50/50">
            <!-- Blank days of previous month -->
            <template x-for="blank in blankDays" :key="'blank-' + blank">
                <div class="min-h-[110px] md:min-h-[130px] p-2 bg-gray-50/70 text-gray-300 select-none"></div>
            </template>

            <!-- Current Month Days -->
            <template x-for="day in daysInMonth" :key="'day-' + day">
                <div @click="onDateCellClick(day)" 
                     class="group relative min-h-[110px] md:min-h-[130px] p-2 bg-white hover:bg-blue-50/40 transition-colors cursor-pointer flex flex-col justify-between border-t border-gray-100">
                    
                    <!-- Date Number & Header -->
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="inline-flex items-center justify-center w-7 h-7 text-sm font-bold rounded-full transition-all"
                              :class="{
                                  'bg-blue-bright text-white shadow-md': isToday(day),
                                  'text-red-500 font-extrabold': isSunday(day) && !isToday(day),
                                  'text-gray-700 group-hover:text-blue-bright': !isToday(day) && !isSunday(day)
                              }" 
                              x-text="day"></span>

                        <!-- Quick Add Icon Button -->
                        <span class="opacity-0 group-hover:opacity-100 transition-opacity p-1 bg-blue-bright/10 hover:bg-blue-bright text-blue-bright hover:text-white rounded-md text-xs font-bold"
                              title="Tandai kegiatan di tanggal ini">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                        </span>
                    </div>

                    <!-- Events on this day -->
                    <div class="flex-1 space-y-1 overflow-y-auto max-h-[85px] pr-0.5 custom-scrollbar">
                        <template x-for="event in getEventsForDate(day)" :key="event.id">
                            <div @click.stop="viewEvent(event)" 
                                 :style="'border-left-color: ' + event.color"
                                 class="p-1.5 rounded-lg text-left text-xs transition-all hover:scale-[1.02] shadow-xs border-l-4 font-medium flex items-center justify-between gap-1 group/item"
                                 :class="getCategoryBgClass(event.category)">
                                <div class="truncate">
                                    <span class="font-bold uppercase tracking-wider text-[10px] block opacity-80" x-text="event.category_label"></span>
                                    <span class="font-semibold block truncate text-[11px]" x-text="event.title"></span>
                                </div>
                                <span class="hidden group-hover/item:inline-block text-[10px] text-gray-500 flex-shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </template>
                    </div>

                    <!-- Empty placeholder if no event -->
                    <template x-if="getEventsForDate(day).length === 0">
                        <div class="text-[10px] text-gray-300 italic opacity-0 group-hover:opacity-100 transition-opacity text-center py-1">
                            + Klik untuk tandai
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Activities of Current Month Section -->
    <div class="bg-white rounded-3xl shadow-md border border-gray-100 p-6 md:p-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-xl font-bold text-navy flex items-center gap-2">
                    <span>Daftar Kegiatan:</span>
                    <span class="text-blue-bright" x-text="monthYearTitle"></span>
                </h3>
                <p class="text-gray-500 text-sm">Semua kegiatan yang telah ditandai pada bulan ini</p>
            </div>
            <button @click="openCreateModal()" 
                    class="bg-blue-bright/10 hover:bg-blue-bright text-blue-bright hover:text-white px-4 py-2 rounded-xl text-sm font-bold transition-all inline-flex items-center">
                + Tambah Kegiatan Bulan Ini
            </button>
        </div>

        <!-- Events List Cards -->
        <template x-if="activitiesThisMonth.length > 0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="event in activitiesThisMonth" :key="event.id">
                    <div class="p-5 rounded-2xl border-2 border-gray-100 hover:border-blue-bright/30 bg-white hover:shadow-lg transition-all flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold"
                                      :class="getCategoryBadgeClass(event.category)"
                                      x-text="event.category_label"></span>
                                <span class="text-xs font-bold text-gray-400" x-text="formatDateIndo(event.date)"></span>
                            </div>
                            
                            <h4 class="font-bold text-navy text-lg mb-1" x-text="event.title"></h4>
                            <p class="text-gray-500 text-xs mb-3 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-text="event.time"></span>
                                <span>&bull;</span>
                                <svg class="w-3.5 h-3.5 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span x-text="event.location"></span>
                            </p>
                            
                            <template x-if="event.description">
                                <p class="text-gray-600 text-xs line-clamp-2 mb-4" x-text="event.description"></p>
                            </template>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-gray-100 text-xs font-semibold">
                            <button @click="viewEvent(event)" class="text-blue-bright hover:underline inline-flex items-center">
                                Detail / Tindakan
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            
                            <a :href="'/panel-naposo2026/kegiatan/' + event.id + '/edit'" 
                               class="text-gray-500 hover:text-navy px-2 py-1 rounded bg-gray-100 hover:bg-gray-200 transition-colors">
                                Edit
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <template x-if="activitiesThisMonth.length === 0">
            <div class="text-center py-12 text-gray-400">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/>
                </svg>
                <p class="font-semibold text-gray-500">Belum ada kegiatan yang ditandai untuk bulan ini.</p>
                <p class="text-xs text-gray-400 mt-1">Klik tanggal pada kalender di atas untuk menambahkan kegiatan.</p>
            </div>
        </template>
    </div>

    <!-- Modal 1: Tandai Kegiatan Baru -->
    <div x-show="showCreateModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-navy-dark/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="showCreateModal = false" 
             class="bg-white rounded-3xl shadow-2xl max-w-xl w-full p-6 md:p-8 relative border border-gray-100 animate-scale-up">
            
            <button @click="showCreateModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors">
                &times;
            </button>

            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-blue-bright/10 text-blue-bright flex items-center justify-center">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-navy">Tandai Kegiatan di Kalender</h3>
                    <p class="text-xs text-gray-500">Kegiatan ini akan langsung muncul di beranda website</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.activities.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="redirect_to" value="calendar">

                <!-- Kategori & Nama Kegiatan -->
                <div class="space-y-4 mb-4">
                    <div>
                        <label for="form_category" class="block text-navy font-semibold text-sm mb-1.5">
                            Kategori Kegiatan <span class="text-red-500">*</span>
                        </label>
                        <select id="form_category" name="category" x-model="formData.category" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none bg-white font-medium">
                            <option value="ibadah">Ibadah (Ibadah Pemuda, Ibadah Raya, dll.)</option>
                            <option value="latihan">Latihan (Latihan Musik, Song Leader, Choir, dll.)</option>
                            <option value="fellowship">Fellowship (Persekutuan, Games, Sharing)</option>
                            <option value="pelayanan">Pelayanan (Bakti Sosial, Kunjungan Kasih)</option>
                            <option value="rapat">Rapat (Rapat Pengurus, Panitia)</option>
                            <option value="khusus">Acara Khusus (Natal, Paskah, Retreat, Camp)</option>
                        </select>
                    </div>

                    <div>
                        <label for="form_title" class="block text-navy font-semibold text-sm mb-1.5">
                            Nama Kegiatan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="form_title" name="title" x-model="formData.title" required
                               placeholder="Contoh: Latihan Musik / Ibadah Pemuda Naposo"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                    </div>
                </div>

                <!-- Tanggal & Jam -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="form_date" class="block text-navy font-semibold text-sm mb-1.5">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="form_date" name="date" x-model="formData.date" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none font-semibold">
                    </div>
                    <div>
                        <label for="form_time" class="block text-navy font-semibold text-sm mb-1.5">
                            Waktu / Jam
                        </label>
                        <input type="text" id="form_time" name="time" x-model="formData.time"
                               placeholder="Contoh: 19:00 WIB"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                    </div>
                </div>

                <!-- Lokasi -->
                <div class="mb-4">
                    <label for="form_location" class="block text-navy font-semibold text-sm mb-1.5">
                        Lokasi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="form_location" name="location" x-model="formData.location" required
                           placeholder="HKBP Mahanaim Batam"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <label for="form_description" class="block text-navy font-semibold text-sm mb-1.5">Deskripsi / Keterangan (Opsional)</label>
                    <textarea id="form_description" name="description" x-model="formData.description" rows="3"
                              placeholder="Keterangan singkat mengenai kegiatan..."
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none text-sm"></textarea>
                </div>

                <!-- Unggulan -->
                <div class="mb-6">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" x-model="formData.is_featured"
                               class="w-5 h-5 text-blue-bright border-gray-300 rounded focus:ring-blue-bright">
                        <span class="ml-3 text-sm font-semibold text-navy">Tandai juga sebagai Kegiatan Unggulan</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center gap-3">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-bright to-cyan-bright text-white py-3.5 rounded-full font-bold hover:shadow-lg transition-all hover:scale-[1.02]">
                        Simpan & Tandai di Kalender
                    </button>
                    <button type="button" @click="showCreateModal = false" 
                            class="px-6 py-3.5 border-2 border-gray-200 text-gray-600 rounded-full font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Detail & Quick Action Kegiatan -->
    <div x-show="showDetailModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-navy-dark/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="showDetailModal = false" 
             class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 md:p-8 relative border border-gray-100 animate-scale-up"
             x-show="selectedEvent">
            
            <button @click="showDetailModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors">
                &times;
            </button>

            <template x-if="selectedEvent">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold" 
                              :class="getCategoryBadgeClass(selectedEvent.category)"
                              x-text="selectedEvent.category_label"></span>
                        <span class="text-xs font-semibold text-gray-400" x-text="formatDateIndo(selectedEvent.date)"></span>
                    </div>

                    <h3 class="text-2xl font-extrabold text-navy mb-4" x-text="selectedEvent.title"></h3>

                    <template x-if="selectedEvent.poster_url && !posterPreviewError">
                        <div class="mb-5 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                            <img :src="selectedEvent.poster_url"
                                 x-on:error="posterPreviewError = true"
                                 :alt="'Poster agenda ' + selectedEvent.title"
                                 class="max-h-64 w-full object-contain">
                        </div>
                    </template>
                    <template x-if="selectedEvent.poster_url && posterPreviewError">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster agenda tidak dapat dimuat. Silakan periksa kembali berkas poster.
                        </p>
                    </template>
                    <template x-if="!selectedEvent.poster_url">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster belum tersedia. Pesan agenda tetap dapat dibagikan.
                        </p>
                    </template>

                    <div class="bg-gray-50 rounded-2xl p-4 mb-5 space-y-2.5 text-sm">
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-semibold" x-text="formatDateIndoFull(selectedEvent.date)"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="selectedEvent.time || 'Waktu belum diatur'"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-text="selectedEvent.location"></span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Deskripsi Kegiatan</h5>
                        <p class="text-gray-600 text-sm leading-relaxed" x-text="selectedEvent.description || 'Tidak ada keterangan tambahan.'"></p>
                    </div>

                    <!-- Actions -->
                    <p x-show="posterShareError" x-text="posterShareError" role="status"
                       class="mb-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800"></p>
                    <div class="grid grid-cols-1 gap-3 border-t border-gray-100 pt-4 sm:grid-cols-3">
                        <button type="button" @click="shareAgenda(selectedEvent)"
                                :disabled="isPreparingPosterShare"
                                class="rounded-full bg-emerald-600 px-4 py-3 font-bold text-white transition-all hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-60">
                            <span x-text="isPreparingPosterShare ? 'Menyiapkan poster...' : 'Bagikan WhatsApp'"></span>
                        </button>
                        <a x-show="selectedEvent.poster_url && !posterPreviewError"
                           :href="selectedEvent.poster_url"
                           :download="'poster-' + (selectedEvent.slug || selectedEvent.id)"
                           class="rounded-full border-2 border-gray-200 px-4 py-3 text-center font-bold text-gray-700 transition-all hover:bg-gray-100">
                            Unduh poster
                        </a>
                        <a :href="'/panel-naposo2026/kegiatan/' + selectedEvent.id + '/edit'" 
                           class="rounded-full bg-blue-bright px-4 py-3 text-center font-bold text-white transition-all hover:bg-navy">
                            Edit Kegiatan
                        </a>

                        <form method="POST" :action="'/panel-naposo2026/kegiatan/' + selectedEvent.id" 
                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini dari kalender?');"
                              class="sm:col-span-3">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="redirect_to" value="calendar">
                            <button type="submit" 
                                    class="w-full rounded-full bg-red-50 px-5 py-3 font-bold text-red-600 transition-all hover:bg-red-600 hover:text-white">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(200, 200, 200, 0.6);
        border-radius: 4px;
    }
    
    @keyframes scaleUp {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-scale-up {
        animation: scaleUp 0.2s ease-out;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/agenda-whatsapp-share.js') }}" defer></script>
<script>
function adminCalendar() {
    return {
        currentDate: new Date(2026, 10, 1), // November 2026 default
        today: new Date(),
        blankDays: [],
        daysInMonth: [],
        showCreateModal: false,
        showDetailModal: false,
        selectedEvent: null,
        isPreparingPosterShare: false,
        posterShareError: '',
        posterPreviewError: false,
        formData: {
            title: '',
            category: 'latihan',
            date: '',
            time: '19:00 WIB',
            location: 'HKBP Mahanaim Batam',
            description: '',
            is_featured: false
        },
        
        // Data kegiatan dari database PHP
        events: @json($calendarEvents),

        initCalendar() {
            // Set current date to 2026-11 or today
            const now = new Date();
            // If we have events, default to the month of the first upcoming event or current month
            this.currentDate = new Date(2026, 10, 1); // 10 is November in JS Date
            this.calculateCalendar();
        },

        calculateCalendar() {
            const year = this.currentDate.getFullYear();
            const month = this.currentDate.getMonth();
            
            // First day of month (0 = Sunday, 1 = Monday, ...)
            const firstDayIndex = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            this.blankDays = Array.from({ length: firstDayIndex }, (_, i) => i);
            this.daysInMonth = Array.from({ length: totalDays }, (_, i) => i + 1);
        },

        get monthYearTitle() {
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            return monthNames[this.currentDate.getMonth()] + ' ' + this.currentDate.getFullYear();
        },

        get activitiesThisMonth() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => e.month === curMonth && e.year === curYear);
        },

        get activitiesThisMonthCount() {
            return this.activitiesThisMonth.length;
        },

        prevMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1, 1);
            this.calculateCalendar();
        },

        nextMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 1);
            this.calculateCalendar();
        },

        goToToday() {
            this.currentDate = new Date();
            this.calculateCalendar();
        },

        isToday(day) {
            const today = new Date();
            return today.getDate() === day &&
                   today.getMonth() === this.currentDate.getMonth() &&
                   today.getFullYear() === this.currentDate.getFullYear();
        },

        isSunday(day) {
            const d = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), day);
            return d.getDay() === 0;
        },

        getEventsForDate(day) {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => e.day === day && e.month === curMonth && e.year === curYear);
        },

        onDateCellClick(day) {
            const year = this.currentDate.getFullYear();
            const month = String(this.currentDate.getMonth() + 1).padStart(2, '0');
            const d = String(day).padStart(2, '0');
            const dateStr = `${year}-${month}-${d}`;

            this.formData.date = dateStr;
            this.formData.title = '';
            this.formData.category = 'latihan';
            this.formData.time = '19:00 WIB';
            this.formData.location = 'HKBP Mahanaim Batam';
            this.formData.description = '';
            this.formData.is_featured = false;

            this.showCreateModal = true;
        },

        openCreateModal() {
            const year = this.currentDate.getFullYear();
            const month = String(this.currentDate.getMonth() + 1).padStart(2, '0');
            const d = String(this.currentDate.getDate()).padStart(2, '0');
            this.formData.date = `${year}-${month}-${d}`;
            this.showCreateModal = true;
        },

        viewEvent(event) {
            this.selectedEvent = event;
            this.showDetailModal = true;
            this.posterShareError = '';
            this.isPreparingPosterShare = false;
            this.posterPreviewError = false;

            if (event.poster_url && window.agendaWhatsAppShare.supportsFileSharing()) {
                this.isPreparingPosterShare = true;
                window.agendaWhatsAppShare.prepare(event).then(() => {
                    if (this.selectedEvent && this.selectedEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                    }
                }).catch(error => {
                    console.error('Poster agenda gagal disiapkan untuk dibagikan.', error);
                    if (this.selectedEvent && this.selectedEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                        this.posterShareError = 'Poster tidak dapat disiapkan sebagai gambar. Anda masih dapat mengirim tautannya melalui WhatsApp atau mengunduh poster.';
                    }
                });
            }
        },

        shareAgenda(event) {
            this.posterShareError = '';
            const result = window.agendaWhatsAppShare.share(event);
            if (result && typeof result.catch === 'function') {
                result.catch(error => {
                    if (error.name === 'AbortError') return;
                    console.error('Berbagi agenda gagal.', error);
                    if (this.selectedEvent && this.selectedEvent.id === event.id) {
                        this.posterShareError = 'Berbagi tidak berhasil. Coba lagi atau unduh poster untuk dikirim secara manual.';
                    }
                });
            }
        },

        getCategoryBgClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-50 text-emerald-900 border-emerald-500 hover:bg-emerald-100';
                case 'ibadah': return 'bg-blue-50 text-blue-900 border-blue-600 hover:bg-blue-100';
                case 'fellowship': return 'bg-amber-50 text-amber-900 border-amber-500 hover:bg-amber-100';
                case 'pelayanan': return 'bg-purple-50 text-purple-900 border-purple-600 hover:bg-purple-100';
                case 'rapat': return 'bg-pink-50 text-pink-900 border-pink-500 hover:bg-pink-100';
                case 'khusus': return 'bg-cyan-50 text-cyan-900 border-cyan-500 hover:bg-cyan-100';
                default: return 'bg-blue-50 text-blue-900 border-blue-500 hover:bg-blue-100';
            }
        },

        getCategoryBadgeClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-100 text-emerald-800';
                case 'ibadah': return 'bg-blue-100 text-blue-800';
                case 'fellowship': return 'bg-amber-100 text-amber-800';
                case 'pelayanan': return 'bg-purple-100 text-purple-800';
                case 'rapat': return 'bg-pink-100 text-pink-800';
                case 'khusus': return 'bg-cyan-100 text-cyan-800';
                default: return 'bg-blue-100 text-blue-800';
            }
        },

        formatDateIndo(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        },

        formatDateIndoFull(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        }
    };
}
</script>
@endpush
@endsection
