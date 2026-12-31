@csrf

<div class="field">
    <label for="name">Subject name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $subject->name ?? '') }}" required autocomplete="off" placeholder="E.g. Algorithm and Data Structures">
    @error('name') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
</div>

<div class="grid grid-2">
    <div class="field">
        <label for="code">Code (optional)</label>
        <input id="code" name="code" type="text" value="{{ old('code', $subject->code ?? '') }}" autocomplete="off" placeholder="E.g. IF-2210">
        @error('code') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
    </div>

    <div class="field">
        <label for="semester">Semester (optional)</label>
        <input id="semester" name="semester" type="text" value="{{ old('semester', $subject->semester ?? '') }}" autocomplete="off" placeholder="E.g. 3 / Odd">
        @error('semester') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
    </div>
</div>

<div class="field">
    <label for="credits">Credits (optional)</label>
    <input id="credits" name="credits" type="number" min="1" max="12" value="{{ old('credits', $subject->credits ?? '') }}" placeholder="E.g. 3">
    @error('credits') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="color">Folder color (optional)</label>
    <input id="color" name="color" type="color" value="{{ old('color', $subject->color ?? '#c9959d') }}">
    @error('color') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
</div>

<div class="field">
    <label for="description">Description (optional)</label>
    <textarea id="description" name="description" placeholder="Short notes about this subject">{{ old('description', $subject->description ?? '') }}</textarea>
    @error('description') <small style="color: var(--luma-danger);">{{ $message }}</small> @enderror
</div>
