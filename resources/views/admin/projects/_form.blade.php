{{-- Shared form partial for create & edit --}}
@php $editing = isset($project); @endphp

<div class="form-group">
    <label class="form-label" for="title">Judul Proyek *</label>
    <input type="text" id="title" name="title" class="form-control"
           value="{{ old('title', $editing ? $project->title : '') }}" required placeholder="Nama proyek Anda">
</div>

<div class="form-group">
    <label class="form-label" for="description">Deskripsi *</label>
    <textarea id="description" name="description" class="form-control" required
              placeholder="Jelaskan proyek Anda secara detail...">{{ old('description', $editing ? $project->description : '') }}</textarea>
</div>

<div class="form-group">
    <label class="form-label" for="image">Gambar Proyek</label>
    <input type="file" id="image" name="image" class="form-control" accept="image/jpg,image/jpeg,image/png,image/webp">
    <div class="form-hint">Format: JPG, PNG, WebP. Maks: 2MB</div>
    @if($editing && $project->image_path)
        <img src="{{ asset('storage/' . $project->image_path) }}" alt="Current" class="img-preview-lg">
    @endif
</div>

<div class="form-group">
    <label class="form-label" for="tech_stack">Tech Stack</label>
    <input type="text" id="tech_stack" name="tech_stack" class="form-control"
           value="{{ old('tech_stack', $editing && $project->tech_stack ? implode(', ', $project->tech_stack) : '') }}"
           placeholder="Laravel, Vue.js, MySQL, TailwindCSS">
    <div class="form-hint">Pisahkan dengan koma</div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="form-group">
        <label class="form-label" for="link_demo">Link Demo</label>
        <input type="url" id="link_demo" name="link_demo" class="form-control"
               value="{{ old('link_demo', $editing ? $project->link_demo : '') }}" placeholder="https://demo.example.com">
    </div>
    <div class="form-group">
        <label class="form-label" for="link_repo">Link Repository</label>
        <input type="url" id="link_repo" name="link_repo" class="form-control"
               value="{{ old('link_repo', $editing ? $project->link_repo : '') }}" placeholder="https://github.com/user/repo">
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="form-group">
        <label class="form-label" for="sort_order">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
               value="{{ old('sort_order', $editing ? $project->sort_order : 0) }}">
    </div>
    <div class="form-group" style="display:flex;align-items:flex-end;">
        <label class="form-check">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1"
                   {{ old('is_featured', $editing ? $project->is_featured : false) ? 'checked' : '' }}>
            <span class="form-label" style="margin-bottom:0;">Tampilkan sebagai Proyek Unggulan</span>
        </label>
    </div>
</div>
