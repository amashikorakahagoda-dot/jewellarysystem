<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Activities - Luxury Gems</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #070c17ff;
            color: #e6e6e6;
        }
        .recent-activity li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            background-color: #1a1a1a;
            transition: background-color 0.3s ease;
        }
        .recent-activity li:hover {
            background-color: #2a2a2a;
        }
        .recent-activity li i {
            font-size: 1.3rem;
        }
        .recent-activity li span.name {
            color: #fbbf24;
            font-weight: 500;
        }
        .recent-activity li small {
            font-size: 0.85rem;
            color: #6b7280;
        }
        .pagination .page-link {
            background-color: #000;
            color: #fff;
            border: 1px solid #2a2a2a;
        }
        .pagination .page-link:hover {
            background-color: #ffc107;
            color: #1a1a1a;
        }
        .pagination .page-item.active .page-link {
            background-color: #ffc107;
            color: #1a1a1a;
            border-color: #ffc107;
        }
        @media (max-width: 768px) {
            .recent-activity li {
                flex-direction: column;
                align-items: flex-start;
                padding: 10px;
            }
            .recent-activity li span {
                font-size: 0.9rem;
            }
            .recent-activity li small {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <h1 class="text-white">All Activities</h1>
        <hr style="border: 0; height: 2px; background-color: #444; margin: 15px 0;">
        <ul class="list-unstyled recent-activity">
            @forelse($activities as $activity)
                <li>
                    <span style="background-color: {{ $activity->color ?? '#3b82f6' }}; width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                        <i class="bi {{ $activity->icon ?? 'bi-info-circle' }}" style="font-size: 1.3rem; color: #fff;"></i>
                    </span>
                    <div>
                        <span style="color: #3b82f6; font-weight: 500;">{{ $activity->user ? $activity->user->name : 'System' }}</span>
                        <span style="color: #fff;">{{ $activity->action }}</span>
                        @if($activity->target)
                            <span style="color: #f59e0b; font-weight: 500;">{{ $activity->target }}</span>
                        @endif
                        <br>
                        <small>{{ $activity->created_at->toFormattedDateString() }} at {{ $activity->created_at->format('h:i A') }}</small>
                    </div>
                </li>
            @empty
                <li style="color:#aaa; padding: 10px;">No activities found</li>
            @endforelse
        </ul>
       {{ $activities->links('vendor.pagination.bootstrap-4') }}


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>