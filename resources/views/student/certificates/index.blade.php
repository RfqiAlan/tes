<x-app-layout title="Sertifikat Saya – LearnHub">
    <div class="container py-4">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h5 mb-1">Sertifikat Saya</h1>
                <p class="small text-muted mb-0">
                    Sertifikat akan muncul ketika kamu menyelesaikan suatu course sesuai kriteria kelulusan.
                </p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light small">
                        <tr>
                            <th>Course</th>
                            <th>Tanggal Terbit</th>
                            <th>Kode Sertifikat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                        </thead>
                        <tbody class="small">
                        @forelse($certificates as $cert)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-truncate" style="max-width:260px;">
                                        {{ $cert->course->title ?? '-' }}
                                    </div>
                                    <div class="text-muted">
                                        {{ $cert->course->category->name ?? 'Umum' }}
                                    </div>
                                </td>
                                <td>
                                    {{ optional($cert->issued_at)->format('d F Y') ?? '-' }}
                                </td>
                                <td class="text-monospace">
                                    {{ $cert->certificate_code }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('student.certificates.show',$cert) }}"
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-eye me-1"></i> Lihat
                                    </a>
                                    @if(Route::has('student.certificates.download'))
                                        <a href="{{ route('student.certificates.download',$cert) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-download me-1"></i> Download PDF
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Belum ada sertifikat.  
                                    Selesaikan course hingga memenuhi syarat kelulusan untuk mendapatkan sertifikat.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($certificates instanceof \Illuminate\Pagination\AbstractPaginator)
                    <div class="mt-3">
                        {{ $certificates->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
