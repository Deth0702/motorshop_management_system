<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $motorcycle->name }} - Motor Shop</title>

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

        <!-- ផ្លូវបង្ហាញទីតាំង -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">ទំព័រដើម</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('motorcycles.brand', $motorcycle->brand) }}" class="text-decoration-none">{{ $motorcycle->brand }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $motorcycle->name }}</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4">
            <div class="row g-4">
                <!-- រូបភាព -->
                <div class="col-md-6">
                    <div class="bg-white rounded-3 d-flex align-items-center justify-content-center" style="min-height: 320px;">
                        @if($motorcycle->image)
                            <img src="{{ asset('images/' . $motorcycle->image) }}" alt="{{ $motorcycle->name }}"
                                 class="img-fluid" style="max-height: 420px; object-fit: contain;">
                        @else
                            <span class="text-muted">អត់មានរូប</span>
                        @endif
                    </div>
                </div>

                <!-- ព័ត៌មាន -->
                <div class="col-md-6">
                    <span class="badge bg-secondary mb-2">{{ $motorcycle->brand }}</span>
                    <h2 class="fw-bold text-dark">{{ $motorcycle->name }}</h2>
                    <p class="text-danger fw-bold display-6 mb-3">${{ number_format($motorcycle->price, 2) }}</p>

                    @if($motorcycle->stock > 0)
                        <span class="badge bg-success fs-6 mb-4">ក្នុងស្តុក {{ $motorcycle->stock }} គ្រឿង</span>
                    @else
                        <span class="badge bg-danger fs-6 mb-4">អស់ស្តុក</span>
                    @endif

                    <!-- ព័ត៌មានលម្អិត -->
                    <table class="table table-borderless align-middle mb-3">
                        <tbody>
                            <tr>
                                <th class="text-muted fw-normal" style="width: 40%;">ម៉ាក</th>
                                <td class="fw-bold">{{ $motorcycle->brand }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">ពណ៌</th>
                                <td class="fw-bold">{{ $motorcycle->color ?: 'មិនទាន់មានព័ត៌មាន' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">ទំហំម៉ាស៊ីន</th>
                                <td class="fw-bold">
                                    @if($motorcycle->engine_cc)
                                        {{ $motorcycle->engine_cc }} CC
                                    @else
                                        មិនទាន់មានព័ត៌មាន
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted fw-normal">ចំនួនក្នុងស្តុក</th>
                                <td class="fw-bold">{{ $motorcycle->stock }} គ្រឿង</td>
                            </tr>
                        </tbody>
                    </table>

                    <h6 class="fw-bold">ការពិពណ៌នា</h6>
                    <p class="text-secondary">
                        @if($motorcycle->description)
                            {!! nl2br(e($motorcycle->description)) !!}
                        @else
                            មិនទាន់មានការពិពណ៌នាសម្រាប់ម៉ូតូនេះទេ។
                        @endif
                    </p>

                    <a href="{{ url('/') }}#contact-section" class="btn btn-danger btn-lg fw-bold mt-2">
                        <i class="fa fa-phone"></i> ទាក់ទងដើម្បីទិញ
                    </a>
                </div>
            </div>
        </div>

        <!-- ម៉ូតូផ្សេងទៀតក្នុងប្រេនដូចគ្នា -->
        @if($related->count() > 0)
            <h4 class="fw-bold mt-5 mb-3 border-bottom pb-2">ម៉ូតូ {{ $motorcycle->brand }} ផ្សេងទៀត</h4>
            <div class="row">
                @foreach($related as $moto)
                    <div class="col-6 col-md-3 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-3 moto-card">
                            @if($moto->image)
                                <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" alt="{{ $moto->name }}" style="height: 160px; object-fit: contain;">
                            @else
                                <div class="d-flex align-items-center justify-content-center text-muted" style="height: 160px;">អត់មានរូប</div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-bold text-dark">{{ $moto->name }}</h6>
                                <p class="text-danger fw-bold mb-2">${{ number_format($moto->price, 2) }}</p>
                                <a href="{{ route('motorcycles.show', $moto->id) }}" class="btn btn-outline-danger btn-sm mt-auto">មើលលម្អិត</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>