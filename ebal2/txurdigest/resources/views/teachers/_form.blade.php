<div>
    <label for="name">Izen-abizenak</label>
    <input type="text" name="name" id="name" value="{{ old('name', $teacher->name ?? '') }}" required maxlength="100">
</div>

<div>
    <label for="email">Helbide elektronikoa</label>
    <input type="email" name="email" id="email" value="{{ old('email', $teacher->email ?? '') }}" required maxlength="100">
</div>