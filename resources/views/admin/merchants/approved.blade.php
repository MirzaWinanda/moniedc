@extends('admin.layouts.app')

@section('title', 'Merchant Disetujui - Admin Panel')

@push('head-scripts')
<script>
    // Define search functions globally before page load
    function searchMerchants(searchTerm) {
        try {
            searchTerm = searchTerm.toLowerCase().trim();
            console.log('🔍 SEARCH START - Term:', `"${searchTerm}"`);
            
            const merchantCards = document.querySelectorAll('.col-md-6.col-lg-4');
            const searchResult = document.getElementById('searchResult');
            const clearBtn = document.getElementById('clearSearch');
            let visibleCount = 0;
            
            console.log('📋 Found', merchantCards.length, 'merchant cards');
            
            if (merchantCards.length === 0) {
                console.warn('⚠️ No merchant cards found! Check HTML structure.');
                return;
            }
            
            merchantCards.forEach((card, index) => {
                const cardText = card.textContent.toLowerCase();
                const isMatch = searchTerm === '' || cardText.includes(searchTerm);
                
                card.style.display = isMatch ? 'block' : 'none';
                
                if (isMatch) {
                    visibleCount++;
                    if (searchTerm !== '') {
                        console.log(`✅ Card ${index} MATCH - Contains: "${searchTerm}"`);
                    }
                } else {
                    console.log(`❌ Card ${index} HIDDEN`);
                }
            });
            
            // Update result text
            if (searchResult) {
                if (searchTerm) {
                    searchResult.textContent = `Menampilkan ${visibleCount} dari ${merchantCards.length} merchant untuk "${searchTerm}"`;
                    searchResult.style.color = visibleCount > 0 ? '#28a745' : '#dc3545';
                } else {
                    searchResult.textContent = `Menampilkan ${visibleCount} merchant`;
                    searchResult.style.color = '#6c757d';
                }
                console.log('📊 Updated result text:', searchResult.textContent);
            } else {
                console.warn('⚠️ Search result element not found');
            }
            
            // Show/hide clear button
            if (clearBtn) {
                if (searchTerm) {
                    clearBtn.classList.add('show');
                } else {
                    clearBtn.classList.remove('show');
                }
                console.log('🗑️ Clear button:', searchTerm ? 'shown' : 'hidden');
            }
            
            console.log('🎯 SEARCH COMPLETE - Visible:', visibleCount, '/', merchantCards.length);
        } catch (error) {
            console.error('❌ Search error:', error);
        }
    }
    
    function clearSearch() {
        console.log('🗑️ Clear search called');
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.value = '';
            searchMerchants('');
            searchInput.focus();
            console.log('✅ Search cleared');
        } else {
            console.error('❌ Search input not found');
        }
    }
    
    // Global function for updating search results display
    function updateSearchResults() {
        try {
            const merchantCards = document.querySelectorAll('.col-md-6.col-lg-4');
            const searchResult = document.getElementById('searchResult');
            const searchInput = document.getElementById('searchInput');
            
            const visibleCards = Array.from(merchantCards).filter(card => 
                card.style.display !== 'none'
            );
            
            if (searchResult) {
                const searchTerm = searchInput ? searchInput.value.trim() : '';
                if (searchTerm) {
                    searchResult.textContent = `Menampilkan ${visibleCards.length} dari ${merchantCards.length} merchant untuk "${searchTerm}"`;
                    searchResult.style.color = visibleCards.length > 0 ? '#28a745' : '#dc3545';
                } else {
                    searchResult.textContent = `Menampilkan ${visibleCards.length} merchant`;
                    searchResult.style.color = '#6c757d';
                }
            }
            
            console.log('📊 Search results updated:', visibleCards.length, '/', merchantCards.length);
        } catch (error) {
            console.error('❌ Error updating search results:', error);
        }
    }
</script>
@endpush

@section('content')
<style>
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8em;
        font-weight: 600;
    }
    .status-approved {
        background: #d1fae5;
        color: #065f46;
    }
    
    #clearSearch {
        display: none !important;
        cursor: pointer;
    }
    
    #clearSearch.show {
        display: block !important;
    }
    
    .search-section {
        margin-bottom: 1rem;
    }
    
    .search-section .form-control:focus {
        border-color: #4b49ac;
        box-shadow: 0 0 0 0.2rem rgba(75, 73, 172, 0.25);
    }
    
    @media print {
        .btn, .sidebar-admin, .toggle-sidebar-btn, .sidebar-overlay {
            display: none !important;
        }
        .card {
            border: 1px solid #000 !important;
            margin-bottom: 20px !important;
        }
        .card-header {
            background: #f8f9fa !important;
        }
    }
    
    /* Search and filter styling */
    .btn-outline-secondary.active {
        background-color: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    
    #searchInput:focus {
        border-color: #4b49ac;
        box-shadow: 0 0 0 0.2rem rgba(75, 73, 172, 0.25);
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-check-circle text-success"></i> Merchant Disetujui
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success">
                        Total: {{ $merchants->count() }}
                    </span>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.merchants.export.excel') }}" class="btn btn-outline-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                        <a href="{{ route('admin.merchants.export.pdf') }}" target="_blank" class="btn btn-outline-danger">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                    <button class="btn btn-info btn-sm" onclick="refreshPage()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <a href="{{ route('admin.merchants.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Approval
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Daftar merchant yang telah disetujui oleh administrator
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Halaman ini akan diperbarui otomatis setiap 5 menit untuk menampilkan merchant yang baru disetujui.
                            <span id="refreshCountdown" class="badge bg-info ms-2"></span>
                        </small>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Statistics Section -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $merchants->count() }}</h5>
                                <p class="card-text small">Total Disetujui</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $merchants->where('updated_at', '>=', now()->startOfDay())->count() }}</h5>
                                <p class="card-text small">Disetujui Hari Ini</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $merchants->where('updated_at', '>=', now()->startOfWeek())->count() }}</h5>
                                <p class="card-text small">Disetujui Minggu Ini</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $merchants->where('updated_at', '>=', now()->startOfMonth())->count() }}</h5>
                                <p class="card-text small">Disetujui Bulan Ini</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter Section -->
                <div class="row mb-3 search-section">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari nama toko, pemilik, email, atau alamat..." autocomplete="off" onkeyup="if(typeof searchMerchants === 'function') searchMerchants(this.value); else console.error('searchMerchants not defined');">
                            <button class="btn btn-outline-secondary" type="button" id="clearSearch" title="Bersihkan pencarian" onclick="if(typeof clearSearch === 'function') clearSearch(); else console.error('clearSearch not defined');">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <small class="text-muted" id="searchResult"></small>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-outline-secondary btn-sm active" onclick="filterByDate('all', this)">Semua</button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="filterByDate('today', this)">Hari Ini</button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="filterByDate('week', this)">Minggu Ini</button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="filterByDate('month', this)">Bulan Ini</button>
                        </div>
                    </div>
                </div>

                <!-- Newly Approved Merchants Section -->
                @php
                    $newlyApproved = $merchants->where('updated_at', '>=', now()->subHours(24));
                @endphp
                @if($newlyApproved->count() > 0)
                <div class="alert alert-warning">
                    <h6><i class="fas fa-star"></i> Merchant Baru Disetujui (24 Jam Terakhir)</h6>
                    <div class="row mt-2">
                        @foreach($newlyApproved as $merchant)
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="card border-warning">
                                <div class="card-body py-2">
                                    <h6 class="card-title mb-1">{{ $merchant->nama_toko }}</h6>
                                    <p class="card-text small mb-1">{{ $merchant->nama_pemilik }}</p>
                                    <p class="card-text small text-muted">Disetujui: {{ $merchant->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($merchants->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada merchant yang disetujui</h5>
                    <p class="text-muted">Merchant disetujui akan muncul di sini setelah diverifikasi oleh administrator</p>
                </div>
                @else
                <div class="row">
                    @foreach($merchants as $merchant)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-success {{ $merchant->updated_at->diffInHours(now()) <= 24 ? 'border-warning' : '' }}">
                            @if($merchant->updated_at->diffInHours(now()) <= 24)
                            <div class="card-header bg-warning text-dark text-center py-1">
                                <small><i class="fas fa-star"></i> Baru Disetujui</small>
                            </div>
                            @endif
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $merchant->nama_toko }}</h6>
                                    <span class="status-badge status-approved">Disetujui</span>
                                </div>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-user"></i> {{ $merchant->nama_pemilik }}
                                </p>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-envelope"></i> {{ $merchant->email }}
                                </p>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-phone"></i> {{ $merchant->no_hp }}
                                </p>
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-map-marker-alt"></i> {{ $merchant->alamat_toko }}
                                </p>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-calendar"></i> Disetujui pada: {{ $merchant->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-success">
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('admin.merchants.show', $merchant->id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Backup search functions in case head scripts don't load
    if (typeof searchMerchants === 'undefined') {
        console.log('🔄 Loading backup search functions...');
        
        window.searchMerchants = function(searchTerm) {
            try {
                searchTerm = searchTerm.toLowerCase().trim();
                console.log('🔍 BACKUP SEARCH - Term:', `"${searchTerm}"`);
                
                const merchantCards = document.querySelectorAll('.col-md-6.col-lg-4');
                const searchResult = document.getElementById('searchResult');
                const clearBtn = document.getElementById('clearSearch');
                let visibleCount = 0;
                
                console.log('📋 Found', merchantCards.length, 'merchant cards');
                
                merchantCards.forEach((card, index) => {
                    const cardText = card.textContent.toLowerCase();
                    const isMatch = searchTerm === '' || cardText.includes(searchTerm);
                    
                    card.style.display = isMatch ? 'block' : 'none';
                    if (isMatch) visibleCount++;
                });
                
                if (searchResult) {
                    if (searchTerm) {
                        searchResult.textContent = `Menampilkan ${visibleCount} dari ${merchantCards.length} merchant untuk "${searchTerm}"`;
                        searchResult.style.color = visibleCount > 0 ? '#28a745' : '#dc3545';
                    } else {
                        searchResult.textContent = `Menampilkan ${visibleCount} merchant`;
                        searchResult.style.color = '#6c757d';
                    }
                }
                
                if (clearBtn) {
                    if (searchTerm) {
                        clearBtn.classList.add('show');
                    } else {
                        clearBtn.classList.remove('show');
                    }
                }
                
                console.log('✅ BACKUP SEARCH COMPLETE - Visible:', visibleCount);
            } catch (error) {
                console.error('❌ Backup search error:', error);
            }
        };
        
        window.clearSearch = function() {
            console.log('🗑️ Backup clear search called');
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
                searchMerchants('');
                searchInput.focus();
            }
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize search result display
        if (typeof searchMerchants === 'function') {
            searchMerchants('');
        }
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Filter by date functionality
        window.filterByDate = function(period, buttonElement) {
            const today = new Date();
            const cards = document.querySelectorAll('.col-md-6.col-lg-4');
            
            // Clear search input when filtering by date
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            cards.forEach(card => {
                // Find date text in the card
                const cardTexts = card.querySelectorAll('.card-text');
                let dateText = '';
                
                // Look for text containing "Disetujui pada:"
                cardTexts.forEach(text => {
                    if (text.textContent.includes('Disetujui pada:')) {
                        dateText = text.textContent;
                    }
                });
                
                if (dateText) {
                    // Extract date from "Disetujui: DD/MM/YYYY HH:MM" format
                    const dateMatch = dateText.match(/(\d{2}\/\d{2}\/\d{4})/);
                    if (dateMatch) {
                        const [day, month, year] = dateMatch[1].split('/');
                        const approvedDate = new Date(year, month - 1, day);
                        
                        let show = false;
                        
                        switch(period) {
                            case 'today':
                                show = approvedDate.toDateString() === today.toDateString();
                                break;
                            case 'week':
                                const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                                show = approvedDate >= weekAgo;
                                break;
                            case 'month':
                                const monthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000);
                                show = approvedDate >= monthAgo;
                                break;
                            default:
                                show = true;
                        }
                        
                        card.style.display = show ? 'block' : 'none';
                    } else {
                        card.style.display = 'block'; // Show if can't parse date
                    }
                } else {
                    card.style.display = 'block'; // Show if no date found
                }
            });
            
            // Update active button styling
            document.querySelectorAll('.btn-outline-secondary').forEach(btn => {
                btn.classList.remove('active');
            });
            if (buttonElement) {
                buttonElement.classList.add('active');
            }
            
            // Update search results after filtering
            const visibleCards = Array.from(cards).filter(card => 
                card.style.display !== 'none'
            );
            const searchResult = document.getElementById('searchResult');
            if (searchResult) {
                const periodNames = {
                    'all': 'semua periode',
                    'today': 'hari ini',
                    'week': 'minggu ini',
                    'month': 'bulan ini'
                };
                searchResult.textContent = `Menampilkan ${visibleCards.length} merchant (${periodNames[period] || period})`;
                searchResult.style.color = '#6c757d';
            }
            
            console.log(`🔍 Filter applied: ${period}, visible: ${visibleCards.length}/${cards.length}`);
        };

        // Enhanced functionality for approved merchants
        window.showQuickInfo = function(merchantId) {
            // Show quick info modal for merchant
            alert('Quick info untuk merchant ID: ' + merchantId);
        };

        window.refreshPage = function() {
            location.reload();
        };

        // Auto refresh with countdown (5 minutes = 300 seconds)
        let countdown = 300;
        const countdownElement = document.getElementById('refreshCountdown');
        
        function updateCountdown() {
            const minutes = Math.floor(countdown / 60);
            const seconds = countdown % 60;
            countdownElement.textContent = `Refresh dalam ${minutes}:${seconds.toString().padStart(2, '0')}`;
            countdown--;
            
            if (countdown < 0) {
                location.reload();
            }
        }
        
        // Update countdown immediately and then every second
        updateCountdown();
        setInterval(updateCountdown, 1000);
    });
</script>
@endpush