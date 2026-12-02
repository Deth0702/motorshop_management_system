<x-app-layout>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <!-- CSS for Hover Effect and Smooth Scrolling -->
    <style>
        html {
            scroll-behavior: smooth;
        }
        .hover-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>

    <div class="py-3">
        <div class="container">

            <!-- Top Header & Action Bar -->
            <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm mb-4">
                <h4 class="fw-bold text-dark m-0">Dashboard</h4>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-danger fw-bold">
                    មើលទំព័រដើម (Public View)
                </a>
            </div>

            <!-- Brand Summary Cards (មានដាក់ Link និង Hover ត្រឹមត្រូវ) -->
            <div class="row text-center g-3 mb-4 justify-content-center">
                <!-- Honda Card Link -->
                <div class="col-6 col-md-4">
                    <a href="#honda-section" class="text-decoration-none">
                        <div class="card p-3 shadow-sm border-0 bg-white rounded-4 h-100 hover-card border-start border-danger border-4">
                            <h5 class="fw-bold text-danger m-0">Honda</h5>
                            <small class="text-muted">សរុប៖ {{ $hondas->count() }} Model ក្នុងស្តុក</small>
                        </div>
                    </a>
                </div>

                <!-- Yamaha Card Link -->
                <div class="col-6 col-md-4">
                    <a href="#yamaha-section" class="text-decoration-none">
                        <div class="card p-3 shadow-sm border-0 bg-white rounded-4 h-100 hover-card border-start border-primary border-4">
                            <h5 class="fw-bold text-primary m-0">Yamaha</h5>
                            <small class="text-muted">សរុប៖ {{ $yamahas->count() }} Model ក្នុងស្តុក</small>
                        </div>
                    </a>
                </div>

                <!-- Kawasaki Card Link -->
                <div class="col-6 col-md-4">
                    <a href="#kawasaki-section" class="text-decoration-none">
                        <div class="card p-3 shadow-sm border-0 bg-white rounded-4 h-100 hover-card border-start border-success border-4">
                            <h5 class="fw-bold text-success m-0">Kawasaki</h5>
                            <small class="text-muted">សរុប៖ {{ $kawasakis->count() }} Model ក្នុងស្តុក</small>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Honda Section (បន្ថែម id="honda-section" នៅទីនេះ) -->
            <div class="bg-white p-4 rounded-3 shadow-sm mb-4" id="honda-section">
                <h4 class="fw-bold text-danger border-bottom pb-2 mb-3"> ម៉ូតូ Honda</h4>
                <div class="row">
                    @forelse($hondas as $moto)
                        <div class="col-md-3 mb-3">
                            <div class="card h-100 border shadow-sm hover-card">
                                @if($moto->image)
                                    <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @else
                                    <img src="https://via.placeholder.com/300x220?text=No+Image" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @endif
                                <div class="card-body p-2 text-center">
                                    <h6 class="fw-bold mb-1">{{ $moto->name }}</h6>
                                    <p class="text-danger fw-bold m-0">${{ number_format($moto->price, 2) }}</p>
                                    <small class="text-muted">ស្តុក៖ {{ $moto->stock }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">មិនទាន់មានម៉ូតូ Honda ក្នុងស្តុកទេ។</p>
                    @endforelse
                </div>
            </div>

            <!-- Yamaha Section (បន្ថែម id="yamaha-section" នៅទីនេះ) -->
            <div class="bg-white p-4 rounded-3 shadow-sm mb-4" id="yamaha-section">
                <h4 class="fw-bold text-primary border-bottom pb-2 mb-3"> ម៉ូតូ Yamaha</h4>
                <div class="row">
                    @forelse($yamahas as $moto)
                        <div class="col-md-3 mb-3">
                            <div class="card h-100 border shadow-sm hover-card">
                                @if($moto->image)
                                    <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @else
                                    <img src="https://via.placeholder.com/300x220?text=No+Image" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @endif
                                <div class="card-body p-2 text-center">
                                    <h6 class="fw-bold mb-1">{{ $moto->name }}</h6>
                                    <p class="text-danger fw-bold m-0">${{ number_format($moto->price, 2) }}</p>
                                    <small class="text-muted">ស្តុក៖ {{ $moto->stock }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">មិនទាន់មានម៉ូតូ Yamaha ក្នុងស្តុកទេ។</p>
                    @endforelse
                </div>
            </div>

            <!-- Kawasaki Section (បន្ថែម id="kawasaki-section" នៅទីនេះ) -->
            <div class="bg-white p-4 rounded-3 shadow-sm mb-4" id="kawasaki-section">
                <h4 class="fw-bold text-success border-bottom pb-2 mb-3"> ម៉ូតូ Kawasaki</h4>
                <div class="row">
                    @forelse($kawasakis as $moto)
                        <div class="col-md-3 mb-3">
                            <div class="card h-100 border shadow-sm hover-card">
                                @if($moto->image)
                                    <img src="{{ asset('images/' . $moto->image) }}" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @else
                                    <img src="https://via.placeholder.com/300x220?text=No+Image" class="card-img-top p-2" style="height: 150px; object-fit: contain;">
                                @endif
                                <div class="card-body p-2 text-center">
                                    <h6 class="fw-bold mb-1">{{ $moto->name }}</h6>
                                    <p class="text-danger fw-bold m-0">${{ number_format($moto->price, 2) }}</p>
                                    <small class="text-muted">ស្តុក៖ {{ $moto->stock }}</small>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">មិនទាន់មានម៉ូតូ Kawasaki ក្នុងស្តុកទេ។</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>