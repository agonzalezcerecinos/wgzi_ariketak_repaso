<div>
    <label for="name">Izen-abizenak</label>
    <input type="text" name="name" id="name" value="{{ old('name', $module->name ?? '') }}" required maxlength="100">
</div>

<div>
    <label for="code">Helbide elektronikoa</label>
    <input type="text" name="code" id="code" value="{{ old('code', $modules->code ?? '') }}" required maxlength="100">
</div>

<div>
    <label for="teacher">Helbide elektronikoa</label>
    <select name="teacher" id="teacher">
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
        @endforeach
    </select>
</div>