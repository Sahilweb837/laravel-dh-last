@extends('admin.layout')
@section('title', 'Visual Blog Builder')
@section('header', $blog->exists ? 'Visual Blog Builder — Editing' : 'Visual Blog Builder — New Post')

@section('content')
<form id="builderForm" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($blog->exists) @method('PUT') @endif
    <input type="hidden" name="content_format" value="sections">
    <input type="hidden" name="sections_json" id="sectionsJson">

    <div class="card" style="margin-bottom:20px;">
        <div class="form-grid">
            <div class="form-group full">
                <label>Post Title *</label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" placeholder="e.g. Best Time to Visit Dharamshala in 2026" required>
            </div>
            <div class="form-group">
                <label>Category *</label>
                <input type="text" name="category" list="builderCats" value="{{ old('category', $blog->category ?: 'Travel') }}" required>
                <datalist id="builderCats">@foreach($categories as $c)<option value="{{ $c->name }}">@endforeach</datalist>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="form-group">
                <label>Featured Image</label>
                <input type="file" name="featured_image" accept="image/*">
            </div>
            <div class="form-group">
                <label>Or Featured Image Path</label>
                <input type="text" name="featured_image_url" value="{{ old('featured_image_url', $blog->featured_image) }}" placeholder="images/sangeet1.jpg">
            </div>
            <div class="form-group full">
                <label>Short Subtitle / Excerpt</label>
                <textarea name="excerpt" rows="2" placeholder="Appears right below the blog title on the editorial page...">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>
            <div class="form-group">
                <label>SEO Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}">
            </div>
            <div class="form-group">
                <label>SEO Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}">
            </div>
            <div class="form-group full">
                <label>SEO Meta Description</label>
                <textarea name="meta_description" rows="2">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px;">
            <h3 style="font-size:16px; color:var(--sky);"><i class="fas fa-cubes"></i> Content Blocks</h3>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('text')"><i class="fas fa-paragraph"></i> + Text</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('image')"><i class="fas fa-image"></i> + Image</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('gallery_2col')"><i class="fas fa-images"></i> + 2-Col Gallery</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('quote')"><i class="fas fa-quote-left"></i> + Quote</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('features')"><i class="fas fa-list-check"></i> + Highlights</button>
                <button type="button" class="btn btn-sky btn-sm" onclick="addSection('faq')"><i class="fas fa-circle-question"></i> + FAQ Section</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="addSection('cta')"><i class="fas fa-bullhorn"></i> + CTA Box</button>
            </div>
        </div>

        <div id="sectionsContainer" style="display:flex; flex-direction:column; gap:16px;"></div>
    </div>

    <div style="display:flex; gap:12px;">
        <button type="submit" class="btn btn-gold"><i class="fas fa-rocket"></i> Save &amp; Publish Blog</button>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-ghost">Back to Blogs</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
const existingSections = @json($blog->sections ?? []);
let sections = Array.isArray(existingSections) ? existingSections : [];
if (sections.length === 0) {
    sections.push({ type: 'text', heading: 'Introduction', content: '' });
}

function addSection(type) {
    const templates = {
        text: { type: 'text', heading: '', content: '' },
        image: { type: 'image', image_url: '', caption: '' },
        gallery_2col: { type: 'gallery_2col', image_1: '', caption_1: '', image_2: '', caption_2: '' },
        quote: { type: 'quote', quote: '', author: '' },
        features: { type: 'features', heading: 'Highlights', items: [''] },
        faq: { type: 'faq', heading: 'Frequently Asked Questions', items: [{ question: '', answer: '' }] },
        cta: { type: 'cta', heading: 'Plan Your Stay at Dhauladhar Heights Resort', body: 'Call or WhatsApp our reservations desk for best direct rates.', phone: '+918091508200', whatsapp: '917018841900' }
    };
    sections.push(templates[type]);
    renderSections();
}

function moveSection(index, dir) {
    const target = index + dir;
    if (target < 0 || target >= sections.length) return;
    [sections[index], sections[target]] = [sections[target], sections[index]];
    renderSections();
}

function removeSection(index) {
    sections.splice(index, 1);
    renderSections();
}

// Dynamic FAQ item controls (one click = add new FAQ card!)
function addFaqItem(secIndex) {
    if (!Array.isArray(sections[secIndex].items)) sections[secIndex].items = [];
    sections[secIndex].items.push({ question: '', answer: '' });
    renderSections();
}

function removeFaqItem(secIndex, faqIndex) {
    sections[secIndex].items.splice(faqIndex, 1);
    if (sections[secIndex].items.length === 0) {
        sections[secIndex].items.push({ question: '', answer: '' });
    }
    renderSections();
}

// Dynamic Feature/Highlight item controls
function addFeatureItem(secIndex) {
    if (!Array.isArray(sections[secIndex].items)) sections[secIndex].items = [];
    sections[secIndex].items.push('');
    renderSections();
}

function removeFeatureItem(secIndex, itemIndex) {
    sections[secIndex].items.splice(itemIndex, 1);
    if (sections[secIndex].items.length === 0) {
        sections[secIndex].items.push('');
    }
    renderSections();
}

async function uploadImg(fileInput, index, field) {
    if (!fileInput.files[0]) return;
    const fd = new FormData();
    fd.append('image', fileInput.files[0]);
    const res = await fetch('{{ route("admin.blogs.upload-image") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: fd
    });
    const data = await res.json();
    if (data.path) {
        sections[index][field] = data.path;
        renderSections();
    }
}

function renderSections() {
    const container = document.getElementById('sectionsContainer');
    container.innerHTML = sections.map((s, i) => {
        let fields = '';
        if (s.type === 'text') {
            fields = `
                <label>Heading</label><input type="text" value="${escapeAttr(s.heading || '')}" oninput="sections[${i}].heading=this.value" style="margin-bottom:10px;">
                <label>Paragraph Text</label><textarea rows="4" oninput="sections[${i}].content=this.value">${escapeHtml(s.content || '')}</textarea>`;
        } else if (s.type === 'image') {
            fields = `
                <label>Image Path / URL</label><input type="text" value="${escapeAttr(s.image_url || '')}" oninput="sections[${i}].image_url=this.value" style="margin-bottom:8px;">
                <input type="file" accept="image/*" onchange="uploadImg(this, ${i}, 'image_url')" style="margin-bottom:10px;">
                <label>Caption</label><input type="text" value="${escapeAttr(s.caption || '')}" oninput="sections[${i}].caption=this.value">`;
        } else if (s.type === 'gallery_2col') {
            fields = `
                <div class="form-grid">
                    <div><label>Image 1 Path</label><input type="text" value="${escapeAttr(s.image_1 || '')}" oninput="sections[${i}].image_1=this.value"><input type="file" accept="image/*" onchange="uploadImg(this, ${i}, 'image_1')" style="margin-top:6px;"><label style="margin-top:6px;">Caption 1</label><input type="text" value="${escapeAttr(s.caption_1 || '')}" oninput="sections[${i}].caption_1=this.value"></div>
                    <div><label>Image 2 Path</label><input type="text" value="${escapeAttr(s.image_2 || '')}" oninput="sections[${i}].image_2=this.value"><input type="file" accept="image/*" onchange="uploadImg(this, ${i}, 'image_2')" style="margin-top:6px;"><label style="margin-top:6px;">Caption 2</label><input type="text" value="${escapeAttr(s.caption_2 || '')}" oninput="sections[${i}].caption_2=this.value"></div>
                </div>`;
        } else if (s.type === 'quote') {
            fields = `
                <label>Quote Text</label><textarea rows="2" oninput="sections[${i}].quote=this.value" style="margin-bottom:10px;">${escapeHtml(s.quote || '')}</textarea>
                <label>Author / Attribution</label><input type="text" value="${escapeAttr(s.author || '')}" oninput="sections[${i}].author=this.value">`;
        } else if (s.type === 'features') {
            const items = Array.isArray(s.items) && s.items.length ? s.items : [''];
            s.items = items;
            fields = `
                <label>Section Heading</label><input type="text" value="${escapeAttr(s.heading || '')}" oninput="sections[${i}].heading=this.value" style="margin-bottom:12px;">
                <div style="display:flex; flex-direction:column; gap:8px;">
                    ${items.map((item, idx) => `
                        <div style="display:flex; gap:8px; align-items:center;">
                            <input type="text" value="${escapeAttr(item || '')}" placeholder="Highlight #${idx + 1}" oninput="sections[${i}].items[${idx}]=this.value">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeFeatureItem(${i}, ${idx})" title="Remove"><i class="fas fa-times"></i></button>
                        </div>
                    `).join('')}
                </div>
                <button type="button" class="btn btn-sky btn-sm" style="margin-top:10px;" onclick="addFeatureItem(${i})"><i class="fas fa-plus"></i> Add Highlight</button>`;
        } else if (s.type === 'faq') {
            const items = Array.isArray(s.items) && s.items.length ? s.items : [{ question: '', answer: '' }];
            s.items = items;
            fields = `
                <label>FAQ Section Heading</label>
                <input type="text" value="${escapeAttr(s.heading || 'Frequently Asked Questions')}" oninput="sections[${i}].heading=this.value" style="margin-bottom:14px;">
                <div style="display:flex; flex-direction:column; gap:12px;">
                    ${items.map((faq, idx) => `
                        <div style="background:rgba(255,255,255,0.03); border:1px solid var(--border); border-radius:8px; padding:12px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                <small style="color:var(--sky); font-weight:700;">FAQ #${idx + 1}</small>
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeFaqItem(${i}, ${idx})"><i class="fas fa-trash"></i> Remove</button>
                            </div>
                            <label>Question</label>
                            <input type="text" value="${escapeAttr(faq.question || '')}" placeholder="Enter question..." oninput="sections[${i}].items[${idx}].question=this.value" style="margin-bottom:8px;">
                            <label>Answer</label>
                            <textarea rows="2" placeholder="Enter answer..." oninput="sections[${i}].items[${idx}].answer=this.value">${escapeHtml(faq.answer || '')}</textarea>
                        </div>
                    `).join('')}
                </div>
                <button type="button" class="btn btn-sky btn-sm" style="margin-top:12px;" onclick="addFaqItem(${i})"><i class="fas fa-plus"></i> Add Another FAQ</button>`;
        } else if (s.type === 'cta') {
            fields = `
                <label>CTA Heading</label><input type="text" value="${escapeAttr(s.heading || '')}" oninput="sections[${i}].heading=this.value" style="margin-bottom:8px;">
                <label>CTA Body</label><input type="text" value="${escapeAttr(s.body || '')}" oninput="sections[${i}].body=this.value" style="margin-bottom:8px;">
                <div class="form-grid">
                    <div><label>Phone</label><input type="text" value="${escapeAttr(s.phone || '')}" oninput="sections[${i}].phone=this.value"></div>
                    <div><label>WhatsApp (digits only)</label><input type="text" value="${escapeAttr(s.whatsapp || '')}" oninput="sections[${i}].whatsapp=this.value"></div>
                </div>`;
        }
        return `
        <div style="background:var(--sidebar); border:1px solid var(--border); border-radius:10px; padding:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <span class="badge badge-blue">${s.type.replace('_',' ')} Block #${i+1}</span>
                <div style="display:flex; gap:6px;">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="moveSection(${i}, -1)">↑</button>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="moveSection(${i}, 1)">↓</button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeSection(${i})"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            ${fields}
        </div>`;
    }).join('');
}

function escapeHtml(str) { return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function escapeAttr(str) { return escapeHtml(str).replace(/"/g,'&quot;'); }

document.getElementById('builderForm').addEventListener('submit', () => {
    document.getElementById('sectionsJson').value = JSON.stringify(sections);
});

renderSections();
</script>
@endpush
