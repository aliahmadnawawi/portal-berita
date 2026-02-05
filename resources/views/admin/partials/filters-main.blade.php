@php($postStatuses = \App\Models\Post::STATUSES)
<form id="admin-main-filter" class="card admin-filter-grid" method="GET" action="{{ route('admin.dashboard.index') }}">
    <label class="admin-label">Cari
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari penulis atau judul artikel...">
    </label>
    <label class="admin-label">Status Penulis
        <select name="author_status">
            <option value="">Semua</option>
            <option value="pending" @selected($authorStatus === 'pending')>Menunggu</option>
            <option value="approved" @selected($authorStatus === 'approved')>Disetujui</option>
            <option value="rejected" @selected($authorStatus === 'rejected')>Ditolak</option>
        </select>
    </label>
    <label class="admin-label">Status Artikel
        <select name="post_status">
            @foreach($postStatuses as $status)
                <option value="{{ $status }}" @selected($postStatus === $status)>{{ strtoupper($status) }}</option>
            @endforeach
        </select>
    </label>
    <label class="admin-label">Filter Penulis
        <select name="filter_author_id">
            <option value="">Semua Penulis</option>
            @foreach($authorOptions as $authorOption)
                <option value="{{ $authorOption->id }}" @selected((string) $filterAuthorId === (string) $authorOption->id)>
                    {{ $authorOption->name }}
                </option>
            @endforeach
        </select>
    </label>
    <label class="admin-label">Filter Channel
        <select name="filter_category_id">
            <option value="">Semua Channel</option>
            @foreach($categoryOptions as $categoryOption)
                <option value="{{ $categoryOption->id }}" @selected((string) $filterCategoryId === (string) $categoryOption->id)>
                    {{ $categoryOption->name }}
                </option>
            @endforeach
        </select>
    </label>
    <x-admin.action-bar sticky>
        <button class="btn" type="submit">Terapkan Filter</button>
        <a class="btn btn-subtle" href="{{ route('admin.dashboard.index') }}">Reset</a>
    </x-admin.action-bar>
</form>
