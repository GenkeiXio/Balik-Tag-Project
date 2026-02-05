<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BalikTag • Lost Item Information</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Prevent indexing -->
    <meta name="robots" content="noindex, nofollow">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .readonly-card p {
            margin-bottom: .4rem;
        }
    </style>
</head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="mx-auto" style="max-width:520px;">
                <div class="bg-white p-4 rounded-4 shadow-sm readonly-card">

                    <h4 class="fw-bold mb-3 text-center">Lost Item Information</h4>

                    <hr>

                    <h6 class="fw-semibold">Owner Details</h6>
                    <p><strong>Name:</strong> {{ $item->student->name }}</p>
                    <p><strong>Grade / Section:</strong> {{ $item->student->grade }} - {{ $item->student->section }}</p>
                    <p><strong>Contact:</strong> {{ $item->student->phone ?? 'N/A' }}</p>
                    <p><strong>Facebook:</strong> {{ $item->student->facebook ?? 'N/A' }}</p>

                    <hr>

                    <h6 class="fw-semibold">Item Details</h6>
                    <p><strong>Type:</strong> {{ $item->item_type }}</p>
                    <p><strong>Brand / Model:</strong> {{ $item->brand }} {{ $item->model }}</p>
                    <p><strong>Color:</strong> {{ $item->color }}</p>
                    <p><strong>Description:</strong> {{ $item->description }}</p>

                    <div class="mt-3 text-center">
                        <span class="badge bg-success px-3 py-2">
                            {{ strtoupper($item->status) }}
                        </span>
                    </div>

                    <p class="text-muted small text-center mt-3">
                        This page is view-only. Editing is disabled.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
