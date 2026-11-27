@extends('layouts.admin')

@section('title', 'Tutorials Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Beginner Tutorials</h3>
        <p class="text-secondary small mb-0">Manage step-by-step connection guides and video tutorials for the mobile client.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddTutorial">
            <i class="fa-solid fa-plus me-1"></i> Add Tutorial Step
        </button>
    </div>
</div>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-graduation-cap me-2 text-info"></i>Active Tutorial Guides</h6>
        <code>GET /api/v1/tutorials</code>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark text-secondary small text-uppercase">
                <tr>
                    <th style="width: 70px;">Order</th>
                    <th>Title & Description</th>
                    <th>Video Link</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tutorials as $t)
                    <tr>
                        <td class="fw-bold text-info">Step #{{ $t->step_order }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $t->title }}</div>
                            <div class="text-secondary small" style="max-width: 500px;">{{ $t->description }}</div>
                        </td>
                        <td>
                            @if($t->video_url)
                                <a href="{{ $t->video_url }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-brands fa-youtube me-1"></i> Watch Video
                                </a>
                            @else
                                <span class="text-secondary small">Text Only</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $t->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $t->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.tutorials.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this tutorial?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary">No tutorial steps added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add Tutorial -->
<div class="modal fade" id="modalAddTutorial" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.tutorials.store') }}" method="POST" class="modal-content bg-body-tertiary">
            @csrf
            <div class="modal-header border-secondary-subtle">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus me-2 text-primary"></i>Add Tutorial Step</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Step Order</label>
                    <input type="number" name="step_order" class="form-control" value="{{ count($tutorials) + 1 }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tutorial Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. How to connect with Saudi Mobily" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Description & Instructions</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Step-by-step guidance..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Video URL (YouTube / MP4)</label>
                    <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="activeSw" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="activeSw">Active and visible to app users</label>
                </div>
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-bold">Save Tutorial</button>
            </div>
        </form>
    </div>
</div>
@endsection
