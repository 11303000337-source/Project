@extends('layouts.seller')

@section('title', 'Add New Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Add New Product</h3>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Upload Side Images</div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    @for($i=0;$i<4;$i++)
                        <div class="col-6">
                            <div class="position-relative">
                                <label for="imageBoxInput{{ $i }}" class="d-block border rounded p-3 text-center image-box" data-index="{{ $i }}">
                                    <img src="" alt="Side Image {{ $i+1 }}" class="w-100 h-100 preview-img d-none" style="object-fit:cover;">
                                    <div class="placeholder">
                                        <!-- Inline SVG to avoid dependency on icon fonts -->
                                        <svg width="36" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="14" rx="2" stroke="#cbd5e1" stroke-width="1.2" fill="#f8fafc"></rect>
                                            <circle cx="8.5" cy="9.5" r="1.2" fill="#9ca3af"></circle>
                                            <path d="M21 19l-4.5-6-3 4-2-2-4 4h13.5z" fill="#cbd5e1"></path>
                                        </svg>
                                        <span class="d-block">Side Image {{ $i+1 }}</span>
                                    </div>
                                    <span class="image-check d-none" style="position:absolute;right:8px;top:8px;background:rgba(0,0,0,0.6);color:#fff;padding:4px 6px;border-radius:12px;font-size:12px;display:flex;align-items:center;gap:6px;"><i class="bi bi-check2-circle"></i>Selected</span>
                                    <div class="image-filename small text-truncate d-none" style="position:absolute;left:8px;right:8px;bottom:6px;background:rgba(255,255,255,0.85);padding:2px 6px;border-radius:6px;">Filename</div>
                                </label>
                                                    <!-- Lightbox modal for previewing selected images/videos -->
                                                    <div class="modal fade" id="imageLightbox" tabindex="-1" aria-hidden="true">
                                                        <div class="modal-dialog modal-xl modal-dialog-centered">
                                                            <div class="modal-content bg-transparent border-0">
                                                                <div class="modal-body p-0">
                                                                    <div class="position-relative" style="padding-top:56.25%"> <!-- 16:9 -->
                                                                        <img id="lightboxImage" src="" alt="Preview" class="w-100 h-100" style="object-fit:contain; position:absolute; inset:0; background:#000;" />
                                                                        <video id="lightboxVideo" controls style="display:none; width:100%; height:100%; position:absolute; inset:0; background:#000;"></video>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between align-items-center bg-white p-2 rounded-bottom">
                                                                        <div id="lightboxCaption" class="text-muted small">&nbsp;</div>
                                                                        <div>
                                                                            <button type="button" class="btn btn-sm btn-secondary" id="prevLight">Prev</button>
                                                                            <button type="button" class="btn btn-sm btn-secondary" id="nextLight">Next</button>
                                                                            <button type="button" class="btn btn-sm btn-outline-dark" data-bs-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                <input type="file" id="imageBoxInput{{ $i }}" name="images[{{ $i }}]" accept="image/*" class="d-none image-input" form="addProductForm">
                            </div>
                        </div>
                    @endfor
                </div>

                <label class="form-label">Upload Product Video</label>
                <input type="file" class="form-control" name="video" accept="video/*" form="addProductForm">
                <small class="text-muted">Video will be sent for admin verification to avoid scams.</small>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Product Details</div>
            <div class="card-body">
                <form id="addProductForm" method="POST" action="{{ route('seller.items.store') }}" enctype="multipart/form-data">
                    @csrf
                    {{-- flash + validation errors --}}
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Vintage Denim Jacket" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <input list="categoryOptions" name="category" id="categoryInput" class="form-control" placeholder="Type or select a category" value="{{ old('category') }}" required>
                            <datalist id="categoryOptions">
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Size</label>
                            <select name="size" class="form-select">
                                <option value="">Select size</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                                <option value="XXXL">XXXL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" placeholder="Light Blue" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Condition</label>
                            <select name="condition" class="form-select" required>
                                <option value="New">New</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="City or area" value="{{ old('location') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" min="1" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" min="1" name="quantity" class="form-control" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Lightly used item, no tears..." required></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-secondary">Save as Draft</button>
                            <button type="submit" class="btn btn-primary">Submit for Review</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    // wire each hidden input to its label preview
    document.querySelectorAll('.image-input').forEach(function(input){
        input.addEventListener('change', function(){
            var file = this.files && this.files[0];
            var label = document.querySelector('label[for="'+this.id+'"]');
            if(!label) return;
            var img = label.querySelector('.preview-img');
            var placeholder = label.querySelector('.placeholder');
            var check = label.querySelector('.image-check');
            var fname = label.querySelector('.image-filename');
            if(file){
                var reader = new FileReader();
                reader.onload = function(e){
                    if(img){ img.src = e.target.result; img.classList.remove('d-none'); }
                    if(placeholder) placeholder.style.display = 'none';
                    if(check) check.classList.remove('d-none');
                    if(fname){ fname.textContent = file.name; fname.classList.remove('d-none'); }
                    label.classList.add('has-image');
                };
                reader.readAsDataURL(file);
            } else {
                if(img){ img.src = ''; img.classList.add('d-none'); }
                if(placeholder) placeholder.style.display = '';
                if(check) check.classList.add('d-none');
                if(fname) fname.classList.add('d-none');
                label.classList.remove('has-image');
            }
        });
    });

    // optional: allow clicking preview image to clear selection
    document.querySelectorAll('.image-box').forEach(function(lbl){
        lbl.addEventListener('dblclick', function(e){
            var idx = this.dataset.index || this.getAttribute('data-index');
            var input = document.getElementById('imageBoxInput'+idx);
            if(!input) return;
            input.value = '';
            var img = this.querySelector('.preview-img');
            var placeholder = this.querySelector('.placeholder');
            var check = this.querySelector('.image-check');
            var fname = this.querySelector('.image-filename');
            if(img){ img.src = ''; img.classList.add('d-none'); }
            if(placeholder) placeholder.style.display = '';
            if(check) check.classList.add('d-none');
            if(fname) fname.classList.add('d-none');
            this.classList.remove('has-image');
        });
    });

    // wire fallback multiple input to preview into the boxes
    var multi = document.getElementById('imagesMultipleInput');
    if(multi){
        multi.addEventListener('change', function(){
            // clear existing previews first
            document.querySelectorAll('.image-box').forEach(function(lbl){
                var img = lbl.querySelector('.preview-img');
                var placeholder = lbl.querySelector('.placeholder');
                var check = lbl.querySelector('.image-check');
                var fname = lbl.querySelector('.image-filename');
                if(img){ img.src = ''; img.classList.add('d-none'); }
                if(placeholder) placeholder.style.display = '';
                if(check) check.classList.add('d-none');
                if(fname) fname.classList.add('d-none');
                lbl.classList.remove('has-image');
            });
            var files = Array.from(this.files || []);
            files.slice(0,4).forEach(function(file,i){
                var lbl = document.querySelector('label[for="imageBoxInput'+i+'"]');
                if(!lbl) return;
                var img = lbl.querySelector('.preview-img');
                var placeholder = lbl.querySelector('.placeholder');
                var check = lbl.querySelector('.image-check');
                var fname = lbl.querySelector('.image-filename');
                var reader = new FileReader();
                reader.onload = function(e){
                    if(img){ img.src = e.target.result; img.classList.remove('d-none'); }
                    if(placeholder) placeholder.style.display = 'none';
                    if(check) check.classList.remove('d-none');
                    if(fname){ fname.textContent = file.name; fname.classList.remove('d-none'); }
                    lbl.classList.add('has-image');
                };
                reader.readAsDataURL(file);
            });
        });
    }
});
</script>
@endsection

@push('styles')
<style>
/* Image box styling */
.image-box{height:150px;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden;position:relative;padding:0.75rem;border:1px solid #e6edf3;background:#fff;border-radius:6px}
.image-box .placeholder{display:flex;flex-direction:column;align-items:center;gap:6px;color:#6b7280}
.image-box .placeholder svg{display:block}
.image-box:hover{border-color:#cfe7ff;box-shadow:0 6px 14px rgba(13,110,253,0.06)}
.image-box.has-image{border:2px solid #0d6efd}
.image-filename{font-size:0.8rem;padding:2px 6px}
.image-check{font-size:0.75rem}
.preview-img{width:100%;height:100%;object-fit:cover}
</style>
@endpush
