<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Australia & NZ Zone Delivery | Smart Freight Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { background: #eef2f7; font-family: 'Inter', 'Segoe UI', system-ui, sans-serif; }
        .glass-card { background: rgba(255,255,255,0.96); border-radius: 32px; box-shadow: 0 20px 35px -12px rgba(0,0,0,0.08); }
        .zone-badge-modern { display: inline-flex; align-items: center; gap: 8px; padding: 8px 24px; border-radius: 60px; font-weight: 700; font-size: 1.1rem; }
        .zone-green { background: linear-gradient(105deg, #059669 0%, #10b981 100%); color: white; }
        .zone-blue { background: linear-gradient(105deg, #2563eb 0%, #3b82f6 100%); color: white; }
        .zone-red { background: linear-gradient(105deg, #dc2626 0%, #f97316 100%); color: white; }
        .legend-pill { display: inline-flex; align-items: center; gap: 8px; background: white; border-radius: 40px; padding: 6px 18px; font-weight: 500; font-size: 0.85rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .search-card-modern { background: white; border-radius: 28px; padding: 1.8rem; box-shadow: 0 8px 20px rgba(0,0,0,0.02); }
        .form-modern { border-radius: 20px !important; border: 1.5px solid #e2e8f0 !important; padding: 12px 16px !important; transition: all 0.2s; background-color: #ffffff; }
        .form-modern:focus { border-color: #3b82f6 !important; box-shadow: 0 0 0 3px rgba(59,130,246,0.2) !important; }
        .btn-primary-modern { background: linear-gradient(95deg, #1e293b 0%, #0f172a 100%); border: none; border-radius: 40px; padding: 12px 20px; font-weight: 600; transition: all 0.2s; }
        .btn-primary-modern:hover { background: linear-gradient(95deg, #0f172a 0%, #020617 100%); transform: translateY(-1px); }
        .btn-outline-clear { border-radius: 40px; padding: 12px 20px; border: 1.5px solid #cbd5e1; background: white; color: #334155; }
        .result-hero { background: white; border-radius: 28px; padding: 1.5rem; margin-top: 28px; }
        .vertical-rate-table { width: 100%; border-collapse: separate; border-spacing: 0; background: #ffffff; border-radius: 24px; overflow: hidden; }
        .vertical-rate-table th { background: #f8fafc; padding: 16px 12px; font-weight: 700; border-bottom: 1.5px solid #e2e8f0; color: #1e293b; }
        .vertical-rate-table td { padding: 14px 12px; text-align: center; border-bottom: 1px solid #f1f5f9; background: white; }
        .autocomplete-items { position: absolute; background: white; border-radius: 20px; border: 1px solid #e2e8f0; max-height: 260px; overflow-y: auto; z-index: 1050; width: 100%; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .autocomplete-item { padding: 12px 16px; cursor: pointer; border-bottom: 1px solid #f1f5f9; }
        .autocomplete-item:hover { background: #f8fafc; }
        .drop-zone-modern { border: 2px dashed #cbd5e1; border-radius: 32px; background: #fefefe; transition: all 0.25s; text-align: center; cursor: pointer; }
        .drop-zone-modern:hover { border-color: #3b82f6; background: #f1f5ff; }
        .table-responsive-modern table { border-collapse: separate; border-spacing: 0 8px; }
        .table-responsive-modern th { background: #f1f5f9; padding: 14px 16px; font-weight: 600; border: none; border-radius: 18px 18px 8px 8px; }
        .table-responsive-modern td { background: white; padding: 14px 16px; border: none; border-radius: 18px; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
        .nav-pills-custom .nav-link { border-radius: 40px; margin: 0 5px; font-weight: 500; }
        .import-log-card { background: #f9fafb; border-radius: 24px; padding: 12px; }
        footer { font-size: 0.8rem; }
        @media (max-width: 768px) { .vertical-rate-table { font-size: 0.75rem; } .vertical-rate-table th, .vertical-rate-table td { padding: 10px 6px; } }
        .loading { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 30px; z-index: 9999; box-shadow: 0 20px 30px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<div class="container py-4 py-md-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h1 class="display-6 fw-bold" style="background: linear-gradient(135deg, #0f2b3d, #1e4a6e); background-clip: text; -webkit-background-clip: text; color: transparent;">
                <i class="fas fa-truck-fast text-primary me-2"></i> Zone Dispatch
            </h1>
            <p class="text-muted">Australia & New Zealand · zone-based delivery · AUD/INR rates</p>
        </div>
        <div class="mt-2 mt-md-0">
            <div class="d-flex gap-2 flex-wrap">
                <span class="legend-pill"><span class="badge bg-success rounded-pill">🟢</span>METRO</span>
                <span class="legend-pill"><span class="badge bg-primary rounded-pill">🔵</span>NON METRO</span>
                <span class="legend-pill"><span class="badge bg-danger rounded-pill">🔴</span>REMOTE</span>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <ul class="nav nav-pills nav-pills-custom" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#search-tab" type="button" role="tab">
                        <i class="fas fa-map-pin me-1"></i> Zone Finder
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#import-tab" type="button" role="tab">
                        <i class="fas fa-database me-1"></i> Import Data
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-4">
            <div class="tab-content">
                <!-- SEARCH TAB -->
                <div class="tab-pane fade show active" id="search-tab" role="tabpanel">
                    <div class="search-card-modern">
                        <div class="row g-4 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold"><i class="fas fa-globe-americas text-primary"></i> Country</label>
                                <select id="country" class="form-select form-modern">
                                    <option value="Both" selected>🌏 Both (Australia & NZ)</option>
                                    <option value="Australia">🇦🇺 Australia</option>
                                    <option value="New Zealand">🇳🇿 New Zealand</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold"><i class="fas fa-building"></i> Suburb / City / Town</label>
                                <div style="position: relative;">
                                    <input type="text" id="suburb" class="form-control form-modern" placeholder="e.g., Melbourne, Albany, Sydney" autocomplete="off">
                                    <div id="suburb-autocomplete" class="autocomplete-items" style="display:none;"></div>
                                </div>
                                <small class="text-muted">Start typing for suggestions</small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold"><i class="fas fa-mail-bulk"></i> Postcode / ZIP</label>
                                <div style="position: relative;">
                                    <input type="text" id="zipcode" class="form-control form-modern" placeholder="e.g., 3000, 632, 2019" autocomplete="off">
                                    <div id="zip-autocomplete" class="autocomplete-items" style="display:none;"></div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary-modern w-100" onclick="searchZone()"><span style="color:white"><i class="fas fa-search"></i> Search</span></button>
                                    <button class="btn btn-outline-clear" onclick="clearSearch()" title="Clear"><i class="fas fa-undo-alt"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="alert alert-light border-0 bg-light rounded-4 py-2 px-3">
                                    <i class="fas fa-lightbulb text-warning"></i> <strong>Smart tip:</strong> Search by suburb/town name OR postcode — supports both Australia & New Zealand
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="results" style="display: none;">
                        <div class="result-hero">
                            <div id="zoneDisplay"></div>
                            <div id="pricingDisplay"></div>
                            <div class="mt-4 pt-2">
                                <h5 class="fw-semibold"><i class="fas fa-location-dot me-2 text-secondary"></i> Matching locations <span id="resultCount">0</span></h5>
                                <div class="table-responsive-modern">
                                    <table class="table w-100">
                                        <thead><tr><th>ZIP/Postcode</th><th>Suburb / Town</th><th>Country</th><th>Toll Type</th><th>Zone</th></tr></thead>
                                        <tbody id="locationsTable"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="noResults" class="alert alert-warning mt-4 rounded-4" style="display: none;">
                        <i class="fas fa-exclamation-triangle"></i> No delivery data found. Try another suburb/postcode or import data.
                    </div>
                </div>

                <!-- IMPORT TAB -->
                <div class="tab-pane fade" id="import-tab" role="tabpanel">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="drop-zone-modern p-5 text-center" id="dropZone" onclick="document.getElementById('excelFile').click()">
                                <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                <h5>Drag & drop or click to upload</h5>
                                <p class="text-muted">.xlsx, .xls, .csv (Max 20MB)</p>
                                <p class="small text-secondary">Australia: ZIP CODE, ZIP CODE, NEW ZONE, Toll, Suburb | NZ: Town, POSTCODE, Zone</p>
                            </div>
                            <input type="file" id="excelFile" accept=".xlsx,.xls,.csv" style="display: none;" onchange="handleFileSelect(this)">
                            <div class="mt-3 form-check">
                                <input class="form-check-input" type="checkbox" id="replaceData" checked>
                                <label class="form-check-label">Replace existing data (clear old before import)</label>
                            </div>
                            <div class="import-status mt-3" id="importStatus" style="display:none;">
                                <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%"></div></div>
                                <p class="text-center mt-2" id="importMessage">Processing...</p>
                            </div>
                            <div id="importResult" class="mt-3"></div>
                            <div class="mt-5">
                                <h6><i class="fas fa-history"></i> Import history</h6>
                                <div id="importLog" class="import-log-card"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="text-center text-muted mt-4 small">© Australia & New Zealand Zone Delivery — dynamic rates & zones</footer>
</div>
<div class="loading"><div class="spinner-border text-primary"></div><p class="mt-2">Fetching zone data...</p></div>
<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>
<script>
    const API_BASE = 'api';
    let searchTimeout;

    // Helper function to map zones to new categories
    function getTollCategory(zone) {
        // Map ZONE 1 -> METRO, ZONE 2 -> NON METRO, ZONE 3 -> REMOTE
        if (zone === 'ZONE 1') return 'METRO';
        if (zone === 'ZONE 2') return 'NON METRO';
        if (zone === 'ZONE 3') return 'REMOTE';
        return zone;
    }

    function getCategoryClass(category) {
        // Different styling for each category
        if (category === 'METRO') return 'bg-success';
        if (category === 'NON METRO') return 'bg-primary';
        if (category === 'REMOTE') return 'bg-danger';
        return 'bg-secondary';
    }

    function getCategoryIcon(category) {
        if (category === 'METRO') return '🏙️';
        if (category === 'NON METRO') return '🏘️';
        if (category === 'REMOTE') return '🌾';
        return '📍';
    }

    $('#suburb').on('input', function() { clearTimeout(searchTimeout); const q = $(this).val(); if(q.length>=2) searchTimeout=setTimeout(()=>getAutocomplete('suburb',q),280); else $('#suburb-autocomplete').empty().hide(); });
    $('#zipcode').on('input', function() { clearTimeout(searchTimeout); const q = $(this).val(); if(q.length>=2) searchTimeout=setTimeout(()=>getAutocomplete('zip',q),280); else $('#zip-autocomplete').empty().hide(); });

    function getAutocomplete(type, query) {
        const country = $('#country').val();
        $.get(`${API_BASE}/autocomplete.php`, { q: query, country: country }, function(data) {
            if(data.success && data.suggestions?.length){
                let html='';
                data.suggestions.forEach(item=>{
                    const itemCountry = item.country || 'Australia';
                    const flag = itemCountry === 'New Zealand' ? '🇳🇿' : '🇦🇺';
                    const category = getTollCategory(item.new_zone);
                    const categoryClass = getCategoryClass(category);
                    
                    if(type==='suburb') 
                        html+=`<div class="autocomplete-item" onclick="selectSuburb('${escapeQuote(item.suburb)}','${item.zipcode}')">
                            <strong>${flag} ${escapeHtml(item.suburb)}</strong> - ${item.zipcode} 
                            <span class="badge ${categoryClass} ms-1">${category}</span>
                        </div>`;
                    else 
                        html+=`<div class="autocomplete-item" onclick="selectZip('${item.zipcode}','${escapeQuote(item.suburb)}')">
                            <strong>${flag} ${item.zipcode}</strong> - ${item.suburb} 
                            <span class="badge ${categoryClass}">${category}</span>
                        </div>`;
                });
                $(`#${type === 'suburb' ? 'suburb' : 'zip'}-autocomplete`).html(html).show();
            } else $(`#${type==='suburb'?'suburb':'zip'}-autocomplete`).empty().hide();
        }).fail(()=>{});
    }

    function escapeQuote(str){ return str.replace(/'/g, "\\'"); }
    function escapeHtml(str){ if(!str) return ''; return str.replace(/[&<>]/g, function(m){ if(m==='&') return '&amp;'; if(m==='<') return '&lt;'; if(m==='>') return '&gt;'; return m;}); }
    function selectSuburb(suburb, zipcode){ $('#suburb').val(suburb); $('#zipcode').val(zipcode); $('#suburb-autocomplete').empty().hide(); }
    function selectZip(zipcode, suburb){ $('#zipcode').val(zipcode); $('#suburb').val(suburb); $('#zip-autocomplete').empty().hide(); }
    $(document).click(e=>{ if(!$(e.target).closest('#suburb').length) $('#suburb-autocomplete').hide(); if(!$(e.target).closest('#zipcode').length) $('#zip-autocomplete').hide(); });

    function buildVerticalPricingTable(zoneName, rates, serviceLabel) {
        const sorted = [...rates].sort((a,b) => parseFloat(a.weight_kg) - parseFloat(b.weight_kg));
        const category = getTollCategory(zoneName);
        
        let thead = `<tr><th>Shipping Rates<br>${category}</th>`;
        sorted.forEach(r => { thead += `<th>${r.weight_kg} kg</th>`; });
        thead += `</tr>`;
        
        let audRow = `<tr><td class="fw-semibold">Price (AUD $)</td>`;
        sorted.forEach(r => { audRow += `<td class="text-primary fw-bold">$${parseFloat(r.price_aud).toFixed(2)}</td>`; });
        audRow += `</tr>`;
        
        let inrRow = `<tr><td class="fw-semibold">Price (INR ₹)</td>`;
        sorted.forEach(r => { const inrVal = (parseFloat(r.price_aud) * 20).toFixed(2); inrRow += `<td>₹${inrVal}</td>`; });
        inrRow += `</tr>`;
        
        let serviceRow = `<tr><td class="fw-semibold">Service Type</td>`;
        sorted.forEach(() => { serviceRow += `<td>${serviceLabel}</td>`; });
        serviceRow += `</tr>`;
        
        return `<table class="vertical-rate-table">${thead}${audRow}${inrRow}${serviceRow}atable`;
    }

    function searchZone() {
        const suburb = $('#suburb').val().trim();
        const zipcode = $('#zipcode').val().trim();
        const country = $('#country').val();
        if(!suburb && !zipcode) { alert('Please enter Suburb/Town or Postcode/ZIP'); return; }
        $('.loading').show();
        $.get(`${API_BASE}/search.php`, { suburb: suburb, zipcode: zipcode, country: country }, function(response) {
            $('.loading').hide();
            if(!response.success || !response.found) { $('#results').hide(); $('#noResults').show(); return; }
            $('#noResults').hide(); $('#results').show();
            $('#resultCount').text(response.count);
            const primary = response.locations[0];
            const zone = response.primary_zone || primary.new_zone;
            const category = getTollCategory(zone);
            const categoryClass = getCategoryClass(category);
            const categoryIcon = getCategoryIcon(category);
            
            let categoryText = '';
            if(category === 'METRO') categoryText = '🏙️ Metro / Capital City';
            else if(category === 'NON METRO') categoryText = '🏘️ Non Metro / Regional Area';
            else categoryText = '🌾 Remote / Rural';
            
            const displayCountry = primary.country || (country === 'Both' ? 'Australia/NZ' : country);
            const zipDisplay = primary.zip_code || primary.zip_code_b || zipcode || '-';
            const flag = displayCountry === 'New Zealand' ? '🇳🇿' : '🇦🇺';
            
            $('#zoneDisplay').html(`
                <div class="text-center text-md-start d-md-flex justify-content-between align-items-center">
                    <div>
                        <div class="zone-badge-modern ${categoryClass} mb-2 mb-md-0">
                            <i class="fas fa-map-marker-alt me-2"></i>${category}
                        </div>
                        <h3 class="mt-2">${flag} ${escapeHtml(primary.suburb_state || primary.suburb || '-')}</h3>
                        <p class="text-muted"><i class="fas fa-globe"></i> ${displayCountry} &nbsp;|&nbsp; <i class="fas fa-code"></i> ${displayCountry === 'New Zealand' ? 'Postcode' : 'ZIP'}: <strong>${zipDisplay}</strong> &nbsp;|&nbsp; <i class="fas fa-road"></i> Toll: ${primary.toll_zip_code || 'Standard'}</p>
                    </div>
                    <div>
                        <span class="badge ${categoryClass} fs-6 p-3">
                            ${categoryIcon} ${categoryText}
                        </span>
                    </div>
                </div>
                <hr class="my-3">
            `);
            
            if(response.pricing && response.pricing.length){
                let pricingHtml = `<div class="mt-3"><ul class="nav nav-pills mb-3 gap-2" id="pricingTabList">`;
                response.pricing.forEach((p, idx) => {
                    const activeClass = (p.zone_name === zone) ? 'active' : '';
                    const cat = getTollCategory(p.zone_name);
                    pricingHtml += `<li class="nav-item"><button class="nav-link btn-sm ${activeClass}" style="border-radius:40px;" data-zone="${p.zone_name.replace(/\s/g,'')}" onclick="switchPricingHoriz('${p.zone_name.replace(/\s/g,'')}')">${cat}</button></li>`;
                });
                pricingHtml += `</ul><div id="pricingHorizContainer">`;
                
                response.pricing.forEach((p, idx) => {
                    const isVisible = (p.zone_name === zone);
                    const zoneKey = p.zone_name.replace(/\s/g,'');
                    let serviceLabel = 'Standard';
                    if(p.zone_name === 'ZONE 2') serviceLabel = 'Regional';
                    if(p.zone_name === 'ZONE 3') serviceLabel = 'Remote';
                    if(p.zone_name === 'ZONE 1') serviceLabel = 'Metro Express';
                    const tableHtml = buildVerticalPricingTable(p.zone_name, p.rates, serviceLabel);
                    pricingHtml += `<div id="pane-${zoneKey}" style="display:${isVisible ? 'block' : 'none'}" class="mt-2">${tableHtml}</div>`;
                });
                pricingHtml += `</div>`;
                $('#pricingDisplay').html(pricingHtml);
            } else {
                $('#pricingDisplay').html(`<div class="alert alert-info">No pricing tables available.</div>`);
            }
            
            let locationsHtml = '';
            const categoryColors = {'METRO':'success', 'NON METRO':'primary', 'REMOTE':'danger'};
            response.locations.forEach(loc => {
                let zipValue = loc.zip_code || loc.zip_code_b || '-';
                const locCountry = loc.country || 'Australia';
                const locFlag = locCountry === 'New Zealand' ? '🇳🇿' : '🇦🇺';
                const locCategory = getTollCategory(loc.new_zone);
                locationsHtml += `<tr>
                    <td><code>${escapeHtml(zipValue)}</code></td>
                    <td><strong>${locFlag} ${escapeHtml(loc.suburb_state || loc.suburb || '-')}</strong></td>
                    <td>${locCountry}</td>
                    <td>${escapeHtml(loc.toll_zip_code || '-')}</td>
                    <td><span class="badge bg-${categoryColors[locCategory]}">${locCategory}</span></td>
                </tr>`;
            });
            $('#locationsTable').html(locationsHtml);
            $('#results')[0].scrollIntoView({ behavior: 'smooth' });
        }).fail(function(xhr) { $('.loading').hide(); alert('API error: Please check backend connection.'); });
    }

    function switchPricingHoriz(zoneKey) {
        $('[id^="pane-"]').hide();
        $(`#pane-${zoneKey}`).show();
        $('#pricingTabList .nav-link').removeClass('active');
        $(`#pricingTabList button[data-zone="${zoneKey}"]`).addClass('active');
    }
    window.switchPricingHoriz = switchPricingHoriz;

    function clearSearch() { $('#country').val('Both'); $('#suburb').val(''); $('#zipcode').val(''); $('#results').hide(); $('#noResults').hide(); $('#suburb-autocomplete').empty().hide(); $('#zip-autocomplete').empty().hide(); }

    let selectedFile = null;
    
    // NEW FUNCTION: Convert Excel to CSV
    function convertExcelToCSV(file, callback) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            try {
                const data = new Uint8Array(e.target.result);
                const workbook = XLSX.read(data, { type: 'array' });
                const firstSheetName = workbook.SheetNames[0];
                const worksheet = workbook.Sheets[firstSheetName];
                const csv = XLSX.utils.sheet_to_csv(worksheet);
                
                if (!csv || csv.trim() === '') {
                    throw new Error('No data found in Excel file');
                }
                
                const newFileName = file.name.replace(/\.(xlsx|xls)$/i, '.csv');
                callback(csv, newFileName);
                
            } catch (error) {
                console.error('Conversion error:', error);
                $('#importStatus').hide();
                $('#importResult').html(`<div class="alert alert-danger">❌ Failed to convert Excel file: ${error.message}</div>`).show();
                resetDropzone();
            }
        };
        
        reader.onerror = function() {
            $('#importStatus').hide();
            $('#importResult').html('<div class="alert alert-danger">❌ Failed to read Excel file</div>').show();
            resetDropzone();
        };
        
        reader.readAsArrayBuffer(file);
    }
    
    // MODIFIED: Handle file select with Excel conversion
    function handleFileSelect(input) { 
        if(input.files && input.files[0]){ 
            const file = input.files[0];
            const ext = file.name.split('.').pop().toLowerCase();
            
            if(ext === 'csv') {
                // CSV file - upload directly
                selectedFile = file;
                $('#dropZone h5').html(`<i class="fas fa-file-csv fa-2x"></i> ${file.name}`);
                performImport();
            } 
            else if(ext === 'xlsx' || ext === 'xls') {
                // Excel file - convert to CSV first
                $('#importStatus').show();
                $('.progress-bar').css('width', '20%');
                $('#importMessage').text('Converting Excel to CSV...');
                
                convertExcelToCSV(file, function(csvData, newFileName) {
                    const blob = new Blob([csvData], { type: 'text/csv' });
                    selectedFile = new File([blob], newFileName, { type: 'text/csv' });
                    $('#dropZone h5').html(`<i class="fas fa-file-excel fa-2x"></i> ${file.name} (converted to CSV)`);
                    $('#importMessage').text('Conversion complete! Uploading...');
                    $('.progress-bar').css('width', '50%');
                    performImport();
                });
            } 
            else {
                alert('Invalid format. Please upload CSV or Excel (.xlsx, .xls) files');
                selectedFile = null;
                input.value = '';
                return;
            }
        } 
    }
    
    // MODIFIED: Drop zone handler with Excel conversion
    $('#dropZone').on('dragover', e=>e.preventDefault()).on('drop', function(e){ 
        e.preventDefault(); 
        const files = e.originalEvent.dataTransfer.files; 
        if(files.length){ 
            const file = files[0];
            const ext = file.name.split('.').pop().toLowerCase();
            
            if(ext === 'csv') {
                selectedFile = file;
                $('#dropZone h5').html(`<i class="fas fa-file-csv fa-2x"></i> ${file.name}`);
                performImport();
            }
            else if(ext === 'xlsx' || ext === 'xls') {
                $('#importStatus').show();
                $('.progress-bar').css('width', '20%');
                $('#importMessage').text('Converting Excel to CSV...');
                
                convertExcelToCSV(file, function(csvData, newFileName) {
                    const blob = new Blob([csvData], { type: 'text/csv' });
                    selectedFile = new File([blob], newFileName, { type: 'text/csv' });
                    $('#dropZone h5').html(`<i class="fas fa-file-excel fa-2x"></i> ${file.name} (converted to CSV)`);
                    $('#importMessage').text('Conversion complete! Uploading...');
                    $('.progress-bar').css('width', '50%');
                    performImport();
                });
            }
            else {
                alert('Invalid format. Please upload CSV or Excel files');
                return;
            }
        } 
    });
    
    // MODIFIED: performImport with better error handling
    function performImport(){
        if(!selectedFile){ alert('select file'); return; }
        const formData = new FormData(); 
        formData.append('excel_file', selectedFile); 
        formData.append('replace', $('#replaceData').is(':checked') ? '1' : '0');
        $('#importStatus').show(); 
        $('.progress-bar').css('width','30%'); 
        $('#importMessage').text('Uploading...');
        
        $.ajax({ 
            url: `${API_BASE}/import.php`, 
            type: 'POST', 
            data: formData, 
            processData: false, 
            contentType: false,
            xhr: function(){ 
                const xhr = new XMLHttpRequest(); 
                xhr.upload.addEventListener('progress', e=>{ 
                    if(e.lengthComputable){ 
                        let perc = Math.round((e.loaded/e.total)*70); 
                        $('.progress-bar').css('width', perc+'%'); 
                        $('#importMessage').text(`Upload ${perc}%`); 
                    } 
                }); 
                return xhr; 
            },
            success: function(resp){ 
                $('.progress-bar').css('width','100%');
                if(resp.success){ 
                    $('#importMessage').text('Import completed!'); 
                    $('#importResult').html(`<div class="alert alert-success rounded-4">✅ ${resp.message}<br>Rows: ${resp.total_rows} | Imported: ${resp.imported_rows} | Skipped: ${resp.skipped_rows}${resp.format ? ' | Format: ' + resp.format : ''}</div>`).show(); 
                    loadImportLog(); 
                    resetDropzone(); 
                }
                else{ 
                    $('#importResult').html(`<div class="alert alert-danger">❌ ${resp.error}</div>`).show(); 
                }
                setTimeout(()=>{ 
                    $('#importStatus').fadeOut(); 
                    $('.progress-bar').css('width','0%'); 
                }, 3000);
            }, 
            error: function(xhr, status, error){ 
                console.error('Upload error:', xhr.responseText);
                $('#importMessage').text('Import failed'); 
                $('#importResult').html('<div class="alert alert-danger">❌ Server error: ' + (xhr.responseText || error || 'Invalid CSV structure') + '<br><small>Please check file format and try again</small></div>').show(); 
                setTimeout(()=>$('#importStatus').fadeOut(),3000); 
            }
        });
    }
    
    function resetDropzone(){ 
        selectedFile=null; 
        $('#dropZone h5').html('<i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i><br>Drag & drop or click to upload'); 
        $('#excelFile').val(''); 
        $('#dropZone').css('border-color','#cbd5e1'); 
    }
    
    function loadImportLog(){ 
        $.get(`${API_BASE}/import_log.php`, function(resp){ 
            if(resp.success && resp.logs?.length){ 
                let html='<div class="table-responsive"><table class="table table-sm"> <thead> <tr><th>File</th><th>Imported</th><th>Skipped</th><th>Status</th><th>Date</th></tr> </thead><tbody>'; 
                resp.logs.forEach(log=>{ 
                    html+=`<tr><td>${(log.filename||'').substring(0,30)}</td><td>${log.imported_rows||0}</td><td>${log.skipped_rows||0}</td><td><span class="badge ${log.status==='success'?'bg-success':'bg-warning'}">${log.status}</span></td><td>${new Date(log.imported_at).toLocaleString()}</td></tr>`; 
                }); 
                html+='</tbody></table></div>'; 
                if(resp.total_records_in_db) html+=`<div class="mt-2 fw-bold">📦 Total zones in DB: ${resp.total_records_in_db}</div>`; 
                $('#importLog').html(html); 
            } else $('#importLog').html('<p class="text-muted">No imports yet. Upload CSV/Excel.</p>'); 
        }).fail(()=>$('#importLog').html('<p class="text-muted">Cannot load history</p>')); 
    }
    
    loadImportLog();
    $('#suburb, #zipcode').keypress(e=>{ if(e.which===13) searchZone(); });
</script>
</body>
</html>