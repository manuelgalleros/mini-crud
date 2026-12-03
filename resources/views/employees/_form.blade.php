@csrf

<div class="grid gap-6">
    <fieldset class="fieldset rounded-box border border-base-300 bg-base-100 p-4">
        <legend class="fieldset-legend">Identity</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="first_name">First name</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $employee->first_name) }}" required maxlength="255" autocomplete="given-name" class="input validator w-full @error('first_name') input-error @enderror" @error('first_name') aria-invalid="true" aria-describedby="first_name_error" @enderror>
                <p class="validator-hint hidden">First name is required</p>
                @error('first_name')
                    <p id="first_name_error" class="mt-1 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="label" for="last_name">Last name</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $employee->last_name) }}" required maxlength="255" autocomplete="family-name" class="input validator w-full @error('last_name') input-error @enderror" @error('last_name') aria-invalid="true" aria-describedby="last_name_error" @enderror>
                <p class="validator-hint hidden">Last name is required</p>
                @error('last_name')
                    <p id="last_name_error" class="mt-1 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    <fieldset class="fieldset rounded-box border border-base-300 bg-base-100 p-4">
        <legend class="fieldset-legend">Contact</legend>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" required maxlength="255" autocomplete="email" class="input validator w-full @error('email') input-error @enderror" @error('email') aria-invalid="true" aria-describedby="email_error" @enderror>
                <p class="validator-hint hidden">Enter a valid email address</p>
                @error('email')
                    <p id="email_error" class="mt-1 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="label" for="phone_number">Phone <span class="badge badge-ghost badge-xs">Optional</span></label>
                <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $employee->phone_number) }}" maxlength="50" autocomplete="tel" class="input w-full tabular-nums @error('phone_number') input-error @enderror" @error('phone_number') aria-invalid="true" aria-describedby="phone_number_error" @enderror>
                @error('phone_number')
                    <p id="phone_number_error" class="mt-1 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    <fieldset class="fieldset rounded-box border border-base-300 bg-base-100 p-4">
        <legend class="fieldset-legend">Role</legend>
        <div>
            <label class="label" for="position">Position</label>
            <input id="position" name="position" type="text" value="{{ old('position', $employee->position) }}" required maxlength="255" class="input validator w-full @error('position') input-error @enderror" @error('position') aria-invalid="true" aria-describedby="position_error" @enderror>
            <p class="validator-hint hidden">Position is required</p>
            @error('position')
                <p id="position_error" class="mt-1 text-xs text-error">{{ $message }}</p>
            @enderror
        </div>
    </fieldset>

    <div class="flex justify-end gap-2">
        <a href="{{ route('employees.index') }}" class="btn btn-sm">Cancel</a>
        <button type="submit" class="btn btn-sm btn-primary">
            <i data-lucide="check" class="size-4" aria-hidden="true"></i>
            {{ $submitLabel }}
        </button>
    </div>
</div>
