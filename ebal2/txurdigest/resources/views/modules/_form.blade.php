<div>
    <label for="name">Izena</label>
    <input type="text" name="name" id="name" value="{{ old('name', $module->name ?? '') }}" required maxlength="100">
</div>

<div>
    <label for="code">Kodea: </label>
    <input type="text" name="code" id="code" value="{{ old('code', $modules->code ?? '') }}" required maxlength="10">
</div>

<div>
    <label for="teacher_id">Irakaslea</label>
    <select name="teacher_id" id="teacher_id">
        <option value="">Aukeratu irakasle bat</option>
        @foreach ($teachers as $teacher)
            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $module->teacher_id ?? '') == $teacher->id)>{{ $teacher->name }}</option>
        @endforeach
    </select>
</div>