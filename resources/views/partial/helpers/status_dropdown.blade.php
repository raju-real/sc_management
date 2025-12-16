<select name="status" id="status" class="form-control">
    @if(!empty($status))
        <option value="{{ $status }}">
            {{ $status == 1 ? 'Active' : 'In Active' }}
        </option>
        @if($status == 1)
            <option value="2">In Active</option>
        @elseif($status == 2)
            <option value="1">Active</option>
        @endif
    @else
        <option value="1">Active</option>
        <option value="2">In Active</option>
    @endif
</select>
