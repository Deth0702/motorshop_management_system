<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motor Shop</title>
    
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

    <!-- Content Section -->
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h3 class="fw-bold text-dark">បញ្ជីម៉ូតូ {{ $brand }} ទាំងអស់ក្នុងស្តុក</h3>
            
            <!-- សរុបចំនួនម៉ូឌែល -->
            <span class="badge bg-danger fs-6">សរុប៖ {{ $motorcycles->count() }} ម៉ូឌែល</span>
        </div>

        <div class="row">
            @forelse($motorcycles as $moto)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-3 moto-card">
                        @if($moto->image)
                            <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" alt="Moto" style="height: 180px; object-fit: contain;">
                        @else
                            <img src="https://via.placeholder.com/300x220?text=No+Image" class="card-img-top p-2" alt="No Image" style="height: 180px; object-fit: contain;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title fw-bold text-dark">{{ $moto->name }}</h6>
                            <p class="text-danger fw-bold fs-5 mb-2">${{ number_format($moto->price, 2) }}</p>
                            <small class="text-muted">ស្តុក៖ {{ $moto->stock }} គ្រឿង</small>
                            <a href="{{ route('motorcycles.show', $moto->id) }}" class="btn btn-outline-danger btn-sm mt-3">មើលលម្អិត</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">មិនទាន់មានម៉ូតូប្រេន {{ $brand }} ក្នុងស្តុកនៅឡើយទេ!</p>
                    <a href="{{ url('/') }}" class="btn btn-danger mt-2">ត្រឡប់ទៅទំព័រដើម</a>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>