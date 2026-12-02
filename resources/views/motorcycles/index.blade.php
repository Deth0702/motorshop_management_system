<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="alert alert-success mb-4">{{ session('success') }}</div>
                @endif

                {{-- បង្ហាញសារ Error ពេល Validation ខុស --}}
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <!-- Form បន្ថែមម៉ូតូ -->
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-warning text-white fw-bold">បន្ថែមម៉ូតូចូលស្តុក</div>
                            <div class="card-body">
                                <form action="{{ route('motorcycles.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ឈ្មោះម៉ូតូ</label>
                                        <input type="text" name="name" class="form-control" placeholder="ឧ. Honda Dream" required>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ម៉ាក (Brand)</label>
                                        <input type="text" name="brand" class="form-control" placeholder="ឧ. Honda" required>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">តម្លៃ ($)</label>
                                        <input type="number" step="0.01" min="0" name="price" class="form-control" required>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ចំនួនក្នុងស្តុក</label>
                                        <input type="number" min="0" name="stock" class="form-control" required>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ពណ៌</label>
                                        <input type="text" name="color" class="form-control" placeholder="ឧ. ខ្មៅ, ក្រហម">
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ទំហំម៉ាស៊ីន (CC)</label>
                                        <input type="number" min="0" max="3000" name="engine_cc" class="form-control" placeholder="ឧ. 150">
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">ការពិពណ៌នា</label>
                                        <textarea name="description" rows="3" class="form-control" placeholder="ព័ត៌មានបន្ថែមអំពីម៉ូតូ..."></textarea>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label class="form-label">រូបភាពម៉ូតូ</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 fw-bold">រក្សាទុក</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- តារាងបង្ហាញបញ្ជីម៉ូតូ Admin -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-dark text-white fw-bold">បញ្ជីស្តុកម៉ូតូក្នុងប្រព័ន្ធ</div>
                            <div class="card-body">

                                <!-- ប្រអប់ស្វែងរក -->
                                <form method="GET" action="{{ route('motorcycles.index') }}" class="row g-2 mb-3">
                                    <div class="col">
                                        <input type="text" name="search" value="{{ $search ?? '' }}"
                                               class="form-control" placeholder="ស្វែងរកតាមឈ្មោះ ឬម៉ាក...">
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-dark">ស្វែងរក</button>
                                        @if(!empty($search))
                                            <a href="{{ route('motorcycles.index') }}" class="btn btn-outline-secondary">សម្អាត</a>
                                        @endif
                                    </div>
                                </form>

                                <table class="table table-bordered align-middle text-center">
                                    <thead>
                                        <tr>
                                            <th>រូបភាព</th>
                                            <th>ឈ្មោះម៉ូតូ</th>
                                            <th>ម៉ាក</th>
                                            <th>តម្លៃ</th>
                                            <th>ស្តុក</th>
                                            <th>សកម្មភាព</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($motorcycles as $moto)
                                        <tr>
                                            <td>
                                                @if($moto->image)
                                                    <img src="{{ asset('images/' . $moto->image) }}" width="60" class="rounded shadow-sm" style="height: 45px; object-fit: cover;">
                                                @else
                                                    <span class="text-muted small">អត់មានរូប</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold">{{ $moto->name }}</td>
                                            <td><span class="badge bg-secondary">{{ $moto->brand }}</span></td>
                                            <td class="text-success fw-bold">${{ number_format($moto->price, 2) }}</td>
                                            <td>
                                                <span class="badge {{ $moto->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $moto->stock }} គ្រឿង
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <!-- ប៊ូតុង Edit -->
                                                    <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#editModal{{ $moto->id }}">កែប្រែ</button>

                                                <!-- Form Delete -->
                                                <form action="{{ route('motorcycles.destroy', $moto->id) }}" method="POST"
                                                    onsubmit="if(!confirm('តើប្រាកដជាចង់លុបទេ?')) return false; this.querySelector('button').disabled = true;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">លុប</button>
                                                </form>

                                                <!-- Modal កែប្រែ -->
                                                <div class="modal fade" id="editModal{{ $moto->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content text-start">
                                                            <div class="modal-header bg-warning text-white">
                                                                <h5 class="modal-title font-bold">កែប្រែព័ត៌មានម៉ូតូ</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{ route('motorcycles.update', $moto->id) }}" method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ឈ្មោះម៉ូតូ</label>
                                                                        <input type="text" name="name" class="form-control" value="{{ $moto->name }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ម៉ាក (Brand)</label>
                                                                        <input type="text" name="brand" class="form-control" value="{{ $moto->brand }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">តម្លៃ ($)</label>
                                                                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ $moto->price }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ចំនួនក្នុងស្តុក</label>
                                                                        <input type="number" min="0" name="stock" class="form-control" value="{{ $moto->stock }}" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ពណ៌</label>
                                                                        <input type="text" name="color" class="form-control" value="{{ $moto->color }}">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ទំហំម៉ាស៊ីន (CC)</label>
                                                                        <input type="number" min="0" max="3000" name="engine_cc" class="form-control" value="{{ $moto->engine_cc }}">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ការពិពណ៌នា</label>
                                                                        <textarea name="description" rows="3" class="form-control">{{ $moto->description }}</textarea>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">ដូររូបភាពថ្មី (បើចង់ដូរ)</label>
                                                                        <input type="file" name="image" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                                                                    <button type="submit" class="btn btn-warning text-white">រក្សាទុកការកែប្រែ</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-muted py-4">រកមិនឃើញម៉ូតូទេ</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <!-- ប៊ូតុងចែកទំព័រ -->
                                <div class="mt-3">
                                    {{ $motorcycles->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>