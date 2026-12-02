<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ស្វែងរកម៉ូតូ - Motor Shop</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Fonts: Khmer Battambang -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Khmer+Battambang:wght@400;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger px-4 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}"> Motor Shop</a>
            <a href="{{ url('/') }}" class="btn btn-outline-light btn-sm">⬅️ ត្រឡប់ទៅទំព័រដើម</a>
        </div>
    </nav>

    <div class="container my-5">

        <!-- ប្រអប់ស្វែងរក -->
        <form action="{{ route('motorcycles.search') }}" method="GET" class="row g-2 mb-4">
            <div class="col">
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-lg"
                       placeholder="ស្វែងរកតាមឈ្មោះម៉ូតូ ឬម៉ាក...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-danger btn-lg fw-bold">
                    <i class="fa fa-search"></i> ស្វែងរក
                </button>
                @if($q !== '')
                    <a href="{{ route('motorcycles.search') }}" class="btn btn-outline-secondary btn-lg">សម្អាត</a>
                @endif
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h4 class="fw-bold text-dark">
                @if($q !== '')
                    លទ្ធផលស្វែងរក៖ "{{ $q }}"
                @else
                    ម៉ូតូទាំងអស់ក្នុងស្តុក
                @endif
            </h4>
            <span class="badge bg-danger fs-6">សរុប៖ {{ $motorcycles->total() }} ម៉ូឌែល</span>
        </div>

        <div class="row">
            @forelse($motorcycles as $moto)
                <div class="col-6 col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-3 moto-card">
                        @if($moto->image)
                            <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" alt="{{ $moto->name }}" style="height: 180px; object-fit: contain;">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-muted" style="height: 180px;">អត់មានរូប</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-secondary align-self-start mb-2">{{ $moto->brand }}</span>
                            <h6 class="card-title fw-bold text-dark">{{ $moto->name }}</h6>
                            <p class="text-danger fw-bold fs-5 mb-2">${{ number_format($moto->price, 2) }}</p>
                            <small class="text-muted">ស្តុក៖ {{ $moto->stock }} គ្រឿង</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">រកមិនឃើញម៉ូតូដែលត្រូវនឹង "{{ $q }}" ទេ!</p>
                    <a href="{{ route('motorcycles.search') }}" class="btn btn-danger mt-2">មើលម៉ូតូទាំងអស់</a>
                </div>
            @endforelse
        </div>

        <!-- ប៊ូតុងចែកទំព័រ -->
        <div class="d-flex justify-content-center mt-3">
            {{ $motorcycles->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>