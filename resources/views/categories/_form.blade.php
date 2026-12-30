@csrf
@if(isset($category))
    @method('PUT')
@endif

<div class="mb-3">
    <label for="name" class="form-label">Nom *</label>
    <input type="text" name="name" id="name" class="form-control"
           value="{{ old('name', $category->name ?? '') }}" maxlength="100" required>
    @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Enregistrer</button>
<a href="{{ route('categories.index') }}" class="btn btn-secondary">Annuler</a>