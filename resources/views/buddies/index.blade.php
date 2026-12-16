@extends('layouts.app')
<<<<<<< HEAD
@section('title', 'Carpool Squad & Buddy Management — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Carpool Squad &amp; Buddy Management</h3>
        <small class="text-muted">Manage trusted buddies, create carpool squads, invite members, and share commute schedules</small>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-primary">{{ $buddies->count() }} {{ Str::plural('Buddy', $buddies->count()) }}</span>
        <span class="badge bg-success">{{ $squads->count() }} {{ Str::plural('Squad', $squads->count()) }}</span>
    </div>
</div>

{{-- Section 1: Trusted Buddies --}}
<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-person-plus-fill text-primary me-1"></i>Add Trusted Buddy</h6>
            <form action="{{ route('buddies.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Rahim Ahmed" value="{{ old('name') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Phone Number</label>
                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="e.g. 01712345678" value="{{ old('phone') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Pickup Area</label>
                    <input type="text" name="pickup_area" class="form-control form-control-sm" placeholder="e.g. Mirpur-10" value="{{ old('pickup_area') }}" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-plus-circle me-1"></i>Add Buddy
                </button>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-ul text-primary me-1"></i>Trusted Buddies</h6>
            @if($buddies->isEmpty())
                <p class="text-muted small mb-0">No buddies added yet. Use the form on the left to add your first carpool buddy.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Pickup Area</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buddies as $buddy)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $buddy->name }}
                                    @if($buddy->is_trusted)
                                        <span class="badge bg-success ms-1">Trusted</span>
                                    @endif
                                </td>
                                <td>{{ $buddy->phone }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $buddy->pickup_area }}</span></td>
                                <td>
                                    <form action="{{ route('buddies.destroy', $buddy->id) }}" method="POST" onsubmit="return confirm('Remove this buddy?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Section 2: Create Carpool Squad --}}
<div class="card p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-shield-plus text-success me-1"></i>Create New Carpool Squad</h6>
    <form action="{{ route('squads.store') }}" method="POST">
        @csrf
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label small">Squad Name</label>
                <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Mirpur Morning Squad" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Pickup Area</label>
                <input type="text" name="pickup_area" class="form-control form-control-sm" placeholder="e.g. Mirpur-10" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Destination</label>
                <input type="text" name="destination" class="form-control form-control-sm" value="BRACU Merul Badda" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Description (optional)</label>
                <input type="text" name="description" class="form-control form-control-sm" placeholder="Daily 8:30 AM class group">
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Create Squad
            </button>
        </div>
    </form>
</div>

{{-- Section 3: My Carpool Squads, Members & Shared Schedules --}}
@forelse($squads as $squad)
    <div class="card p-3 mb-4">
        <div class="d-flex justify-content-between align-items-start mb-3 border-bottom pb-2">
            <div>
                <h5 class="fw-bold mb-0">{{ $squad->name }}</h5>
                <small class="text-muted">
                    <i class="bi bi-geo-alt me-1"></i>{{ $squad->pickup_area }} &rarr; {{ $squad->destination }}
                    @if($squad->description)
                        &middot; {{ $squad->description }}
                    @endif
                </small>
            </div>
            <form action="{{ route('squads.destroy', $squad->id) }}" method="POST" onsubmit="return confirm('Delete this squad?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">Delete Squad</button>
            </form>
        </div>

        <div class="row g-3">
            {{-- Members & Invite --}}
            <div class="col-md-6">
                <h6 class="fw-bold small text-uppercase text-muted">Squad Members ({{ $squad->members->count() }})</h6>
                <ul class="list-group list-group-flush mb-3">
                    @foreach($squad->members as $member)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $member->member_name }}</strong>
                                @if($member->member_phone)
                                    <small class="text-muted">({{ $member->member_phone }})</small>
                                @endif
                                <span class="badge bg-light text-dark border ms-1">{{ ucfirst($member->role) }}</span>
                                <span class="badge {{ $member->status === 'accepted' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($member->status) }}</span>
                            </div>
                            <div class="d-flex gap-1">
                                @if($member->status === 'invited')
                                    <form action="{{ route('squads.members.accept', [$squad->id, $member->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-success btn-sm">Accept</button>
                                    </form>
                                @endif
                                @if($member->role !== 'leader')
                                    <form action="{{ route('squads.members.remove', [$squad->id, $member->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <form action="{{ route('squads.invite', $squad->id) }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Invite Buddy or Name</label>
                    </div>
                    @if($buddies->isNotEmpty())
                        <div class="col-md-6">
                            <select name="buddy_id" class="form-select form-select-sm">
                                <option value="">-- Select Buddy --</option>
                                @foreach($buddies as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->pickup_area }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <input type="text" name="member_name" class="form-control form-control-sm" placeholder="Or type member name">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="member_phone" class="form-control form-control-sm" placeholder="Phone (optional)">
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">Invite to Squad</button>
                    </div>
                </form>
            </div>

            {{-- Shared Commuting Schedules --}}
            <div class="col-md-6">
                <h6 class="fw-bold small text-uppercase text-muted">Shared Commute Schedules ({{ $squad->schedules->count() }})</h6>
                @if($squad->schedules->isEmpty())
                    <p class="text-muted small">No schedules shared yet.</p>
                @else
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($squad->schedules as $schedule)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div class="small">
                                    <strong>{{ $schedule->day_of_week }}</strong> at {{ substr($schedule->departure_time, 0, 5) }}
                                    @if($schedule->return_time)
                                        (Return {{ substr($schedule->return_time, 0, 5) }})
                                    @endif
                                    <br>
                                    <span class="text-muted">{{ $schedule->pickup_point }} &rarr; {{ $schedule->destination }}</span>
                                    @if($schedule->notes)
                                        <span class="text-muted">({{ $schedule->notes }})</span>
                                    @endif
                                </div>
                                <form action="{{ route('squads.schedules.destroy', [$squad->id, $schedule->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form action="{{ route('squads.schedules.store', $squad->id) }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Share Commute Schedule</label>
                    </div>
                    <div class="col-md-4">
                        <select name="day_of_week" class="form-select form-select-sm" required>
                            @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Saturday', 'Friday', 'Daily'] as $day)
                                <option value="{{ $day }}">{{ $day }}</option>
=======
@section('title', 'Carpool Squad & Trusted Buddies — Bracu Ride Share')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Carpool Squad &amp; Trusted Buddies</h3>
        <small class="text-muted">Form private neighborhood carpool squads, prioritize familiar peers' ride requests, and share regular commuting schedules.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-person-gear me-1"></i>Back to Profile</a>
        <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-star-fill me-1"></i>Prioritized Bookings</a>
    </div>
</div>

<div class="row g-4">
    {{-- Left Column: Trusted Buddy List --}}
    <div class="col-lg-5">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-1"><i class="bi bi-person-heart me-2"></i>Add Trusted Buddy</h5>
            <p class="small text-muted mb-3">Ride requests from your trusted buddies and squad members are automatically prioritized.</p>

            <form method="POST" action="{{ route('buddies.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Link Registered BRACU Student (Optional)</label>
                    <select name="buddy_user_id" id="buddyPeerSelect" class="form-select form-select-sm">
                        <option value="">-- Or enter manually below --</option>
                        @foreach($campusPeers as $peer)
                            <option value="{{ $peer->id }}"
                                data-name="{{ $peer->name }}"
                                data-phone="{{ $peer->phone }}"
                                data-area="{{ $peer->home_area }}">
                                {{ $peer->name }} ({{ $peer->student_id }}) — {{ ucfirst($peer->role) }} • {{ $peer->home_area ?? 'Area N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Buddy Full Name</label>
                    <input type="text" name="name" id="buddyNameInput" value="{{ old('name') }}" class="form-control form-control-sm" placeholder="e.g., Nafisur Rahman">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small">Phone Number</label>
                        <input type="text" name="phone" id="buddyPhoneInput" value="{{ old('phone') }}" class="form-control form-control-sm" placeholder="017XXXXXXXX">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Pickup Area</label>
                        <input type="text" name="pickup_area" id="buddyAreaInput" value="{{ old('pickup_area', $user->home_area) }}" class="form-control form-control-sm" required placeholder="e.g., Uttara Sector 7">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Residential Neighborhood / Building</label>
                    <input type="text" name="neighborhood_building" value="{{ old('neighborhood_building') }}" class="form-control form-control-sm" placeholder="e.g., Concord Tower, Road 12">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_trusted" value="1" id="buddyTrustedCheck" checked>
                    <label class="form-check-label small" for="buddyTrustedCheck">Mark as Trusted Peer (prioritize ride requests)</label>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-person-plus-fill me-1"></i>Add to Trusted Buddies</button>
            </form>
        </div>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-check text-success me-1"></i>My Trusted Buddies</h6>
                <span class="badge bg-primary">{{ $buddies->count() }}</span>
            </div>

            @forelse($buddies as $buddy)
                <div class="border rounded p-3 mb-2 bg-light">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold">
                                {{ $buddy->name }}
                                @if($buddy->is_trusted)
                                    <span class="badge bg-success ms-1">Trusted</span>
                                @endif
                                @if($buddy->buddyUser)
                                    <span class="badge bg-info text-dark ms-1">{{ ucfirst($buddy->buddyUser->role) }}</span>
                                @endif
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-telephone me-1"></i>{{ $buddy->phone }} •
                                <i class="bi bi-geo-alt me-1"></i>{{ $buddy->pickup_area }}
                            </div>
                            @if($buddy->neighborhood_building)
                                <div class="small text-muted"><i class="bi bi-building me-1"></i>{{ $buddy->neighborhood_building }}</div>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('buddies.destroy', $buddy->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" title="Remove Buddy"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="alert alert-light border small text-muted text-center mb-0">
                    No trusted buddies added yet. Add familiar neighbors or classmates above!
                </div>
            @endforelse
        </div>
    </div>

    {{-- Right Column: Private Carpool Squads & Shared Commute Schedules --}}
    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold text-primary mb-1"><i class="bi bi-houses-fill me-2"></i>Create Private Carpool Squad</h5>
            <p class="small text-muted mb-3">Group students from the same residential neighborhood or building to coordinate regular campus commutes.</p>

            <form method="POST" action="{{ route('squads.store') }}">
                @csrf
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small">Squad Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-sm" placeholder="e.g., Uttara Sector 7 Morning Crew" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Neighborhood / Building</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood', $user->home_area) }}" class="form-control form-control-sm" placeholder="e.g., Sector 7, House 14 / Block C" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small">Common Pickup Area</label>
                        <input type="text" name="pickup_area" value="{{ old('pickup_area', $user->home_area) }}" class="form-control form-control-sm" placeholder="e.g., Uttara Sector 7 (Jashimuddin)" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Campus Destination</label>
                        <input type="text" name="destination" value="{{ old('destination', 'BRACU Merul Badda Main Gate') }}" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Description / Commute Rules (Optional)</label>
                    <input type="text" name="description" value="{{ old('description') }}" class="form-control form-control-sm" placeholder="e.g., Sunday–Thursday 8:00 AM class commuters">
                </div>
                <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-plus-circle me-1"></i>Create Carpool Squad</button>
            </form>
        </div>

        @forelse($squads as $squad)
            <div class="card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $squad->name }}
                            <span class="badge bg-light text-primary border small">{{ $squad->neighborhood ?? $squad->pickup_area }}</span>
                        </h5>
                        <div class="small text-muted">
                            <i class="bi bi-signpost-split me-1"></i><strong>{{ $squad->pickup_area }}</strong> &rarr; <strong>{{ $squad->destination }}</strong>
                            @if($squad->description)
                                <div class="mt-1">{{ $squad->description }}</div>
                            @endif
                        </div>
                    </div>
                    @if($squad->creator_id === $user->id)
                        <form method="POST" action="{{ route('squads.destroy', $squad->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Delete</button>
                        </form>
                    @endif
                </div>

                <hr class="my-3">

                {{-- Squad Members --}}
                <h6 class="fw-bold small text-uppercase text-muted mb-2">Squad Members ({{ $squad->members->count() }})</h6>
                <div class="mb-3">
                    @foreach($squad->members as $member)
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom small">
                            <div>
                                <strong>{{ $member->member_name }}</strong>
                                @if($member->member_phone)
                                    <span class="text-muted">({{ $member->member_phone }})</span>
                                @endif
                                <span class="badge {{ $member->role === 'leader' ? 'bg-primary' : 'bg-secondary' }} ms-1">{{ ucfirst($member->role) }}</span>
                                <span class="badge {{ $member->status === 'accepted' ? 'bg-success' : 'bg-warning text-dark' }} ms-1">{{ ucfirst($member->status) }}</span>
                            </div>
                            <div class="d-flex gap-1">
                                @if($member->status === 'invited' && ($squad->creator_id === $user->id || $member->user_id === $user->id))
                                    <form method="POST" action="{{ route('squads.members.accept', [$squad->id, $member->id]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success btn-sm py-0 px-2">Accept</button>
                                    </form>
                                @endif
                                @if($member->role !== 'leader' && ($squad->creator_id === $user->id || $member->user_id === $user->id))
                                    <form method="POST" action="{{ route('squads.members.remove', [$squad->id, $member->id]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm py-0 px-2">Remove</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Invite Member Form --}}
                <form action="{{ route('squads.invite', $squad->id) }}" method="POST" class="row g-2 mb-4 bg-light p-2 rounded">
                    @csrf
                    <div class="col-md-4">
                        <select name="buddy_id" class="form-select form-select-sm">
                            <option value="">-- Invite Trusted Buddy --</option>
                            @foreach($buddies as $b)
                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->pickup_area }})</option>
>>>>>>> origin/main
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
<<<<<<< HEAD
                        <input type="time" name="departure_time" class="form-control form-control-sm" value="08:30" required>
                    </div>
                    <div class="col-md-4">
                        <input type="time" name="return_time" class="form-control form-control-sm" placeholder="Return">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="pickup_point" class="form-control form-control-sm" value="{{ $squad->pickup_area }}" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="destination" class="form-control form-control-sm" value="{{ $squad->destination }}" required>
                    </div>
                    <div class="col-md-8">
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Notes (optional)">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-success btn-sm w-100">Share</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="card p-4 text-center text-muted">
        No carpool squads yet. Create one above to invite your buddies and share commute schedules!
    </div>
@endforelse
@endsection
=======
                        <select name="user_id" class="form-select form-select-sm">
                            <option value="">-- Or BRACU Student --</option>
                            @foreach($campusPeers as $peer)
                                <option value="{{ $peer->id }}">{{ $peer->name }} ({{ $peer->student_id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-envelope-plus me-1"></i>Invite to Squad</button>
                    </div>
                </form>

                {{-- Shared Commute Schedules --}}
                <h6 class="fw-bold small text-uppercase text-muted mb-2">Shared Commuting Schedules ({{ $squad->schedules->count() }})</h6>
                @if($squad->schedules->isEmpty())
                    <p class="small text-muted mb-3">No commuting schedules shared yet.</p>
                @else
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Day</th>
                                    <th>Departure / Return</th>
                                    <th>Route</th>
                                    <th>Notes</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($squad->schedules as $schedule)
                                    <tr>
                                        <td><strong>{{ $schedule->day_of_week }}</strong></td>
                                        <td>
                                            {{ substr($schedule->departure_time, 0, 5) }}
                                            @if($schedule->return_time)
                                                <span class="text-muted">/ {{ substr($schedule->return_time, 0, 5) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $schedule->pickup_point }} &rarr; {{ $schedule->destination }}</td>
                                        <td class="text-muted">{{ $schedule->notes ?? '—' }}</td>
                                        <td class="text-end">
                                            @if($squad->creator_id === $user->id || $schedule->user_id === $user->id)
                                                <form action="{{ route('squads.schedules.destroy', [$squad->id, $schedule->id]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger btn-sm py-0 px-2">&times;</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <form action="{{ route('squads.schedules.store', $squad->id) }}" method="POST" class="row g-2 bg-light p-2 rounded">
                    @csrf
                    <div class="col-md-3">
                        <select name="day_of_week" class="form-select form-select-sm" required>
                            @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Saturday', 'Sun–Thu'] as $day)
                                <option value="{{ $day }}">{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="time" name="departure_time" class="form-control form-control-sm" value="08:00" required title="Departure Time">
                    </div>
                    <div class="col-md-2">
                        <input type="time" name="return_time" class="form-control form-control-sm" value="15:30" title="Return Time (Optional)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Notes (e.g., Meet at Gate 1)">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="pickup_point" class="form-control form-control-sm" value="{{ $squad->pickup_area }}" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="destination" class="form-control form-control-sm" value="{{ $squad->destination }}" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-calendar-plus me-1"></i>Share Schedule</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="alert alert-light border text-center text-muted">
                No carpool squads yet. Create a private squad above to invite your neighborhood buddies and share commuting schedules!
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('buddyPeerSelect')?.addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('buddyNameInput').value = opt.dataset.name || '';
    document.getElementById('buddyPhoneInput').value = opt.dataset.phone || '';
    if (opt.dataset.area) {
        document.getElementById('buddyAreaInput').value = opt.dataset.area;
    }
});
</script>
@endpush
>>>>>>> origin/main
