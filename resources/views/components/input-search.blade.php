<div class="d-flex justify-content-between align-items-center mb-0">
    <form method="GET" action="{{ $route }}">
        <div class="form-group w-auto mr-2">
            <div class="input-group">
                <input type="text" name="cari" class="form-control" value="{{ old('cari', request('cari')) }}" placeholder="Cari...">
                {{ $filters ?? '' }}
                <div class="input-group-btn">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
    {{ $slot }}
</div>
