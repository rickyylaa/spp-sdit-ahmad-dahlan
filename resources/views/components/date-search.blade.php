@props(['route'])

<div class="d-flex justify-content-between align-items-center mb-0">
    <form method="GET" action="{{ route($route) }}">
        <div class="form-group w-auto mr-2">
            <div class="input-group">
                <input type="text" name="date" id="created_at" class="form-control" value="{{ request('date') }}" placeholder="Tanggal...">
                <div class="input-group-btn">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <a href="javascript:;" target="_blank" class="btn btn-primary" id="exportpdf">
        <i class="fa fa-file-pdf-o"></i> Export
    </a>
</div>
