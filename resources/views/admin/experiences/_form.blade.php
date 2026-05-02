{{-- Shared form partial for create & edit --}}
@php $editing = isset($experience); @endphp

<div class="form-group">
    <label class="form-label" for="company">Perusahaan *</label>
    <input type="text" id="company" name="company" class="form-control"
           value="{{ old('company', $editing ? $experience->company : '') }}" required placeholder="Nama perusahaan">
</div>

<div class="form-group">
    <label class="form-label" for="role">Posisi / Role *</label>
    <input type="text" id="role" name="role" class="form-control"
           value="{{ old('role', $editing ? $experience->role : '') }}" required placeholder="Backend Developer">
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="form-group">
        <label class="form-label" for="start_date">Tanggal Mulai *</label>
        <input type="date" id="start_date" name="start_date" class="form-control"
               value="{{ old('start_date', $editing ? $experience->start_date->format('Y-m-d') : '') }}" required>
    </div>
    <div class="form-group">
        <label class="form-label" for="end_date">Tanggal Selesai</label>
        <input type="date" id="end_date" name="end_date" class="form-control"
               value="{{ old('end_date', $editing && $experience->end_date ? $experience->end_date->format('Y-m-d') : '') }}">
        <div class="form-hint">Kosongkan jika masih bekerja di sini</div>
    </div>
</div>

<div class="form-group">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea id="description" name="description" class="form-control"
              placeholder="Jelaskan tugas dan pencapaian Anda...">{{ old('description', $editing ? $experience->description : '') }}</textarea>
</div>

<div class="form-group">
    <label class="form-label" for="sort_order">Urutan Tampil</label>
    <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
           value="{{ old('sort_order', $editing ? $experience->sort_order : 0) }}">
</div>
