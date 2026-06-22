<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Shift</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 520px;">
        <div class="card-body p-4">
            <h3 class="mb-4">Open Shift</h3>

            <form method="POST" action="{{ route('pos.openShift') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Store</label>
                    <select name="store_id" class="form-select" required>
                        <option value="1">Main Store</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Opening Cash</label>
                    <input type="number" name="opening_cash" class="form-control" min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>

                <button class="btn btn-primary w-100">Start Shift</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
