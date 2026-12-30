@csrf
@if(isset($author))
    @method('PUT')
@endif

<div class="mb-3">
    <label for="name" class="form-label">Nom *</label>
    <input type="text" name="name" id="name" class="form-control"
           value="{{ old('name', $author->name ?? '') }}" maxlength="100" required>
    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="biography" class="form-label">Biographie</label>
    <textarea name="biography" id="biography" class="form-control"
              rows="5" maxlength="2000">{{ old('biography', $author->biography ?? '') }}</textarea>
    @error('biography') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Enregistrer</button>
<a href="{{ route('authors.index') }}" class="btn btn-secondary">Annuler</a>