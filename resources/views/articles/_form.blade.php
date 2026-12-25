@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Дата</label>
    <input type="date" name="date" class="form-control" value="{{ old('date', $article?->date) }}">
</div>

<div class="mb-3">
    <label class="form-label">Название</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $article?->title) }}">
</div>

<div class="mb-3">
    <label class="form-label">Превью</label>
    <select name="preview_image" class="form-select">
        @foreach (['preview.jpg', 'preview_2.jpg'] as $img)
            <option value="{{ $img }}" @selected(old('preview_image', $article?->preview_image) == $img)>{{ $img }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Полная картинка</label>
    <select name="full_image" class="form-select">
        @foreach (['full.jpeg', 'full_2.jpeg'] as $img)
            <option value="{{ $img }}" @selected(old('full_image', $article?->full_image) == $img)>{{ $img }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Краткое описание</label>
    <input type="text" name="short_description" class="form-control" value="{{ old('short_description', $article?->short_description) }}">
</div>

<div class="mb-3">
    <label class="form-label">Описание</label>
    <textarea name="description" rows="6" class="form-control">{{ old('description', $article?->description) }}</textarea>
</div>

<button type="submit" class="btn btn-primary">Сохранить</button>
<a href="/articles" class="btn btn-secondary">Отмена</a>