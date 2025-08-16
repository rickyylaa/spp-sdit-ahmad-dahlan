<div class="d-flex justify-content-between align-items-center mb-3">
    <form method="GET" action="{{ $route }}" class="w-100 d-flex justify-content-between">
        <div class="form-group mb-0">
            <select name="status" class="form-control">
                <option value="">-- Pilih status --</option>
                {{ $slot }}
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>
</div>
