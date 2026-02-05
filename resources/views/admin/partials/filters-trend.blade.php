<form id="admin-trend-filter" class="card admin-trend-grid" method="GET" action="{{ route('admin.dashboard.index') }}">
    <input type="hidden" name="q" value="{{ $search }}">
    <input type="hidden" name="author_status" value="{{ $authorStatus }}">
    <input type="hidden" name="post_status" value="{{ $postStatus }}">
    <input type="hidden" name="filter_author_id" value="{{ $filterAuthorId }}">
    <input type="hidden" name="filter_category_id" value="{{ $filterCategoryId }}">
    <label class="admin-label">Trend Dari
        <input type="date" name="trend_from" value="{{ $trendFrom->toDateString() }}">
    </label>
    <label class="admin-label">Trend Sampai
        <input type="date" name="trend_to" value="{{ $trendTo->toDateString() }}">
    </label>
    <x-admin.action-bar sticky>
        <button class="btn" type="submit">Filter Trend</button>
        <a class="btn btn-subtle" href="{{ route('admin.dashboard.index', array_merge($quickBase, ['trend_from' => $last30, 'trend_to' => $today])) }}">Reset</a>
        <a class="btn" href="{{ route('admin.dashboard.reports.export', request()->query()) }}">Export CSV</a>
    </x-admin.action-bar>
</form>
<div class="admin-quick-range">
    <a class="btn" href="{{ route('admin.dashboard.index', array_merge($quickBase, ['trend_from' => $today, 'trend_to' => $today])) }}">Hari Ini</a>
    <a class="btn" href="{{ route('admin.dashboard.index', array_merge($quickBase, ['trend_from' => $last7, 'trend_to' => $today])) }}">7 Hari</a>
    <a class="btn" href="{{ route('admin.dashboard.index', array_merge($quickBase, ['trend_from' => $last30, 'trend_to' => $today])) }}">30 Hari</a>
</div>

