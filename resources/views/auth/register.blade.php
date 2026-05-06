@extends('layouts.app')

@section('content')
<style>
    /* Hide global header/nav on auth pages (register) */
    header, nav, .top-promo, .navbar-clean { display: none !important; }
    /* Page background neutral so only the rounded card is visible */
    .login-wrap { padding: 1.5rem; background: #f3f6f9; }
    .login-card { max-width: 980px; width:100%; border-radius: 20px; overflow:hidden; background: var(--card-surface); }
    .login-left { background: transparent; position:relative; border-top-left-radius:20px; border-bottom-left-radius:20px; overflow:hidden; }
    /* Left panel title and paragraph should match login page */
    .login-left .h1, .login-left h1, .login-left p { color: #000000 !important; }
    .login-left .left-logo { position: absolute; top: 18px; left: 18px; z-index: 4; display:flex; align-items:center; gap:8px; }
    .login-left .left-logo img { height: 50px; width: auto; filter: none; }
    .login-left-bg { background-size: cover; background-position: center; }
    .left-testimonial { position: absolute; bottom: 28px; left: 24px; z-index: 4; max-width: 220px; }
    /* Bordered wrapper for the left text to match login page */
    .login-left .text-badge { border: 2px solid rgba(12,12,12,0.9); padding: 14px 18px; border-radius: 10px; background: rgba(255,255,255,0.04); display:inline-block; }
    .login-left .text-badge h1 { margin:0 0 8px 0; }
    .login-left .text-badge p { margin:0; font-weight:700; }

    :root { --login-accent: #8b5a3a; }
        :root{
            --login-accent: #8b5a3a;
            --left-brown-1: #4a2319;
            --left-brown-2: #6a3426;
            --right-dark: #2e1b16;
            --card-white: #5e2f24;
            --card-surface: #ffffff;
            --accent: #d8973a;
            --muted: #b99b8f;
            --img-color-1: #5a2f22; /* sampled image brown */
            --img-color-2: #caa179; /* sampled lighter tone */
            --input-bg: #ffffff; /* input white on white card */
            --input-color: #2e1b16;
            --input-border: #e6e6e6;
        }
    .login-form { background: transparent !important; color: #2e1b16; border-top-right-radius:20px; border-bottom-right-radius:20px; }
        /* Inputs use white background on the white card */
        .login-form .form-control { background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 6px; padding: 8px 10px; height:40px; font-size:0.95rem; color:var(--input-color); }
        .login-form .form-control::placeholder { color: rgba(46,31,24,0.45); }
        .login-form .form-control:focus { box-shadow: 0 6px 18px rgba(46,31,24,0.06); border-color: rgba(46,31,24,0.12); outline: none; }
    .login-form .form-label { font-weight:600; }
    .login-form .input-group-text { background: transparent; border: 1px solid #e9eef8; border-right: 0; color: var(--login-accent); border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .login-form .input-group .form-control:focus { box-shadow: 0 6px 20px rgba(111,66,193,0.08); border-color: var(--login-accent); }
    .btn-login { background: linear-gradient(90deg,#9e5031,#5e2f24); color: #fff; border:none; padding:8px 20px; border-radius:10px; font-weight:700; font-size:0.95rem; box-shadow:0 8px 22px rgba(94,47,34,0.18); height:44px; }
    .btn-login:hover { filter: brightness(1.03); }
    .text-muted.custom { color: var(--text-muted) !important; }
    .card.shadow-lg { box-shadow: 0 18px 44px rgba(59,42,35,0.08) !important; background: transparent !important; }
    /* Right/form column uses the same brown surface as login */
    .bg-white.login-form, .login-card .bg-white.login-form { background: var(--card-white) !important; }
    .login-form h2, .login-form p, .login-form label, .login-form .form-label, .login-form .form-check-label, .login-form .text-muted, .login-form .small { color: rgba(246,232,224,0.95) !important; }
    .login-form a { color: #f8e7db !important; }

    .register-grid .col-md-6 { padding-top: 0.5rem; }
    @media (max-width: 992px) {
        .login-left { display: block !important; width: 100%; min-height: 220px; background-size: cover; background-position: center; border-top-left-radius:20px; border-top-right-radius:20px; overflow:hidden; }
        .login-card .row.g-0 { flex-direction: column; }
        .login-form { border-radius: 0 0 20px 20px !important; }
    }
    /* Flatpickr footer/button styling to match mobile-style calendar */
    .flatpickr-calendar { z-index: 9999; }
    .flatpickr-confirmation { display:flex; justify-content:flex-end; gap:8px; padding:8px 10px; }
    .flatpickr-confirmation .flatpickr-confirm, .flatpickr-confirmation .flatpickr-reset { background: transparent; border: none; color: var(--login-accent); font-weight:600; cursor: pointer; }
    .flatpickr-confirmation .flatpickr-reset { color: #0d6efd; }
    .dob-year-select { background: transparent; border: 0; font-weight: 600; padding: 0 4px; }
</style>

<div class="d-flex align-items-center justify-content-center min-vh-100 login-wrap">
    <div class="card shadow-lg border-0 login-card">
        <div class="row g-0">
            <div class="col-lg-4 login-left login-left-bg" style="background-image: linear-gradient(rgba(0,0,0,0.18), rgba(0,0,0,0.12)), url('{{ asset('images/download.png') }}');">
                <div class="left-logo">
                    @if(file_exists(public_path('images/logo.png')))
                        <a href="/"><img src="{{ asset('images/logo.png') }}" alt="logo"></a>
                    @else
                        <span style="font-weight:800; color:var(--surface)">Thrifting</span>
                    @endif
                </div>
                <div class="h-100 d-flex flex-column justify-content-center align-items-start text-white p-5" style="position:relative; z-index:3;">
                    <div class="text-badge">
                        <h1 class="mb-3" style="font-size:2.25rem; font-weight:700;">Create Your Account</h1>
                        <p class="mb-4" style="font-size:1.05rem; max-width: 320px;">Join Thrifting - Buy and sell secondhand clothing securely</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 bg-white login-form">
                <div class="p-4 p-md-5">


                    <h2 class="fw-bold mb-2 text-center">Register</h2>
                    <p class="text-muted custom mb-4 text-center">Fill in your details to get started.</p>

                    <form method="POST" action="{{ route('auth.register.submit') }}">
                        @csrf
                        <input type="hidden" name="role" value="{{ $role }}">

                        <div class="row g-3 register-grid">
                            <div class="col-md-6">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" placeholder="Enter your first name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" placeholder="Enter your last name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="your.email@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number *</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+975 XXXX XXXX" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender *</label>
                                <select class="form-select" name="gender" required>
                                    <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CID</label>
                                <input type="text" name="cid" class="form-control" value="{{ old('cid') }}" placeholder="CID">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date of Birth</label>
                                <div class="input-group">
                                    <input type="text" id="dob_display" class="form-control" placeholder="dd/mm/yyyy" value="{{ old('dob') ? \Carbon\Carbon::parse(old('dob'))->format('d/m/Y') : '' }}">
                                    <button type="button" id="dob_picker_btn" class="input-group-text" style="cursor:pointer;">
                                        <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="dob" id="dob" value="{{ old('dob') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address *</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="City, Bhutan" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-login btn-lg w-100">Create Account</button>
                            </div>
                        </div>
                    </form>

                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.css">
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
                    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/confirmDate/confirmDate.js"></script>
                    <script>
                        (function(){
                            const form = document.querySelector('form[action="{{ route('auth.register.submit') }}"]');
                            if (!form) return;
                            const dobDisplay = document.getElementById('dob_display');
                            const dobHidden = document.getElementById('dob');
                            const pickerBtn = document.getElementById('dob_picker_btn');

                            function parseDMY(v){
                                const m = v.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                                if(!m) return null;
                                const d = parseInt(m[1],10), mo = parseInt(m[2],10), y = parseInt(m[3],10);
                                const dt = new Date(y, mo-1, d);
                                if(dt.getFullYear() !== y || dt.getMonth() !== mo-1 || dt.getDate() !== d) return null;
                                return dt;
                            }

                            function updateDobMonthOptions(instance){
                                const monthSelect = instance.monthElements && instance.monthElements[0];
                                if(!monthSelect) return;

                                const months = instance.l10n && instance.l10n.months ? instance.l10n.months.longhand : [];
                                if(months.length === 12 && monthSelect.options.length !== 12){
                                    monthSelect.innerHTML = '';
                                    months.forEach(function(label, index){
                                        const opt = document.createElement('option');
                                        opt.value = String(index);
                                        opt.textContent = label;
                                        monthSelect.appendChild(opt);
                                    });
                                }

                                const minDate = instance.config.minDate instanceof Date ? instance.config.minDate : null;
                                const maxDate = instance.config.maxDate instanceof Date ? instance.config.maxDate : null;
                                const minMonth = (minDate && instance.currentYear === minDate.getFullYear()) ? minDate.getMonth() : 0;
                                const maxMonth = (maxDate && instance.currentYear === maxDate.getFullYear()) ? maxDate.getMonth() : 11;

                                Array.from(monthSelect.options).forEach(function(opt, index){
                                    opt.disabled = index < minMonth || index > maxMonth;
                                });

                                monthSelect.value = String(instance.currentMonth);
                                if(!monthSelect.dataset.dobBound){
                                    monthSelect.addEventListener('change', function(){
                                        instance.changeMonth(parseInt(this.value, 10));
                                    });
                                    monthSelect.dataset.dobBound = '1';
                                }
                            }

                            function ensureDobYearDropdown(instance){
                                const yearInput = instance.currentYearElement;
                                if(!yearInput) return;

                                const minYear = instance.config.minDate instanceof Date ? instance.config.minDate.getFullYear() : 1900;
                                const maxYear = instance.config.maxDate instanceof Date ? instance.config.maxDate.getFullYear() : new Date().getFullYear();

                                let yearSelect = yearInput;
                                if(yearInput.tagName !== 'SELECT'){
                                    yearSelect = document.createElement('select');
                                    yearSelect.className = (yearInput.className || '') + ' dob-year-select';
                                    yearSelect.setAttribute('aria-label', 'Year');
                                    yearInput.parentNode.replaceChild(yearSelect, yearInput);
                                    instance.currentYearElement = yearSelect;

                                    yearSelect.addEventListener('change', function(){
                                        instance.changeYear(parseInt(this.value, 10));
                                    });
                                }else if(!yearSelect.classList.contains('dob-year-select')){
                                    yearSelect.classList.add('dob-year-select');
                                }

                                yearSelect.innerHTML = '';
                                for(let y = maxYear; y >= minYear; y--){
                                    const opt = document.createElement('option');
                                    opt.value = String(y);
                                    opt.textContent = String(y);
                                    yearSelect.appendChild(opt);
                                }
                                yearSelect.value = String(instance.currentYear);
                            }

                            // Initialize flatpickr if available
                            let dobFp = null;
                            try{
                                if(window.flatpickr && dobDisplay){
                                    dobFp = flatpickr(dobDisplay, {
                                        dateFormat: 'd/m/Y',
                                        maxDate: 'today',
                                        minDate: '1900-01-01',
                                        allowInput: true,
                                        disableMobile: true,
                                        monthSelectorType: 'dropdown',
                                        plugins: [new confirmDatePlugin({ confirmText: 'OK', showAlways: false })],
                                        onReady: function(selectedDates, dateStr, instance){
                                            try{
                                                const footer = instance.calendarContainer.querySelector('.flatpickr-confirmation');
                                                if(footer && !footer.querySelector('.flatpickr-reset')){
                                                    const resetBtn = document.createElement('button');
                                                    resetBtn.type = 'button';
                                                    resetBtn.className = 'flatpickr-reset';
                                                    resetBtn.textContent = 'Reset';
                                                    resetBtn.style.marginRight = '8px';
                                                    resetBtn.addEventListener('click', function(){
                                                        instance.clear();
                                                        if(dobHidden) dobHidden.value = '';
                                                    });
                                                    footer.insertBefore(resetBtn, footer.firstChild);
                                                }
                                            }catch(e){ console.warn('could not add reset button', e); }
                                            updateDobMonthOptions(instance);
                                            ensureDobYearDropdown(instance);
                                        },
                                        onOpen: function(selectedDates, dateStr, instance){
                                            updateDobMonthOptions(instance);
                                            ensureDobYearDropdown(instance);
                                        },
                                        onMonthChange: function(selectedDates, dateStr, instance){
                                            updateDobMonthOptions(instance);
                                            ensureDobYearDropdown(instance);
                                        },
                                        onYearChange: function(selectedDates, dateStr, instance){
                                            updateDobMonthOptions(instance);
                                            ensureDobYearDropdown(instance);
                                        },
                                        onChange: function(selectedDates){
                                            if(selectedDates && selectedDates.length){
                                                const dt = selectedDates[0];
                                                const iso = dt.getFullYear().toString().padStart(4,'0') + '-' + (dt.getMonth()+1).toString().padStart(2,'0') + '-' + dt.getDate().toString().padStart(2,'0');
                                                dobHidden.value = iso;
                                                dobDisplay.value = ('0'+dt.getDate()).slice(-2)+'/'+('0'+(dt.getMonth()+1)).slice(-2)+'/'+dt.getFullYear();
                                            }
                                        }
                                    });
                                }
                            }catch(e){ console.warn('flatpickr init failed', e); }

                            if(pickerBtn){
                                pickerBtn.addEventListener('click', function(){
                                    if(dobFp && typeof dobFp.open === 'function'){
                                        dobFp.open();
                                    } else if(dobDisplay){
                                        dobDisplay.focus();
                                    }
                                });
                            }

                            form.addEventListener('submit', function(e){
                                if(!dobDisplay) return;
                                const v = dobDisplay.value.trim();
                                if(v === ''){
                                    dobHidden.value = '';
                                    return;
                                }

                                // If flatpickr already populated hidden value, allow it
                                if(dobHidden.value && /\d{4}-\d{2}-\d{2}/.test(dobHidden.value)) return;

                                const dt = parseDMY(v);
                                if(!dt){
                                    e.preventDefault();
                                    alert('Please enter a valid Date of Birth in dd/mm/yyyy format');
                                    dobDisplay.focus();
                                    return false;
                                }
                                // set hidden ISO value yyyy-mm-dd
                                const iso = dt.getFullYear().toString().padStart(4,'0') + '-' + (dt.getMonth()+1).toString().padStart(2,'0') + '-' + dt.getDate().toString().padStart(2,'0');
                                dobHidden.value = iso;
                            });
                        })();
                    </script>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const dobPickerBtn = document.getElementById('dob_picker_btn');
                            const dobInput = document.getElementById('dob');
                            const dobDisplay = document.getElementById('dob_display');

                            dobPickerBtn.addEventListener('click', function() {
                                const picker = new flatpickr(dobDisplay, {
                                    dateFormat: 'd/m/Y',
                                    defaultDate: dobInput.value ? new Date(dobInput.value) : null,
                                    maxDate: new Date(), // Prevent future dates
                                    onChange: function(selectedDates, dateStr) {
                                        dobInput.value = selectedDates[0].toISOString().split('T')[0];
                                    }
                                });
                                picker.open();
                            });
                        });
                    </script>

                    <div class="text-center mt-4">
                        <small class="text-muted">Already registered? <a href="{{ route('auth.login', ['role' => $role]) }}" class="fw-semibold">Login</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

