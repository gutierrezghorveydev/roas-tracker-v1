<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #1e293b;
        }

        .header {
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .title {
            color: #3b82f6;
            font-size: 24px;
            font-weight: bold;
        }

        .meta {
            font-size: 10px;
            color: #64748b;
            margin-top: 5px;
        }

        .content {
            line-height: 1.6;
            font-size: 13px;
        }

        .footer {
            margin-top: 50px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            font-size: 10px;
            color: #94a3b8;
            text-align: center;
        }

        .badge {
            background: #eff6ff;
            color: #3b82f6;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        h3 {
            color: #1e3a8a;
            font-size: 18px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
            margin-top: 25px;
        }

        h4 {
            color: #334155;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        ul,
        ol {
            margin-bottom: 15px;
            padding-left: 20px;
        }

        ul {
            color: #334155;
            margin-left: 20px;
            line-height: 1.5;
        }

        li {
            margin-bottom: 8px;
        }

        strong {
            color: #111827;
            font-weight: bold;
        }

        .content { margin-top: 20px; }
    </style>
</head>

<body>
    <div class="header">
        <div class="title">Strategic Ad Insights Report</div>
        <div class="meta">
            Generated on: {{ $insight->created_at->format('M d, Y - H:i') }} |
            Engine: <span class="badge">{{ strtoupper($insight->driver) }}</span>
        </div>
    </div>

    <div class="content">
        {!! $content !!}
    </div>

    <div class="footer">
        Confidentially generated for User #{{ $insight->user_id }} | Ads Intelligence Platform v1.0
    </div>
</body>

</html>