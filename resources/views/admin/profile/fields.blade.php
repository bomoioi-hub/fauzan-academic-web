<div class="row g-2">
@foreach($fields as $name => $label)
    @php $val = old($name, $item?->{$name}); if ($val instanceof \Carbon\CarbonInterface) $val = $val->format('Y-m-d'); @endphp
    <div class="{{ in_array($name, ['description', 'thesis_title', 'title', 'major', 'institution', 'organization', 'name']) ? 'col-12' : 'col-6' }}">
        <label class="form-label small mb-1">{{ $label }}</label>
        @if($name === 'description')
            <textarea name="{{ $name }}" rows="3" class="form-control form-control-sm">{{ $val }}</textarea>
        @elseif($name === 'is_current')
            <div class="form-check form-switch"><input type="checkbox" name="is_current" value="1" class="form-check-input" @checked($val)></div>
        @elseif($name === 'type')
            <select name="type" class="form-select form-select-sm">@foreach(\App\Models\Experience::TYPES as $k => $v)<option value="{{ $k }}" @selected($val === $k)>{{ $v }}</option>@endforeach</select>
        @elseif($name === 'category')
            <select name="category" class="form-select form-select-sm">@foreach(\App\Models\Skill::CATEGORIES as $k => $v)<option value="{{ $k }}" @selected($val === $k)>{{ $v }}</option>@endforeach</select>
        @elseif($name === 'degree')
            <input name="degree" value="{{ $val }}" class="form-control form-control-sm" list="degrees" required><datalist id="degrees"><option>S3</option><option>S2</option><option>S1</option><option>D3</option><option>Profesi</option><option>Postdoc</option></datalist>
        @elseif($name === 'activity_date')
            <input type="date" name="{{ $name }}" value="{{ $val }}" class="form-control form-control-sm">
        @elseif(in_array($name, ['start_year', 'end_year', 'level', 'sort_order']))
            <input type="number" name="{{ $name }}" value="{{ $val ?? ($name === 'level' ? 80 : '') }}" class="form-control form-control-sm" min="0">
        @else
            <input name="{{ $name }}" value="{{ $val }}" class="form-control form-control-sm" @if(in_array($name, ['major', 'institution', 'title', 'organization', 'name'])) required @endif>
        @endif
    </div>
@endforeach
</div>
