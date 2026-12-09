@php($job = $job ?? null)

<label>Job Title<br><input type="text" name="title" value="{{ old('title', $job->title ?? '') }}"></label>
@error('title') <div class="error">{{ $message }}</div> @enderror

<label>For Post<br>
    <select name="post">
        <option value="">-- select --</option>
        @foreach ($posts as $p)
            <option value="{{ $p }}" @selected(old('post', $job->post ?? '') == $p)>{{ $p }}</option>
        @endforeach
    </select>
</label>
@error('post') <div class="error">{{ $message }}</div> @enderror

<label>Company<br><input type="text" name="company" value="{{ old('company', $job->company ?? '') }}"></label>
@error('company') <div class="error">{{ $message }}</div> @enderror

<label>Location<br><input type="text" name="location" value="{{ old('location', $job->location ?? '') }}"></label>
@error('location') <div class="error">{{ $message }}</div> @enderror

<label>Salary (optional)<br><input type="text" name="salary" value="{{ old('salary', $job->salary ?? '') }}"></label>
@error('salary') <div class="error">{{ $message }}</div> @enderror

<label>Description<br><textarea name="description">{{ old('description', $job->description ?? '') }}</textarea></label>
@error('description') <div class="error">{{ $message }}</div> @enderror

<br><br>
<button type="submit">Save</button>
<a href="{{ route('my-jobs.index') }}">Cancel</a>
