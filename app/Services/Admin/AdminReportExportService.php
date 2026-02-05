<?php

namespace App\Services\Admin;

use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportExportService
{
    public function streamCsv(array $data): StreamedResponse
    {
        $filename = 'portal-report-' . $this->asCarbon($data['trendFrom'])->format('Ymd')
            . '-' . $this->asCarbon($data['trendTo'])->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Daily Trend']);
            fputcsv($out, ['Date', 'Views', 'Unique Visitors', 'Published Posts']);
            foreach ($data['dailyLabels'] as $idx => $label) {
                fputcsv($out, [
                    $label,
                    $data['dailyViews'][$idx] ?? 0,
                    $data['dailyUnique'][$idx] ?? 0,
                    $data['dailyPublished'][$idx] ?? 0,
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['Top Authors']);
            fputcsv($out, ['Author', 'Username', 'Posts', 'Views', 'Unique Views']);
            foreach ($data['authorPerformance'] as $author) {
                fputcsv($out, [
                    $author->name,
                    $author->username,
                    $author->posts_count,
                    $author->views_total,
                    $author->unique_views_total,
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['Top Channels']);
            fputcsv($out, ['Channel', 'Posts', 'Views', 'Unique Views']);
            foreach ($data['categoryPerformance'] as $category) {
                fputcsv($out, [
                    $category->name,
                    $category->posts_count,
                    $category->views_total,
                    $category->unique_views_total,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function asCarbon(mixed $value): Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        return Carbon::parse($value);
    }
}

