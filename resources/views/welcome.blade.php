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
  <!-- Google Fonts: Khmer Battambang -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Khmer+Battambang:wght@400;700&display=swap" rel="stylesheet">  
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark px-4 shadow-sm" style="background-color: #04052c;">        
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"> Motor Shop</a>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/motorcycles') }}" class="btn btn-warning fw-bold text-dark">ទៅកាន់ទំព័រ Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="text-decoration-none text-white fw-bold nav-hover-item admin-btn px-3 py-2 rounded-3">
                            Admin Only
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

        <!-- Navigation Links Bar (Home, About Us, Contact) -->
    <div class=" shadow-sm py-3 mb-4 border-bottom" style="background-color:red">
        <div class="container d-flex justify-content-between align-items-center overflow-auto">
            <div class="d-flex align-items-center gap-4">
                <a href="{{ url('/') }}" class="text-decoration-none text-white fw-bold d-flex align-items-center gap-1 nav-hover-item px-3 py-2 rounded-3">
                    <i class="fa fa-home"></i> Home
                </a>
                <a href="#about-section" class="text-decoration-none text-white fw-semibold d-flex align-items-center gap-1 nav-hover-item px-3 py-2 rounded-3">
                    <i class="fa fa-info-circle"></i> About Us
                </a>
                <a href="#contact-section" class="text-decoration-none text-white fw-semibold d-flex align-items-center gap-1 nav-hover-item px-3 py-2 rounded-3">
                    <i class="fa fa-phone"></i> Contact
                </a>
            </div>

            <!-- ប្រអប់ស្វែងរក -->
            <form action="{{ route('motorcycles.search') }}" method="GET" class="d-flex gap-2 ms-3">
                <input type="text" name="q" class="form-control form-control-sm"
                       placeholder="ស្វែងរកម៉ូតូ..." style="min-width: 180px;">
                <button type="submit" class="btn btn-warning btn-sm fw-bold">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Brand Cards Menu -->
    <div class="container mb-5">
        <div class="row text-center g-3 justify-content-center">
            <!-- Honda Card Menu -->
            <div class="col-6 col-md-4">
                <a href="#honda-section" class="text-decoration-none">
                    <div class="card p-3 shadow-sm border-0  rounded-4 h-100 hover-card " style="background-color: #e9c00a;">
                        <h5 class="fw-bold  m-0" style="color:red">Honda</h5>
                        <small style="color:black">ម៉ូតូហុងដា</small>                    </div>
                </a>
            </div>

            <!-- Yamaha Card Menu -->
            <div class="col-6 col-md-4">
                <a href="#yamaha-section" class="text-decoration-none">
                    <div class="card p-3 shadow-sm border-0  rounded-4 h-100 hover-card"style="background-color: #e9c00a;">
                        <h5 class="fw-bold m-0"style="color: #204b15;">Yamaha</h5>
                        <small style="color:black">ម៉ូតូយ៉ាម៉ាហា</small>
                    </div>
                </a>
            </div>

            <!-- Kawasaki Card Menu -->
            <div class="col-6 col-md-4">
                <a href="#kawasaki-section" class="text-decoration-none">
                    <div class="card p-3 shadow-sm border-0  rounded-4 h-100 hover-card"style="background-color: #e9c00a;">
                        <h5 class="fw-bold  m-0"style="color: #001aff;">Kawasaki</h5>
                        <small style="color:black">ម៉ូតូកាវ៉ាសាគី</small>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Section 1: Honda Section -->
    <div class="container mb-5" id="honda-section">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h3 class="fw-bold text-dark">Honda</h3>
            <a href="{{ route('motorcycles.brand', 'Honda') }}" class="text-decoration-none text-danger fw-bold">See All &gt;</a>
        </div>
        <div class="row">
            @forelse($hondas as $moto)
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
                <div class="col-12">
                    <p class="text-muted">មិនទាន់មានម៉ូតូ Honda ក្នុងស្តុកនៅឡើយទេ!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Section 2: Yamaha Section -->
    <div class="container mb-5" id="yamaha-section">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h3 class="fw-bold text-dark">Yamaha</h3>
            <a href="{{ route('motorcycles.brand', 'Yamaha') }}" class="text-decoration-none text-danger fw-bold">See All &gt;</a>
        </div>
        <div class="row">
            @forelse($yamahas as $moto)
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
                <div class="col-12">
                    <p class="text-muted">មិនទាន់មានម៉ូតូ Yamaha ក្នុងស្តុកនៅឡើយទេ!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Section 3: Kawasaki Section -->
    <div class="container mb-5" id="kawasaki-section">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h3 class="fw-bold text-dark">Kawasaki</h3>
            <a href="{{ route('motorcycles.brand', 'Kawasaki') }}" class="text-decoration-none text-danger fw-bold">See All &gt;</a>
        </div>
        <div class="row">
            @forelse($kawasakis ?? [] as $moto)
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
                <div class="col-12">
                    <p class="text-muted">មិនទាន់មានម៉ូតូ Kawasaki ក្នុងស្តុកនៅឡើយទេ!</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- About Us & Contact Section -->
        <div class="py-5 border-top mt-5 text-white" style="background-color: #070231;" id="about-section">        <div class="container">
            <div class="row g-4">
                <!-- About Us -->
                <div class="col-md-6">
                    <h4 class="fw-bold text-danger mb-3">អំពីហាងយើងខ្ញុំ (About Us)</h4>
                    <p class="text-light opacity-75">
                        Motor Shop គឺជាប្រព័ន្ធគ្រប់គ្រង និងជាហាងលក់ម៉ូតូទំនើប ដែលនាំមកជូននូវម៉ូតូគ្រប់ប្រភេទដូចជា Honda, Yamaha, Kawasaki ជាមួយនឹងតម្លៃសមរម្យ និងគុណភាពខ្ពស់។
                    </p>
                </div>
                <!-- Contact -->
                <div class="col-md-6" id="contact-section">
                    <h4 class="fw-bold text-danger mb-3">ទំនាក់ទំនង (Contact Us)</h4>
                    <p class="text-light opacity-75 mb-1"><i class="fa fa-map-marker-alt text-danger me-2"></i> ទីតាំង៖ ភ្នំពេញ, កម្ពុជា</p>
                    <p class="text-light opacity-75 mb-1"><i class="fa fa-phone text-danger me-2"></i> លេខទូរសព្ទ៖ 012 345 678</p>
                    <p class="text-light opacity-75"><i class="fa fa-envelope text-danger me-2"></i> អ៊ីមែល៖ support@motorshop.com</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>