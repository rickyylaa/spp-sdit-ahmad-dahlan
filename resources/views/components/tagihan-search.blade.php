<div class="d-flex justify-content-between align-items-center mb-0">
    <form method="GET" action="{{ $route }}">
        <div class="row">
            <div class="col-md-5">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" name="cari" class="form-control" value="{{ old('cari', request('cari')) }}" placeholder="Cari...">
                        {{ $filters ?? '' }}
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <select name="status" class="form-control">
                        <option value="">-- Pilih status --</option>
                        {{ $option }}
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>
    {{ $slot }}
</div>
